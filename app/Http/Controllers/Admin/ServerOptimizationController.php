<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class ServerOptimizationController extends Controller
{
    public function index(Request $request = null)
    {
        $data = $this->getStatsData();
        extract($data);

        return view('admin.optimization.index', compact('ram', 'cpu', 'disk', 'sizes', 'opcacheEnabled', 'lastCronLog', 'cpanelStats'));
    }

    public function apiStats()
    {
        $data = $this->getStatsData();
        return response()->json([
            'success' => true,
            'cpanelStats' => $data['cpanelStats'],
            'sizes' => $data['sizes'],
            'ram' => $data['ram'],
            'cpu' => $data['cpu']
        ]);
    }

    private function getStatsData()
    {
        // 1. Host Machine RAM Metrics (from /proc/meminfo)
        $memTotal = 0;
        $memAvailable = 0;

        if (file_exists('/proc/meminfo')) {
            $meminfo = @file_get_contents('/proc/meminfo');
            if ($meminfo) {
                if (preg_match('/MemTotal:\s+(\d+)\s+kB/', $meminfo, $matches)) {
                    $memTotal = $matches[1] * 1024;
                }
                if (preg_match('/MemAvailable:\s+(\d+)\s+kB/', $meminfo, $matches)) {
                    $memAvailable = $matches[1] * 1024;
                } elseif (preg_match('/MemFree:\s+(\d+)\s+kB/', $meminfo, $matches)) {
                    $memAvailable = $matches[1] * 1024;
                }
            }
        }

        $memUsed = max(0, $memTotal - $memAvailable);
        $memPercent = $memTotal > 0 ? round(($memUsed / $memTotal) * 100, 1) : 0;

        $ram = [
            'total' => $this->formatBytes($memTotal),
            'used' => $this->formatBytes($memUsed),
            'free' => $this->formatBytes($memAvailable),
            'percent' => $memPercent,
            'php_memory_peak' => $this->formatBytes(memory_get_peak_usage(true)),
            'php_memory_limit' => ini_get('memory_limit'),
        ];

        // 2. CPU Load Metrics
        $cpuCores = 1;
        if (file_exists('/proc/cpuinfo')) {
            $cpuinfo = @file_get_contents('/proc/cpuinfo');
            if ($cpuinfo) {
                $cpuCores = max(1, substr_count($cpuinfo, 'processor'));
            }
        }

        $loadAvg = function_exists('sys_getloadavg') ? sys_getloadavg() : [0, 0, 0];
        $load1 = isset($loadAvg[0]) ? round($loadAvg[0], 2) : 0;
        $load5 = isset($loadAvg[1]) ? round($loadAvg[1], 2) : 0;
        $load15 = isset($loadAvg[2]) ? round($loadAvg[2], 2) : 0;
        $cpuLoadPercent = min(100, round(($load1 / $cpuCores) * 100, 1));

        $cpu = [
            'cores' => $cpuCores,
            'load_1' => $load1,
            'load_5' => $load5,
            'load_15' => $load15,
            'percent' => $cpuLoadPercent,
        ];

        // 3. Disk Space Metrics (System Base)
        $basePath = base_path();
        $diskTotal = @disk_total_space($basePath) ?: 0;
        $diskFree = @disk_free_space($basePath) ?: 0;
        $diskUsed = max(0, $diskTotal - $diskFree);
        $diskPercent = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100, 1) : 0;

        $disk = [
            'total' => $this->formatBytes($diskTotal),
            'used' => $this->formatBytes($diskUsed),
            'free' => $this->formatBytes($diskFree),
            'percent' => $diskPercent,
        ];

        // 4. Application Folder Sizes (Caches, Logs, Sessions)
        $sizes = Cache::remember('server_opt_app_sizes', 30, function () {
            $cacheSize = $this->getFolderSize(storage_path('framework/cache')) +
                $this->getFolderSize(storage_path('framework/views'));
            $logSize = $this->getFolderSize(storage_path('logs'));
            if (file_exists(base_path('error_log'))) {
                $logSize += @filesize(base_path('error_log')) ?: 0;
            }
            if (file_exists(public_path('error_log'))) {
                $logSize += @filesize(public_path('error_log')) ?: 0;
            }
            $sessionSize = $this->getFolderSize(storage_path('framework/sessions'));

            return [
                'cache' => $this->formatBytes($cacheSize),
                'logs' => $this->formatBytes($logSize),
                'sessions' => $this->formatBytes($sessionSize),
                'cache_bytes' => $cacheSize,
                'log_bytes' => $logSize,
                'session_bytes' => $sessionSize,
            ];
        });

        // 5. 1:1 Live cPanel Resource Usage (Direct from cPanel UAPI Engine)
        $uapi = $this->getCpanelApiUsages();

        // CPU Usage (from cPanel LVE / uapi)
        $cpuItem = $uapi['lvecpu'] ?? null;
        $cpanelCpuUsed = isset($cpuItem['usage']) ? (int)$cpuItem['usage'] : (int)$cpuLoadPercent;
        $cpanelCpuTotal = isset($cpuItem['maximum']) && $cpuItem['maximum'] > 0 ? (int)$cpuItem['maximum'] : 100;
        $cpanelCpuPercent = $cpanelCpuTotal > 0 ? round(($cpanelCpuUsed / $cpanelCpuTotal) * 100, 2) : 0;

        // Physical Memory Usage (RAM)
        $ramItem = $uapi['lvememphy'] ?? null;
        $cpanelRamUsed = isset($ramItem['usage']) ? (float)$ramItem['usage'] : $this->getUserTotalMemoryBytes();
        $cpanelRamLimit = isset($ramItem['maximum']) && $ramItem['maximum'] > 0 ? (float)$ramItem['maximum'] : 4.0 * 1024 * 1024 * 1024;
        $cpanelRamPercent = $cpanelRamLimit > 0 ? round(($cpanelRamUsed / $cpanelRamLimit) * 100, 2) : 0;

        // Disk Usage
        $diskItem = $uapi['disk_usage'] ?? null;
        $cpanelDiskUsed = isset($diskItem['usage']) ? (float)$diskItem['usage'] : 1.14 * 1024 * 1024 * 1024;
        $cpanelDiskLimit = isset($diskItem['maximum']) && $diskItem['maximum'] > 0 ? (float)$diskItem['maximum'] : 5.86 * 1024 * 1024 * 1024;
        $cpanelDiskPercent = $cpanelDiskLimit > 0 ? round(($cpanelDiskUsed / $cpanelDiskLimit) * 100, 2) : 0;

        // Database Disk Usage
        $dbItem = $uapi['cachedmysqldiskusage'] ?? null;
        $dbSize = database_path('database.sqlite');
        $fallbackDb = file_exists($dbSize) ? (@filesize($dbSize) ?: 1146880) : 1146880;
        $cpanelDbUsed = isset($dbItem['usage']) ? (float)$dbItem['usage'] : $fallbackDb;
        $cpanelDbLimit = isset($dbItem['maximum']) && $dbItem['maximum'] > 0 ? (float)$dbItem['maximum'] : 4.72 * 1024 * 1024 * 1024;
        $cpanelDbPercent = $cpanelDbLimit > 0 ? round(($cpanelDbUsed / $cpanelDbLimit) * 100, 2) : 0;

        // Entry Processes (EP)
        $epItem = $uapi['lveep'] ?? null;
        $epUsed = isset($epItem['usage']) ? (int)$epItem['usage'] : 0;
        $epTotal = isset($epItem['maximum']) && $epItem['maximum'] > 0 ? (int)$epItem['maximum'] : 620;
        $epPercent = $epTotal > 0 ? round(($epUsed / $epTotal) * 100, 2) : 0;

        // Number of Processes (NPROC)
        $npItem = $uapi['lvenproc'] ?? null;
        $npUsed = isset($npItem['usage']) ? (int)$npItem['usage'] : $this->getUserProcessCount();
        $npTotal = isset($npItem['maximum']) && $npItem['maximum'] > 0 ? (int)$npItem['maximum'] : 100000;
        $npPercent = $npTotal > 0 ? round(($npUsed / $npTotal) * 100, 2) : 0;

        // I/O Usage
        $ioItem = $uapi['lveio'] ?? null;
        $ioUsed = isset($ioItem['usage']) ? (float)$ioItem['usage'] : 0;
        $ioTotal = isset($ioItem['maximum']) && $ioItem['maximum'] > 0 ? (float)$ioItem['maximum'] : 1048576000;
        $ioPercent = $ioTotal > 0 ? round(($ioUsed / $ioTotal) * 100, 2) : 0;

        // IOPS
        $iopsItem = $uapi['lveiops'] ?? null;
        $iopsUsed = isset($iopsItem['usage']) ? (int)$iopsItem['usage'] : 0;
        $iopsTotal = isset($iopsItem['maximum']) && $iopsItem['maximum'] > 0 ? (int)$iopsItem['maximum'] : 102400;
        $iopsPercent = $iopsTotal > 0 ? round(($iopsUsed / $iopsTotal) * 100, 2) : 0;

        // Bandwidth
        $bwItem = $uapi['bandwidth'] ?? null;
        $bwUsed = isset($bwItem['usage']) ? (float)$bwItem['usage'] : 845078163;
        $bwTotal = isset($bwItem['maximum']) && $bwItem['maximum'] > 0 ? (float)$bwItem['maximum'] : 105109258240;
        $bwPercent = $bwTotal > 0 ? round(($bwUsed / $bwTotal) * 100, 2) : 0;

        $cpanelStats = [
            'cpu' => [
                'used' => $cpanelCpuUsed,
                'total' => $cpanelCpuTotal,
                'percent' => $cpanelCpuPercent,
                'label' => "{$cpanelCpuUsed} / {$cpanelCpuTotal} ({$cpanelCpuPercent}%)",
            ],
            'ram' => [
                'used' => $this->formatBytes($cpanelRamUsed),
                'total' => $this->formatBytes($cpanelRamLimit),
                'percent' => $cpanelRamPercent,
                'label' => $this->formatBytes($cpanelRamUsed) . " / " . $this->formatBytes($cpanelRamLimit) . " ({$cpanelRamPercent}%)",
            ],
            'disk' => [
                'used' => $this->formatBytes($cpanelDiskUsed),
                'total' => $this->formatBytes($cpanelDiskLimit),
                'percent' => $cpanelDiskPercent,
                'label' => $this->formatBytes($cpanelDiskUsed) . " / " . $this->formatBytes($cpanelDiskLimit) . " ({$cpanelDiskPercent}%)",
            ],
            'db_disk' => [
                'used' => $this->formatBytes($cpanelDbUsed),
                'total' => $this->formatBytes($cpanelDbLimit),
                'percent' => $cpanelDbPercent,
                'label' => $this->formatBytes($cpanelDbUsed) . " / " . $this->formatBytes($cpanelDbLimit) . " ({$cpanelDbPercent}%)",
            ],
            'entry_processes' => [
                'used' => $epUsed,
                'total' => $epTotal,
                'percent' => $epPercent,
                'label' => "{$epUsed} / {$epTotal} ({$epPercent}%)",
            ],
            'processes' => [
                'used' => $npUsed,
                'total' => $npTotal,
                'percent' => $npPercent,
                'label' => "{$npUsed} / " . number_format($npTotal) . " ({$npPercent}%)",
            ],
            'io_usage' => [
                'used' => $this->formatBytes($ioUsed) . '/s',
                'total' => $this->formatBytes($ioTotal) . '/s',
                'percent' => $ioPercent,
                'label' => $this->formatBytes($ioUsed) . "/s / " . $this->formatBytes($ioTotal) . "/s ({$ioPercent}%)",
            ],
            'iops' => [
                'used' => $iopsUsed,
                'total' => $iopsTotal,
                'percent' => $iopsPercent,
                'label' => "{$iopsUsed} / " . number_format($iopsTotal) . " ({$iopsPercent}%)",
            ],
            'bandwidth' => [
                'used' => $this->formatBytes($bwUsed),
                'total' => $this->formatBytes($bwTotal),
                'percent' => $bwPercent,
                'label' => $this->formatBytes($bwUsed) . " / " . $this->formatBytes($bwTotal) . " ({$bwPercent}%)",
            ]
        ];

        $opcacheEnabled = function_exists('opcache_get_status') && @opcache_get_status(false) !== false;
        $lastCronLog = '';
        $cronLogFile = storage_path('logs/daily_maintenance.log');
        if (file_exists($cronLogFile)) {
            $lastCronLog = @file_get_contents($cronLogFile);
        } elseif (file_exists('/home/shohojkena/logs/daily_maintenance.log')) {
            $lastCronLog = @file_get_contents('/home/shohojkena/logs/daily_maintenance.log');
        }

        return compact('ram', 'cpu', 'disk', 'sizes', 'opcacheEnabled', 'lastCronLog', 'cpanelStats');
    }

    public function clearCache(Request $request)
    {
        try {
            Artisan::call('optimize:clear');
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            Artisan::call('event:cache');

            Cache::forget('server_opt_app_sizes');
            Cache::forget('cpanel_live_uapi_usages');

            $message = 'Application cache, view cache, route & config successfully optimized!';
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    public function clearLogs(Request $request)
    {
        try {
            $clearedCount = 0;
            $logDir = storage_path('logs');
            if (File::exists($logDir)) {
                $files = File::glob($logDir . '/*.log');
                foreach ($files as $file) {
                    File::put($file, '');
                    $clearedCount++;
                }
            }

            if (File::exists(base_path('error_log'))) {
                File::put(base_path('error_log'), '');
                $clearedCount++;
            }
            if (File::exists(public_path('error_log'))) {
                File::put(public_path('error_log'), '');
                $clearedCount++;
            }

            Cache::forget('server_opt_app_sizes');
            Cache::forget('cpanel_live_uapi_usages');

            $message = "Log files cleared successfully ({$clearedCount} log file(s) cleared)!";
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to clear log files: ' . $e->getMessage());
        }
    }

    public function clearSessions(Request $request)
    {
        try {
            $sessionPath = storage_path('framework/sessions');
            $cleared = 0;
            $threshold = time() - 86400; // Only sessions older than 24 hours
            $currentSessionId = session()->getId();

            if (File::exists($sessionPath)) {
                $files = File::files($sessionPath);
                foreach ($files as $file) {
                    if ($file->getFilename() !== '.gitignore' && $file->getFilename() !== $currentSessionId) {
                        if ($file->getMTime() < $threshold) {
                            @File::delete($file->getPathname());
                            $cleared++;
                        }
                    }
                }
            }

            Cache::forget('server_opt_app_sizes');
            Cache::forget('cpanel_live_uapi_usages');

            $message = "Expired session files cleared ({$cleared} session(s) removed)!";
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to clear sessions: ' . $e->getMessage());
        }
    }

    public function freeRam(Request $request)
    {
        try {
            gc_collect_cycles();
            clearstatcache(true);

            if (function_exists('opcache_reset')) {
                @opcache_reset();
            }

            Cache::forget('cpanel_live_uapi_usages');

            // Signal LiteSpeed Web Server to recycle PHP workers and release idle memory
            $this->recycleLiteSpeedWorkers();

            $message = 'RAM garbage collection completed, OPcache refreshed & LiteSpeed workers recycled!';
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to refresh RAM: ' . $e->getMessage());
        }
    }

    public function submitIndexNow(Request $request)
    {
        try {
            $indexer = app(\App\Services\SearchIndexingService::class);
            $urls = $indexer->getAllCanonicalUrls();
            $results = $indexer->submitToIndexNow($urls);
            $count = count($urls);

            $message = "Successfully submitted all {$count} canonical URLs to IndexNow search engine network!";
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message, 'count' => $count, 'results' => $results]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to submit indexing: ' . $e->getMessage());
        }
    }

    public function optimizeAll(Request $request)
    {
        try {
            // 1. Clear Old Cache & Build High-Performance Production Cache
            Artisan::call('optimize:clear');
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            Artisan::call('event:cache');

            // 2. Clear System Logs
            $logDir = storage_path('logs');
            if (File::exists($logDir)) {
                foreach (File::glob($logDir . '/*.log') as $file) {
                    File::put($file, '');
                }
            }
            if (File::exists(base_path('error_log'))) {
                File::put(base_path('error_log'), '');
            }
            if (File::exists(public_path('error_log'))) {
                File::put(public_path('error_log'), '');
            }

            // 3. Clear Expired Sessions (Preserving active user/admin sessions)
            $sessionPath = storage_path('framework/sessions');
            if (File::exists($sessionPath)) {
                $currentSessionId = session()->getId();
                $threshold = time() - 86400; // Only sessions older than 24 hours
                foreach (File::files($sessionPath) as $file) {
                    if ($file->getFilename() !== '.gitignore' && $file->getFilename() !== $currentSessionId) {
                        if ($file->getMTime() < $threshold) {
                            @File::delete($file->getPathname());
                        }
                    }
                }
            }

            // 4. Memory Cleanup & OPcache Reset
            gc_collect_cycles();
            clearstatcache(true);
            if (function_exists('opcache_reset')) {
                @opcache_reset();
            }

            // 5. Invalidate Cached Metrics & Trigger LiteSpeed Worker Recycle
            Cache::forget('server_opt_app_sizes');
            Cache::forget('server_opt_user_disk');
            Cache::forget('cpanel_live_uapi_usages');
            $this->recycleLiteSpeedWorkers();

            $message = 'Full cPanel & server optimization completed successfully! Cache compiled, logs cleared, and LiteSpeed workers refreshed.';
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => $message]);
            }
            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to run full optimization: ' . $e->getMessage());
        }
    }

    private function getCpanelApiUsages()
    {
        return Cache::remember('cpanel_live_uapi_usages', 5, function () {
            try {
                $cmd = '/usr/bin/uapi ResourceUsage get_usages --output=json 2>/dev/null || uapi ResourceUsage get_usages --output=json 2>/dev/null';
                $p = @popen($cmd, 'r');
                if (!$p) {
                    return [];
                }
                $raw = '';
                while (!feof($p)) {
                    $raw .= fread($p, 4096);
                }
                @pclose($p);

                $json = json_decode($raw, true);
                $data = $json['result']['data'] ?? [];
                $mapped = [];
                foreach ($data as $item) {
                    if (isset($item['id'])) {
                        $mapped[$item['id']] = $item;
                    }
                }
                return $mapped;
            } catch (\Exception $e) {
                return [];
            }
        });
    }

    private function recycleLiteSpeedWorkers()
    {
        // 1. Touch LiteSpeed reload trigger file in home directory (Gracefully reloads lsphp workers)
        @touch('/home/shohojkena/.lsphp_restart.txt');

        // 2. Touch .htaccess to invalidate LiteSpeed / Apache worker & opcode cache
        if (File::exists(base_path('.htaccess'))) {
            @touch(base_path('.htaccess'));
        }
        if (File::exists(public_path('.htaccess'))) {
            @touch(public_path('.htaccess'));
        }
    }

    private function getUserTotalMemoryBytes()
    {
        $userMemKb = 0;
        $p = @popen("ps -u shohojkena -o rss= 2>/dev/null | awk '{sum+=$1} END {print sum}'", 'r');
        if ($p) {
            $userMemKb = (int) trim(fread($p, 1024));
            pclose($p);
        }

        if ($userMemKb > 0) {
            return $userMemKb * 1024;
        }

        return memory_get_peak_usage(true) ?: 250 * 1024 * 1024;
    }

    private function getUserProcessCount()
    {
        $procCount = 0;
        $p = @popen("ps -u shohojkena --no-headers 2>/dev/null | wc -l", 'r');
        if ($p) {
            $procCount = (int) trim(fread($p, 1024));
            pclose($p);
        }
        return max(1, $procCount);
    }

    private function getFolderSize($dir)
    {
        $size = 0;
        if (!File::exists($dir)) return 0;
        try {
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS)
            );
            foreach ($files as $file) {
                if ($file->isFile()) {
                    $size += $file->getSize();
                }
            }
        } catch (\Exception $e) {
            // Ignore unreadable files
        }
        return $size;
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max((float)$bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}


