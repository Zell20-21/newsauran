@props([
    'person',
    'index',
    'compact' => false,
    'interactive' => true,
])

<button type="button"
        @if($interactive)
            @click="openDetail({{ $index }})"
            @keydown.enter="openDetail({{ $index }})"
        @endif
        tabindex="{{ $interactive ? '0' : '-1' }}"
        {{ $attributes->merge([
            'class' => 'bg-white rounded-2xl border border-stone-200 p-5 sm:p-6 hover:border-sauran-green transition-[color,background-color,border-color,box-shadow,transform,opacity] duration-200 flex flex-col justify-between group/card text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sauran-green',
        ]) }}>
    <div>
        <div class="flex items-start justify-between gap-3 mb-4">
            @if(! empty($person['avatar']))
                <img src="{{ asset($person['avatar']) }}"
                     alt="{{ $person['name'] }}"
                     class="w-13 h-13 rounded-xl object-cover border-2 border-emerald-100 bg-stone-50 shrink-0">
            @else
                <span class="w-13 h-13 rounded-xl flex items-center justify-center font-mono font-black text-base border-2 shrink-0 {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-emerald-50 text-sauran-green border-emerald-200' : 'bg-amber-50 text-sauran-brown border-amber-200' }}">
                    {{ $person['initials'] }}
                </span>
            @endif

            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ ($person['theme'] ?? 'green') === 'green' ? 'bg-emerald-50 text-sauran-green border border-emerald-200' : 'bg-amber-50 text-sauran-brown border border-amber-200' }}">
                {{ $person['badge'] ?? $person['role'] }}
            </span>
        </div>

        @if(! empty($person['role']) && $person['role'] !== ($person['badge'] ?? null))
            <p class="text-[11px] font-bold uppercase tracking-wider text-sauran-brown">
                {{ $person['role'] }}
            </p>
        @endif

        <h3 class="text-base font-extrabold text-slate-900 group-hover/card:text-sauran-green transition-colors leading-snug mt-0.5 {{ $compact ? 'line-clamp-1' : '' }}">
            {{ $person['name'] }}
        </h3>

        <div class="bg-stone-50 p-3.5 rounded-xl border border-stone-100 mt-3.5 text-xs text-slate-600 leading-relaxed">
            <span class="block text-[10px] font-bold uppercase tracking-wider text-stone-500 mb-1">Fokus verifikasi</span>
            <p class="{{ $compact ? 'line-clamp-2' : '' }}">{{ $person['duty'] }}</p>
            @if(! empty($person['scopes']))
                <div class="flex flex-wrap gap-1.5 mt-2.5 pt-2 border-t border-stone-200/60">
                    @foreach($person['scopes'] as $scope)
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-white border border-stone-200 text-slate-700">
                            {{ $scope }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <span class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between text-xs">
        <span class="text-[11px] font-mono text-stone-500">Komisi Penilai · PH-2530</span>
        <span class="text-xs font-semibold text-sauran-green inline-flex items-center gap-1 group-hover/card:translate-x-1 transition-transform motion-reduce:transform-none">
            Detail tugas
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </span>
    </span>
</button>
