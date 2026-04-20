@extends('layouts.app')

@section('content')
<div class="px-4 md:px-6 py-6 md:py-10 space-y-8 md:space-y-12">
    
    <!-- Batch Header -->
    <section class="relative">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="w-10 h-10 border border-grey-shield flex items-center justify-center hover:bg-primary hover:border-primary hover:text-bg-deep transition-all rounded">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <div>
                    <h1 class="text-2xl md:text-3xl font-heading font-bold flex items-center gap-3">
                        <span class="w-2 h-8 bg-primary"></span>
                        {{ $batch->name }}
                    </h1>
                    <p class="text-sm text-white/50 font-heading mt-1">
                        Sector Year: {{ $batch->year }} 
                        <span class="mx-2">|</span>
                        Operatives: {{ $interns->count() }}
                    </p>
                </div>
            </div>
            
            @if($batch->is_active)
                <span class="px-4 py-2 border border-secondary text-secondary font-heading text-sm uppercase rounded">Active Sector</span>
            @else
                <span class="px-4 py-2 border border-grey-shield text-grey-shield font-heading text-sm uppercase rounded">Alumni Archive</span>
            @endif
        </div>
    </section>

    <!-- Section: Batch Members -->
    <section>
        <div class="flex items-center gap-3 mb-6 border-l-4 border-secondary pl-4">
            <h2 class="text-xl md:text-2xl">Registered Operatives</h2>
            <span class="text-xs font-heading text-white/40">{{ $interns->count() }} units</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-4 md:gap-6">
            @forelse($interns as $intern)
                @php 
                    $rank = $intern->rank;
                    // Simplified borders - thinner and cleaner
                    $borderClass = match($rank) {
                        'S' => 'border border-system-gold/40 shadow-none hover:shadow-[0_0_15px_rgba(250,204,21,0.1)]',
                        'A' => 'border border-system-danger/60',
                        'B' => 'border border-system-purple/60',
                        'C' => 'border border-system-blue/60',
                        'D' => 'border border-green-500/60',
                        default => 'border border-grey-shield/40',
                    };
                    // Lighter backgrounds
                    $bgClass = match($rank) {
                        'S' => 'bg-system-gold/5',
                        'A' => 'bg-system-danger/5',
                        'B' => 'bg-system-purple/5',
                        'C' => 'bg-system-blue/5',
                        'D' => 'bg-green-500/5',
                        default => 'bg-grey-shield/5',
                    };
                @endphp
                
                <div class="group relative rounded-lg overflow-hidden transition-all hover:scale-[1.02] hover:shadow-lg {{ $borderClass }} {{ $bgClass }}">
                    @if($rank === 'S')
                        <!-- Simplified Golden Corner (Lines only) -->
                        <div class="absolute top-0 left-0 w-6 h-6 pointer-events-none border-l-2 border-t-2 border-system-gold/50"></div>
                        <div class="absolute top-0 right-0 w-6 h-6 pointer-events-none border-r-2 border-t-2 border-system-gold/50"></div>
                        <div class="absolute bottom-0 left-0 w-6 h-6 pointer-events-none border-l-2 border-b-2 border-system-gold/50"></div>
                        <div class="absolute bottom-0 right-0 w-6 h-6 pointer-events-none border-r-2 border-b-2 border-system-gold/50"></div>
                    @endif

                    <!-- Photo Container -->
                    <div class="aspect-square relative overflow-hidden bg-bg-deep/30">
                        @if($intern->photo_path)
                            <img src="{{ asset('storage/' . $intern->photo_path) }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 loading="lazy"
                                 width="200"
                                 height="200"
                                 alt="{{ $intern->full_name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center opacity-20">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Info Section -->
                    <div class="p-3 text-center">
                        <h4 class="text-xs font-bold truncate mb-0.5 text-white/90" title="{{ $intern->full_name }}">{{ $intern->full_name }}</h4>
                        <!-- School Name -->
                        <p class="text-[10px] text-white/40 truncate mb-2" title="{{ $intern->school_name }}">{{ $intern->school_name }}</p>
                        
                        <div class="inline-block">
                             <span class="text-[9px] font-bold tracking-wider uppercase px-2 py-0.5 rounded border {{ match($rank) {
                                'S' => 'border-system-gold text-system-gold bg-system-gold/10',
                                'A' => 'border-system-danger text-system-danger bg-system-danger/10',
                                'B' => 'border-system-purple text-system-purple bg-system-purple/10',
                                'C' => 'border-system-blue text-system-blue bg-system-blue/10',
                                'D' => 'border-green-500 text-green-500 bg-green-500/10',
                                default => 'border-grey-shield text-grey-shield bg-grey-shield/10',
                            } }}">
                                {{ $rank === 'S' ? 'RANK S' : "RANK $rank" }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 border border-dashed border-white/10 rounded-2xl bg-white/5">
                    <svg class="w-16 h-16 mx-auto mb-4 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <p class="font-heading text-white/50 tracking-widest uppercase text-sm">No operatives registered in this sector</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Section: Gallery -->
    <section>
        <div class="flex items-center justify-between gap-3 mb-8 border-l-4 border-system-blue pl-6">
            <div>
                <h2 class="text-2xl font-heading font-bold tracking-tight">Sector Nexus Gallery</h2>
                <p class="text-xs text-white/40 font-heading uppercase tracking-widest mt-1">Event documentation & media archives</p>
            </div>
            @guest
                <div class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-system-gold animate-pulse"></div>
                    <span class="text-[10px] font-heading font-bold uppercase tracking-widest text-system-gold">Restricted Access</span>
                </div>
            @endguest
        </div>

        @guest
            <!-- Guest View: Locked Gallery -->
            <div class="relative group">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 filter blur-md opacity-30 transition-all group-hover:blur-lg">
                    @for($i = 0; $i < 4; $i++)
                    <div class="aspect-video bg-white/5 border border-white/10 rounded-xl overflow-hidden"></div>
                    @endfor
                </div>
                
                <!-- Lock Overlay -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center p-8 bg-bg-deep/80 border border-system-gold/20 rounded-2xl backdrop-blur-xl shadow-2xl max-w-sm mx-4">
                        <div class="w-16 h-16 bg-system-gold/10 border border-system-gold/30 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-system-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-heading font-bold text-white mb-2">ACCESS DENIED</h3>
                        <p class="text-sm text-white/50 mb-8 font-heading">Authorization protocol required to view sector media archives. Please login to proceed.</p>
                        <a href="{{ route('login') }}" class="flex items-center justify-center gap-3 px-8 py-3 bg-system-gold text-bg-deep font-heading font-black text-xs uppercase tracking-[0.2em] rounded-lg hover:bg-white hover:shadow-[0_0_30px_rgba(255,255,255,0.3)] transition-all">
                            Initiate Login
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Authenticated View: Gallery Folders -->
            @if($galleryFolders->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                    @foreach($galleryFolders as $folder)
                        <div class="group cursor-pointer" onclick="openGalleryModal('{{ addslashes($folder['title']) }}', {{ json_encode($folder['items']->map(fn($item) => ['type' => $item->type, 'file_path' => $item->file_path, 'youtube_url' => $item->youtube_url])) }})">
                            <!-- Folder Stack Effect -->
                            <div class="relative pt-3 transition-transform duration-300 group-hover:-translate-y-2">
                                <div class="absolute inset-0 bg-white/5 border border-white/10 rounded-xl translate-x-1 translate-y-1"></div>
                                <div class="absolute inset-0 bg-white/10 border border-white/20 rounded-xl translate-x-2 translate-y-2"></div>
                                
                                <div class="aspect-video bg-bg-card border-2 border-white/20 group-hover:border-system-blue/50 rounded-xl overflow-hidden relative z-10 shadow-2xl transition-colors">
                                    <!-- Thumbnail -->
                                    @if($folder['thumbnail']->file_path)
                                        <img src="{{ asset('storage/' . $folder['thumbnail']->file_path) }}" 
                                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                             loading="lazy"
                                             width="300"
                                             height="200">
                                    @elseif($folder['thumbnail']->youtube_url)
                                        @php
                                            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $folder['thumbnail']->youtube_url, $ytMatch);
                                            $ytId = $ytMatch[1] ?? null;
                                        @endphp
                                        @if($ytId)
                                            <img src="https://img.youtube.com/vi/{{ $ytId }}/mqdefault.jpg" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        @endif
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-white/5">
                                            <svg class="w-12 h-12 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-bg-deep via-transparent to-transparent opacity-60"></div>
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <div class="w-12 h-12 bg-system-blue/20 backdrop-blur-md rounded-full flex items-center justify-center border border-system-blue/40">
                                            <svg class="w-6 h-6 text-system-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19l7-7 7 7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    
                                    <!-- Count Badge -->
                                    <div class="absolute top-3 right-3 px-2 py-1 bg-bg-deep/80 backdrop-blur-md border border-white/10 rounded-md">
                                        <span class="text-[10px] font-heading font-black text-white/80 tracking-widest">{{ $folder['count'] }} UNIT</span>
                                    </div>
                                </div>
                            </div>
                            <h4 class="text-sm font-heading font-bold mt-6 tracking-wide text-white/70 group-hover:text-system-blue transition-colors text-center truncate px-2">{{ $folder['title'] }}</h4>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20 border border-dashed border-white/10 rounded-2xl bg-white/5">
                    <svg class="w-16 h-16 mx-auto mb-4 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="font-heading text-white/30 tracking-[0.2em] uppercase text-sm">Nexus Archive Empty</p>
                </div>
            @endif
        @endguest
    </section>
</div>

<!-- Gallery Modal (Enhanced) -->
<div id="gallery-modal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-bg-deep/95 backdrop-blur-xl" onclick="closeGalleryModal()"></div>
    <div class="absolute inset-4 md:inset-10 bg-bg-card border border-white/10 rounded-2xl overflow-hidden flex flex-col shadow-2xl">
        <!-- Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/5 bg-white/5">
            <div class="flex items-center gap-4">
                <div class="w-1 h-6 bg-system-blue"></div>
                <h3 id="gallery-modal-title" class="text-lg md:text-xl font-heading font-bold uppercase tracking-widest text-white"></h3>
            </div>
            <button onclick="closeGalleryModal()" class="w-10 h-10 flex items-center justify-center hover:bg-white/10 rounded-full transition-all text-white/50 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        
        <!-- Grid Content -->
        <div id="gallery-modal-content" class="flex-1 overflow-y-auto p-6 md:p-10">
            <div id="gallery-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                <!-- Items will be populated by JS -->
            </div>
        </div>
    </div>
</div>

<!-- Premium Lightbox with Navigation -->
<div id="lightbox" class="fixed inset-0 z-[60] hidden bg-bg-deep/98 backdrop-blur-2xl flex items-center justify-center select-none overflow-hidden">
    <!-- Header/Close -->
    <div class="absolute top-0 inset-x-0 h-20 flex items-center justify-between px-8 z-10">
        <div class="flex items-center gap-3">
            <span id="lightbox-counter" class="text-xs font-heading font-bold text-white/40 tracking-[0.3em]"></span>
        </div>
        <button onclick="closeLightbox()" class="w-12 h-12 flex items-center justify-center bg-white/5 hover:bg-white/10 border border-white/10 rounded-full transition-all text-white/70 hover:text-white group">
            <svg class="w-6 h-6 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <!-- Navigation -->
    <button onclick="prevItem()" class="absolute left-4 md:left-8 w-14 h-14 flex items-center justify-center bg-white/5 hover:bg-system-blue/20 border border-white/10 hover:border-system-blue/40 rounded-full transition-all text-white/50 hover:text-system-blue z-20 group">
        <svg class="w-6 h-6 -translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <button onclick="nextItem()" class="absolute right-4 md:right-8 w-14 h-14 flex items-center justify-center bg-white/5 hover:bg-system-blue/20 border border-white/10 hover:border-system-blue/40 rounded-full transition-all text-white/50 hover:text-system-blue z-20 group">
        <svg class="w-6 h-6 translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
    </button>

    <!-- Main Content Display -->
    <div id="lightbox-content" class="w-full max-w-6xl max-h-[85vh] px-4 flex items-center justify-center overflow-hidden animate-[fadeIn_0.5s_ease-out]">
        <!-- Dynamic Content (Image/Video) -->
    </div>
</div>

<style>
@keyframes fadeIn { from { opacity: 0; transform: scale(0.98); } to { opacity: 1; transform: scale(1); } }
</style>

<script>
let currentGalleryItems = [];
let currentIndex = 0;

function openGalleryModal(title, items) {
    currentGalleryItems = items;
    const modal = document.getElementById('gallery-modal');
    const titleEl = document.getElementById('gallery-modal-title');
    const grid = document.getElementById('gallery-grid');
    
    titleEl.textContent = title;
    grid.innerHTML = '';
    
    items.forEach((item, index) => {
        const div = document.createElement('div');
        div.className = 'group relative aspect-square bg-white/5 border border-white/10 rounded-xl overflow-hidden cursor-pointer transition-all hover:scale-105 hover:border-system-blue/50';
        
        let innerHTML = '';
        let clickHandler = () => { currentIndex = index; renderLightbox(); };

        if (item.type === 'photo' && item.file_path) {
            const src = '/storage/' + item.file_path;
            innerHTML = `<img src="${src}" class="w-full h-full object-cover" loading="lazy">`;
        } else if (item.type === 'video' && item.file_path) {
            const src = '/storage/' + item.file_path;
            innerHTML = `<video class="w-full h-full object-cover" muted><source src="${src}"></video><div class="absolute inset-0 flex items-center justify-center bg-black/20"><div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/40"><svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div></div>`;
        } else if (item.youtube_url) {
            const match = item.youtube_url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
            if (match) {
                innerHTML = `<img src="https://img.youtube.com/vi/${match[1]}/mqdefault.jpg" class="w-full h-full object-cover"><div class="absolute inset-0 flex items-center justify-center bg-black/20"><div class="w-12 h-12 bg-system-danger/20 backdrop-blur-md rounded-full flex items-center justify-center border border-system-danger/40"><svg class="w-6 h-6 text-system-danger" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div></div>`;
            }
        }
        
        div.innerHTML = innerHTML + `<div class="absolute inset-0 bg-gradient-to-t from-system-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>`;
        div.onclick = clickHandler;
        grid.appendChild(div);
    });
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function renderLightbox() {
    const lightbox = document.getElementById('lightbox');
    const content = document.getElementById('lightbox-content');
    const counter = document.getElementById('lightbox-counter');
    const item = currentGalleryItems[currentIndex];
    
    counter.textContent = `${currentIndex + 1} / ${currentGalleryItems.length}`;
    content.innerHTML = '';
    
    if (item.type === 'photo' && item.file_path) {
        content.innerHTML = `<img src="/storage/${item.file_path}" class="max-w-full max-h-[85vh] object-contain shadow-2xl rounded-xl border border-white/10">`;
    } else if (item.type === 'video' && item.file_path) {
        content.innerHTML = `<video src="/storage/${item.file_path}" controls autoplay class="max-w-full max-h-[85vh] shadow-2xl rounded-xl border border-white/10"></video>`;
    } else if (item.youtube_url) {
        const match = item.youtube_url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
        if (match) {
            content.innerHTML = `<div class="w-full aspect-video max-w-5xl"><iframe width="100%" height="100%" src="https://www.youtube.com/embed/${match[1]}?autoplay=1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen class="rounded-2xl shadow-2xl border border-white/10"></iframe></div>`;
        }
    }
    
    lightbox.classList.remove('hidden');
}

function nextItem() {
    currentIndex = (currentIndex + 1) % currentGalleryItems.length;
    renderLightbox();
}

function prevItem() {
    currentIndex = (currentIndex - 1 + currentGalleryItems.length) % currentGalleryItems.length;
    renderLightbox();
}

function closeGalleryModal() {
    document.getElementById('gallery-modal').classList.add('hidden');
    document.body.style.overflow = '';
}

function closeLightbox() {
    document.getElementById('lightbox-content').innerHTML = '';
    document.getElementById('lightbox').classList.add('hidden');
}

document.addEventListener('keydown', function(e) {
    if (document.getElementById('lightbox').classList.contains('hidden')) return;
    if (e.key === 'ArrowRight') nextItem();
    if (e.key === 'ArrowLeft') prevItem();
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endsection
