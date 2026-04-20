@extends('layouts.app')

@section('content')
<div class="px-4 md:px-6 py-6 md:py-10 space-y-8 md:space-y-12">
    <!-- Section 1: Top Performers Slider -->
    <section>
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-6">
            <div>
                <h2 class="text-xl md:text-2xl flex items-center gap-3" data-typewriter>
                    <span class="w-1.5 md:w-2 h-6 md:h-8 bg-secondary"></span>
                    Top Performers / Every Batch
                </h2>
                <a href="{{ route('protocol') }}" class="text-[10px] font-heading font-bold text-primary uppercase tracking-widest hover:text-white transition-colors flex items-center gap-2 mt-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Understanding The Evolution System →
                </a>
            </div>
            <div class="flex gap-2">
                <button id="slider-prev" class="w-8 h-8 border border-grey-shield flex items-center justify-center hover:bg-primary hover:border-primary hover:text-bg-deep transition-all text-sm rounded">&lt;</button>
                <button id="slider-next" class="w-8 h-8 border border-grey-shield flex items-center justify-center hover:bg-primary hover:border-primary hover:text-bg-deep transition-all text-sm rounded">&gt;</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php $displayCount = max(3, $topPerformers->count()); @endphp
            
            @for($i = 0; $i < 3; $i++)
                @if(isset($topPerformers[$i]))
                    @php 
                        $performer = $topPerformers[$i];
                        $rank = $performer->rank;
                        $rankConfigs = [
                            'S' => ['color' => '#facc15', 'bg' => 'rgba(250, 204, 21, 0.15)', 'glow' => 'rgba(250, 204, 21, 0.3)'],
                            'A' => ['color' => '#22d3ee', 'bg' => 'rgba(34, 211, 238, 0.12)', 'glow' => 'rgba(34, 211, 238, 0.2)'],
                            'B' => ['color' => '#a855f7', 'bg' => 'rgba(168, 85, 247, 0.12)', 'glow' => 'rgba(168, 85, 247, 0.2)'],
                            'C' => ['color' => '#3b82f6', 'bg' => 'rgba(59, 130, 246, 0.12)', 'glow' => 'rgba(59, 130, 246, 0.2)'],
                            'D' => ['color' => '#22c55e', 'bg' => 'rgba(34, 197, 94, 0.12)', 'glow' => 'rgba(34, 197, 94, 0.2)'],
                            'E' => ['color' => '#6b7280', 'bg' => 'rgba(107, 114, 128, 0.1)', 'glow' => 'rgba(107, 114, 128, 0.1)'],
                        ];
                        $config = $rankConfigs[$rank] ?? $rankConfigs['E'];
                    @endphp
                    <div class="performer-card" data-tilt data-tilt-glare data-tilt-max-glare="0.3">
                        <div class="bg-bg-card p-6 relative group transition-all h-full rounded-lg" 
                             style="border-right: 4px solid {{ $config['color'] }}; border-bottom: 4px solid {{ $config['color'] }}; background-color: {{ $config['bg'] }}; box-shadow: 0 4px 15px {{ $config['glow'] }};">
                            <div class="absolute top-0 right-0 font-heading font-bold px-3 py-1 text-xs rounded-bl" style="background-color: {{ $config['color'] }}; color: #000;">TOP #{{ $i + 1 }}</div>
                            <div class="flex items-center gap-4 md:gap-6">
                                <div class="w-16 h-16 md:w-20 md:h-20 bg-black/40 relative overflow-hidden flex-shrink-0 rounded" style="border: 2px solid {{ $config['color'] }};">
                                    <div class="absolute inset-0" style="background: linear-gradient(to top, {{ $config['color'] }}44, transparent);"></div>
                                    @if($performer->photo_path)
                                        <img src="{{ asset('storage/' . $performer->photo_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center font-heading text-xs" style="color: {{ $config['color'] }}88;">USER</div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-1 flex flex-col">
                                        <p class="text-[10px] md:text-xs font-heading font-bold uppercase tracking-wider opacity-70" style="color: {{ $config['color'] }};">{{ optional($performer->batch)->name ?? 'UNASSIGNED' }}</p>
                                        <p class="text-[9px] text-white/40 uppercase truncate max-w-[150px]">{{ $performer->school_name ?? 'Unknown School' }}</p>
                                    </div>
                                    <h3 class="text-base md:text-lg leading-tight mb-1 truncate font-bold text-white uppercase">{{ $performer->full_name }}</h3>
                                    <p class="text-xs font-mono font-bold text-system-blue mb-3">{{ number_format($performer->total_points) }} XP</p>
                                    
                                    <div class="flex justify-between items-center pt-2 border-t border-white/5">
                                        <span class="text-[10px] font-heading opacity-50 tracking-widest">RANK_SECTOR</span>
                                        <span class="text-xs font-bold px-2 py-0.5 rounded shadow-sm" style="background-color: {{ $config['color'] }}; color: #000;">
                                            @if($rank === 'S') ⭐ @endif RANK {{ $rank }} @if($rank === 'S') ⭐ @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Placeholder Card: Kamu Berikutnya -->
                    <div class="performer-card">
                        <div class="bg-bg-card border-r-4 border-b-4 border-dashed border-grey-shield/30 p-6 relative group hover:border-primary/50 transition-all h-full rounded-lg">
                            <div class="absolute top-0 right-0 bg-grey-shield/50 text-white/40 font-heading font-bold px-3 py-1 text-xs rounded-bl">TOP #{{ $i + 1 }}</div>
                            <div class="flex items-center gap-4 md:gap-6">
                                <div class="w-16 h-16 md:w-20 md:h-20 bg-grey-shield/30 border border-dashed border-grey-shield relative overflow-hidden flex items-center justify-center flex-shrink-0 rounded">
                                    <svg class="w-8 h-8 text-grey-shield" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-heading text-grey-shield mb-1">SLOT TERSEDIA</p>
                                    <h3 class="text-base md:text-lg leading-tight mb-2 text-white/30">Siap Jadi Top Performer?</h3>
                                    <div class="w-full bg-grey-shield/30 h-1 mt-2 rounded-full">
                                        <div class="bg-grey-shield/50 h-full w-0 rounded-full"></div>
                                    </div>
                                    <div class="flex justify-between text-[10px] font-heading mt-1 opacity-30">
                                        <span>SCORE</span>
                                        <span>??? XP</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endfor
        </div>
        
        <!-- Slider Dots (for more than 3 performers) -->
        @if($topPerformers->count() > 3)
        <div class="flex justify-center gap-2 mt-4">
            @for($i = 0; $i < ceil($topPerformers->count() / 3); $i++)
                <button class="slider-dot w-2 h-2 rounded-full {{ $i === 0 ? 'bg-primary' : 'bg-grey-shield' }} hover:bg-primary transition-all" data-slide="{{ $i }}"></button>
            @endfor
        </div>
        @endif
    </section>

    <!-- Section 2: Batch List (Historical Archive) -->
    <section>
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-6 border-l-4 border-primary pl-4">
            <div>
                <h2 class="text-xl md:text-2xl">Historical Archive</h2>
                <p class="text-xs text-white/50 font-heading">Accessing personnel records from all active & alumni batches</p>
            </div>
            <form action="{{ url('/') }}" method="GET" class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." class="bg-bg-deep border border-grey-shield px-4 py-2 text-sm font-heading focus:border-primary outline-none rounded-lg w-40 md:w-48">
                <button type="submit" class="bg-primary text-bg-deep px-5 py-2 text-sm font-heading font-bold uppercase hover:bg-system-gold transition-all rounded-lg">Filter</button>
            </form>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($batches as $batch)
                @if($batch->is_active)
                    {{-- Active Batch Card --}}
                    <a href="{{ route('batch.show', $batch) }}" data-tilt data-tilt-scale="1.05" data-tilt-glare data-tilt-max-glare="0.2" class="group block p-4 bg-bg-card border border-secondary/30 hover:border-secondary relative overflow-hidden transition-all rounded-lg">
                        {{-- Corner Accents --}}
                        <div class="absolute top-0 left-0 w-2 h-2 border-t border-l border-secondary opacity-50 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-0 right-0 w-2 h-2 border-b border-r border-secondary opacity-50 group-hover:opacity-100 transition-opacity"></div>
                        
                        <div class="flex justify-between items-start mb-2 md:mb-4">
                            <span class="text-2xl md:text-4xl font-heading font-bold text-secondary/20 group-hover:text-secondary/40 transition-colors">{{ $batch->year }}</span>
                            <span class="text-[10px] md:text-xs font-heading px-2 md:px-3 py-0.5 md:py-1 bg-secondary text-bg-deep font-bold rounded">ACTIVE</span>
                        </div>
                        
                        <h4 class="text-sm md:text-base font-heading mb-1 text-white">{{ $batch->name }}</h4>
                        <p class="text-xs md:text-sm text-white/50 group-hover:text-white/70 transition-colors">{{ $batch->interns_count }} Operatives</p>
                        
                        <div class="mt-4 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all translate-x-[-10px] group-hover:translate-x-0">
                            <span class="text-[10px] font-heading text-secondary">ACCESS SECTOR</span>
                            <span class="w-4 h-[1px] bg-secondary"></span>
                        </div>
                    </a>
                @else
                    {{-- Alumni Batch Card --}}
                    <a href="{{ route('batch.show', $batch) }}" data-tilt data-tilt-scale="1.02" class="group block p-4 bg-bg-card border border-system-blue/20 hover:border-system-blue/50 relative overflow-hidden transition-all rounded-lg">
                        {{-- Corner Accents --}}
                        <div class="absolute top-0 left-0 w-2 h-2 border-t border-l border-system-blue/30 opacity-50 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute bottom-0 right-0 w-2 h-2 border-b border-r border-system-blue/30 opacity-50 group-hover:opacity-100 transition-opacity"></div>
                        
                        <div class="flex justify-between items-start mb-2 md:mb-4">
                            <span class="text-2xl md:text-4xl font-heading font-bold text-system-blue/15 group-hover:text-system-blue/30 transition-colors">{{ $batch->year }}</span>
                            <span class="text-[10px] md:text-xs font-heading px-2 md:px-3 py-0.5 md:py-1 bg-system-blue/20 text-system-blue border border-system-blue/30 rounded">ALUMNI</span>
                        </div>
                        
                        <h4 class="text-sm md:text-base font-heading mb-1 text-white/80 group-hover:text-white transition-colors">{{ $batch->name }}</h4>
                        <p class="text-xs md:text-sm text-white/50 group-hover:text-white/70 transition-colors">{{ $batch->interns_count }} Operatives</p>
                        
                        <div class="mt-4 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all translate-x-[-10px] group-hover:translate-x-0">
                            <span class="text-[10px] font-heading text-white/60">VIEW ARCHIVE</span>
                            <span class="w-4 h-[1px] bg-white/60"></span>
                        </div>
                    </a>
                @endif
            @empty
                <div class="col-span-4 text-center py-12 border border-dashed border-grey-shield opacity-30">
                    EMPTY ARCHIVE
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-12">
            {{ $batches->links('pagination::simple-tailwind') }}
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('performers-slider');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    const dots = document.querySelectorAll('.slider-dot');
    let currentSlide = 0;
    const totalPerformers = {{ $topPerformers->count() }};
    const maxSlides = Math.max(0, Math.ceil(totalPerformers / 3) - 1);
    
    function updateSlider() {
        if (slider && totalPerformers > 3) {
            const cardWidth = slider.querySelector('.performer-card')?.offsetWidth || 0;
            const gap = 24; // 1.5rem
            slider.style.transform = `translateX(-${currentSlide * (cardWidth * 3 + gap * 3)}px)`;
            
            // Update dots
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-primary', i === currentSlide);
                dot.classList.toggle('bg-grey-shield', i !== currentSlide);
            });
        }
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            currentSlide = Math.max(0, currentSlide - 1);
            updateSlider();
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            currentSlide = Math.min(maxSlides, currentSlide + 1);
            updateSlider();
        });
    }
    
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            currentSlide = parseInt(dot.dataset.slide);
            updateSlider();
        });
    });
});
</script>
@endsection
