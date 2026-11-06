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
            'class' => 'bg-[#9D6638] text-white rounded-2xl border border-[#B67A47]/60 p-5 sm:p-6 hover:bg-[#8D572B] hover:border-[#D99A67] hover:-translate-y-1 shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between group/card text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#9D6638]',
        ]) }}>
    <div>
        <div class="flex items-start justify-between gap-3 mb-4">
            @if(! empty($person['avatar']))
                <img src="{{ asset($person['avatar']) }}"
                     alt="{{ $person['name'] }}"
                     class="w-13 h-13 rounded-xl object-cover border-2 border-[#D9A373] bg-[#7C481E] shrink-0">
            @else
                <span class="w-13 h-13 rounded-xl flex items-center justify-center font-mono font-black text-base border-2 shrink-0 bg-[#7C481E] text-[#FFE5CE] border-[#B67A47]">
                    {{ $person['initials'] }}
                </span>
            @endif

            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#7C481E] text-[#FFE8D1] border border-[#B67A47]/60">
                {{ $person['badge'] ?? $person['role'] }}
            </span>
        </div>

        @if(! empty($person['role']) && $person['role'] !== ($person['badge'] ?? null))
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#FFD8B3]">
                {{ $person['role'] }}
            </p>
        @endif

        <h3 class="text-base sm:text-lg font-extrabold text-white group-hover/card:text-[#FFE3C7] transition-colors leading-snug mt-0.5 {{ $compact ? 'line-clamp-1' : '' }}">
            {{ $person['name'] }}
        </h3>

        <div class="bg-[#7C481E]/90 p-3.5 rounded-xl border border-[#B67A47]/40 mt-3.5 text-xs text-[#FBEEDF] leading-relaxed">
            <span class="block text-[10px] font-bold uppercase tracking-wider text-[#FFD8B3] mb-1">Fokus verifikasi</span>
            <p class="{{ $compact ? 'line-clamp-2' : '' }} text-[#FBEEDF]">{{ $person['duty'] }}</p>
            @if(! empty($person['scopes']))
                <div class="flex flex-wrap gap-1.5 mt-2.5 pt-2 border-t border-[#B67A47]/40">
                    @foreach($person['scopes'] as $scope)
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#9D6638] border border-[#B67A47] text-white">
                            {{ $scope }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <span class="mt-4 pt-3 border-t border-[#B67A47]/40 flex items-center justify-between text-xs">
        <span class="text-[11px] font-mono text-[#F3DCC4]">Komisi Penilai · PH-2530</span>
        <span class="text-xs font-bold text-white group-hover/card:text-[#FFE8D1] inline-flex items-center gap-1 group-hover/card:translate-x-1 transition-all">
            Detail tugas
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </span>
    </span>
</button>