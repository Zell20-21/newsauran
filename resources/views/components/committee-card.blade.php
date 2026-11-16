@props([
    'person',
    'index',
    'compact' => false,
    'interactive' => true,
])

<button type="button"
        @click="openDetail({{ $index }})"
        @if($interactive)
            @keydown.enter="openDetail({{ $index }})"
        @endif
        tabindex="{{ $interactive ? '0' : '-1' }}"
        {{ $attributes->merge([
            'class' => 'bg-taupe text-stone-900 rounded-2xl border border-taupe p-5 sm:p-6 hover:bg-sand hover:-translate-y-1 shadow-md hover:shadow-xl transition-[transform,background-color,box-shadow] duration-200 flex flex-col justify-between group/card text-left cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sage',
        ]) }}>
    <div>
        <div class="flex items-start justify-between gap-3 mb-4">
            @if(! empty($person['avatar']))
                <img src="{{ asset($person['avatar']) }}"
                     alt="{{ $person['name'] }}"
                     onerror="this.onerror=null; this.src='{{ asset('images/asesor_0.png') }}';"
                     class="w-13 h-13 rounded-xl object-cover border-2 border-alabaster bg-sage shrink-0">
            @else
                <span class="w-13 h-13 rounded-xl flex items-center justify-center font-mono font-black text-base border-2 shrink-0 bg-sage text-white border-alabaster">
                    {{ $person['initials'] }}
                </span>
            @endif

            <span class="px-2.5 py-0.5 rounded-xl text-[10px] font-bold uppercase tracking-wider bg-alabaster text-stone-900 border border-taupe max-w-[65%] text-right leading-snug break-words">
                {{ $person['badge'] ?? $person['role'] }}
            </span>
        </div>

        @if(! empty($person['role']) && $person['role'] !== ($person['badge'] ?? null))
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-800">
                {{ $person['role'] }}
            </p>
        @endif

        <h3 class="text-base sm:text-lg font-extrabold text-stone-900 transition-colors leading-snug mt-0.5 {{ $compact ? 'line-clamp-1' : '' }}">
            {{ $person['name'] }}
        </h3>

        <div class="bg-alabaster p-3.5 rounded-xl border border-taupe/70 mt-3.5 text-xs text-stone-800 leading-relaxed">
            <span class="block text-[10px] font-bold uppercase tracking-wider text-sage mb-1">Fokus verifikasi</span>
            <p class="{{ $compact ? 'line-clamp-2' : '' }} text-stone-800">{{ $person['duty'] }}</p>
            @if(! empty($person['scopes']))
                <div class="flex flex-wrap gap-1.5 mt-2.5 pt-2 border-t border-sand">
                    @foreach($person['scopes'] as $scope)
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-sand border border-taupe text-stone-900">
                            {{ $scope }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <span class="mt-4 pt-3 border-t border-stone-900/15 flex items-center justify-between text-xs">
        <span class="text-[11px] font-mono text-stone-800">Komisi Penilai · PH-2530</span>
        <span class="text-xs font-bold text-stone-900 inline-flex items-center gap-1 group-hover/card:translate-x-1 transition-transform">
            Detail tugas
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </span>
    </span>
</button>