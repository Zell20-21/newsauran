{{-- Toast Notification --}}
<div x-show="toast.visible" 
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 translate-y-3"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-3"
     class="fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl shadow-lg border flex items-center gap-2.5 max-w-sm text-xs font-semibold no-print"
     :class="toast.type === 'error' ? 'bg-rose-900 text-white border-rose-700' : 'bg-stone-900 text-white border-stone-700'"
     style="display: none;"
     role="status"
     aria-live="polite">
    <div class="w-6 h-6 rounded-full flex items-center justify-center shrink-0"
         :class="toast.type === 'error' ? 'bg-rose-500/20 text-rose-300' : 'bg-emerald-500/20 text-emerald-400'">
        <svg x-show="toast.type !== 'error'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <svg x-show="toast.type === 'error'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </div>
    <p class="leading-relaxed" x-text="toast.message"></p>
</div>

