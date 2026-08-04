import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import colors from 'tailwindcss/colors';

/** @type {import('tailwindcss').Config} */
export default {
 content: [
 './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
 './storage/framework/views/*.php',
 './resources/views/**/*.blade.php',
 ],

 theme: {
 extend: {
 fontFamily: {
 sans: ['Inter', 'Kalaa', ...defaultTheme.fontFamily.sans],
 display: ['Outfit', 'Kalaa', 'sans-serif'],
 kalaa: ['Kalaa', 'sans-serif'],
 },
 boxShadow: {
 '2xs': '0 1px 2px 0 rgba(0, 0, 0, 0.03)',
 'xs': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
 },
 colors: {
 stone: {
 850: '#1c1917',
 950: '#0c0a09'
 },
 rose: {
 500: '#f43f5e',
 600: '#e11d48',
 700: '#be185d',
 800: '#9f1239',
 900: '#881337'
 },
 gold: {
 50: '#fdfbf7',
 100: '#fbf7ed',
 200: '#f4ebd0',
 300: '#e9dbb3',
 400: '#fbbf24',
 500: '#c5a867', // Premium Luxury Gold
 600: '#b49152',
 700: '#967640',
 800: '#795e34',
 900: '#634c2a',
 }
 },
 animation: {
 'fade-in-up': 'fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards',
 'fade-in': 'fadeIn 0.6s ease-in-out forwards',
 'scale-up': 'scaleUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards',
 'marquee': 'marquee 25s linear infinite',
 },
 keyframes: {
 fadeInUp: {
 '0%': { opacity: '0', transform: 'translateY(24px)' },
 '100%': { opacity: '1', transform: 'translateY(0)' },
 },
 fadeIn: {
 '0%': { opacity: '0' },
 '100%': { opacity: '1' },
 },
 scaleUp: {
 '0%': { opacity: '0', transform: 'scale(0.96)' },
 '100%': { opacity: '1', transform: 'scale(1)' },
 },
 marquee: {
 '0%': { transform: 'translateX(0%)' },
 '100%': { transform: 'translateX(-50%)' },
 }
 }
 },
 },

 plugins: [forms],
};
