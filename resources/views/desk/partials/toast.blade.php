    <div x-show="toastVisible" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-3"
         role="status"
         aria-live="polite"
         class="fixed bottom-4 inset-x-4 sm:inset-x-auto sm:right-5 sm:bottom-5 z-50 sm:max-w-sm bg-slate-900 text-white text-xs font-semibold px-4 py-3 rounded-lg shadow-xl flex items-center gap-3 no-print screen-only">
        <span class="w-2 h-2 rounded-full shrink-0"
              :class="toastType === 'error' ? 'bg-rose-400' : (toastType === 'warning' ? 'bg-amber-400' : 'bg-emerald-400')"></span>
        <span class="leading-relaxed" x-text="toastMessage"></span>
        <button type="button" 
                @click="toastVisible = false" 
                class="ml-auto text-slate-400 hover:text-white min-h-11 min-w-11 flex items-center justify-center -mr-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" 
                aria-label="Tutup notifikasi">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
