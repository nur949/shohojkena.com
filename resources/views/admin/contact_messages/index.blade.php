@extends('layouts.admin')

@section('title', 'Contact Messages')

@section('content')
<div x-data="{ 
    selectedMessage: null, 
    viewModalOpen: false,
    openMessage(msg) {
        this.selectedMessage = msg;
        this.viewModalOpen = true;
        if (!msg.is_read) {
            msg.is_read = true;
            fetch('{{ url('/admin/contact-messages') }}/' + msg.id, {
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            });
        }
    }
}" class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-stone-200 shadow-2xs">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900 tracking-tight flex items-center gap-2.5">
                <svg class="w-7 h-7 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                </svg>
                Contact Form Messages
            </h1>
            <p class="text-xs font-semibold text-stone-500 mt-1">
                View and manage user messages sent from the Contact Us page.
            </p>
        </div>
        <div class="flex items-center gap-3">
            @if($unreadCount > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-black bg-rose-50 text-rose-600 border border-rose-200">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    {{ $unreadCount }} Unread {{ Str::plural('Message', $unreadCount) }}
                </span>
            @endif
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-2xs flex flex-col md:flex-row gap-4 justify-between items-center">
        <form method="GET" action="{{ route('admin.contact-messages.index') }}" class="w-full md:w-auto flex flex-col sm:flex-row gap-3 flex-1">
            <div class="relative flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by sender name, email, subject..." 
                    class="admin-input pl-10 pr-4 py-2.5 rounded-xl border-stone-200 text-xs">
                <svg class="w-4 h-4 text-stone-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <select name="status" onchange="this.form.submit()" class="admin-input py-2.5 px-4 rounded-xl border-stone-200 text-xs w-full sm:w-44">
                <option value="">All Messages</option>
                <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread Only</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read Only</option>
            </select>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.contact-messages.index') }}" class="admin-btn bg-stone-100 text-stone-600 hover:bg-stone-200 rounded-xl text-xs py-2.5 px-4">
                    Clear Filters
                </a>
            @endif
        </form>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-2xl border border-stone-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-100 text-stone-500 font-extrabold uppercase tracking-wider">
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5">Sender</th>
                        <th class="py-3.5 px-5">Subject</th>
                        <th class="py-3.5 px-5">Received At</th>
                        <th class="py-3.5 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-semibold text-stone-700">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-stone-50/70 transition-colors {{ !$msg->is_read ? 'bg-rose-50/20 font-bold' : '' }}">
                            <td class="py-4 px-5">
                                @if(!$msg->is_read)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black bg-rose-500 text-white uppercase tracking-wider">
                                        Unread
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-stone-100 text-stone-500 uppercase tracking-wider">
                                        Read
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-5">
                                <div class="text-stone-900 font-bold text-sm">{{ $msg->name }}</div>
                                <a href="mailto:{{ $msg->email }}" class="text-rose-600 hover:underline text-xs">{{ $msg->email }}</a>
                                @if($msg->phone)
                                    <div class="text-[11px] text-stone-400 font-normal">{{ $msg->phone }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-5 max-w-xs">
                                <div class="text-stone-900 font-extrabold truncate">{{ $msg->subject }}</div>
                                <p class="text-stone-500 text-[11px] truncate font-normal mt-0.5">{{ Str::limit($msg->message, 60) }}</p>
                            </td>
                            <td class="py-4 px-5 text-stone-500 text-xs">
                                {{ $msg->created_at->format('M d, Y h:i A') }}
                                <span class="block text-[10px] text-stone-400">{{ $msg->created_at->diffForHumans() }}</span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" @click="openMessage({{ json_encode($msg) }})" 
                                        class="admin-btn bg-stone-900 text-white hover:bg-black text-[11px] py-1.5 px-3 rounded-lg">
                                        View Message
                                    </button>
                                    <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-stone-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-stone-400">
                                <svg class="w-12 h-12 mx-auto text-stone-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                                <p class="text-sm font-bold text-stone-600">No contact messages found.</p>
                                <p class="text-xs text-stone-400 mt-1">Messages submitted from the website Contact Us page will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($messages->hasPages())
            <div class="p-4 border-t border-stone-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

    <!-- Message Quick View Modal -->
    <div x-show="viewModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="viewModalOpen" x-transition.opacity @click="viewModalOpen = false" class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs"></div>

            <div x-show="viewModalOpen" x-transition.scale.95 
                class="inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle bg-white shadow-2xl rounded-3xl border border-stone-200 transform transition-all">
                
                <template x-if="selectedMessage">
                    <div class="space-y-4">
                        <div class="flex items-start justify-between pb-4 border-b border-stone-100">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-rose-500 bg-rose-50 px-2 py-0.5 rounded border border-rose-100">
                                    Contact Message
                                </span>
                                <h3 class="text-lg font-black text-stone-900 mt-1.5" x-text="selectedMessage.subject"></h3>
                            </div>
                            <button type="button" @click="viewModalOpen = false" class="text-stone-400 hover:text-stone-700 p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <!-- Sender Details -->
                        <div class="bg-stone-50 p-3.5 rounded-2xl border border-stone-150 space-y-1.5 text-xs">
                            <div class="flex justify-between">
                                <span class="text-stone-400 font-semibold">From:</span>
                                <span class="font-extrabold text-stone-900" x-text="selectedMessage.name"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-stone-400 font-semibold">Email:</span>
                                <a :href="'mailto:' + selectedMessage.email" class="font-bold text-rose-600 hover:underline" x-text="selectedMessage.email"></a>
                            </div>
                            <template x-if="selectedMessage.phone">
                                <div class="flex justify-between">
                                    <span class="text-stone-400 font-semibold">Phone:</span>
                                    <span class="font-bold text-stone-800" x-text="selectedMessage.phone"></span>
                                </div>
                            </template>
                        </div>

                        <!-- Message Content -->
                        <div class="py-2">
                            <h4 class="text-xs font-extrabold text-stone-500 uppercase tracking-wider mb-2">Message Body:</h4>
                            <div class="bg-stone-50/50 p-4 rounded-2xl border border-stone-100 text-stone-800 text-sm leading-relaxed whitespace-pre-line font-medium" 
                                x-text="selectedMessage.message"></div>
                        </div>

                        <!-- Modal Actions -->
                        <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
                            <a :href="'mailto:' + selectedMessage.email + '?subject=Re: ' + encodeURIComponent(selectedMessage.subject)" 
                                class="admin-btn bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs py-2.5 px-5">
                                Reply via Email
                            </a>
                            <button type="button" @click="viewModalOpen = false" class="admin-btn bg-stone-100 text-stone-700 hover:bg-stone-200 rounded-xl text-xs py-2.5 px-4">
                                Close
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

</div>
@endsection
