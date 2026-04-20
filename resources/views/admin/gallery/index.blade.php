@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold"></span>
                MEDIA_NEXUS
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Sector Visuals // WebP Optimized // Archive Feed</p>
        </div>
        
        <button onclick="document.getElementById('upload-modal').classList.remove('hidden')" class="px-4 py-2 bg-system-gold text-xs font-heading font-bold text-bg-deep rounded uppercase tracking-widest hover:shadow-[0_0_15px_#FFD700] transition-all">
            Initiate_Upload
        </button>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.gallery.index') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="w-48">
                <select name="batch_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-gold">
                    <option value="">All Sectors</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-48">
                <select name="type" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-gold">
                    <option value="">All Types</option>
                    <option value="photo" {{ request('type') == 'photo' ? 'selected' : '' }}>Photo</option>
                    <option value="video" {{ request('type') == 'video' ? 'selected' : '' }}>Video</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-[10px] font-bold text-white uppercase hover:bg-white/10 transition-all">
                Sync_Nexus
            </button>
        </form>
    </div>

    <!-- Media Grid (Folders) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        @forelse($media as $album)
            <div onclick="openAlbum('{{ $album->title }}', {{ $album->all_items->toJson() }})" class="glass-panel rounded-2xl overflow-hidden group border border-white/5 hover:border-system-gold/50 transition-all flex flex-col cursor-pointer relative">
                <!-- Folder Icon / Preview Stack -->
                <div class="aspect-square relative bg-bg-deep overflow-hidden p-3">
                    <div class="w-full h-full relative">
                        <!-- Preview Images Stack Effect -->
                        @php $previews = $album->all_items->take(3); @endphp
                        @foreach($previews as $index => $prev)
                            <div class="absolute inset-0 rounded-lg overflow-hidden border border-white/10 transition-all duration-500 group-hover:rotate-0" 
                                 style="transform: translate({{ $index * 4 }}px, {{ $index * -4 }}px) rotate({{ ($index - 1) * 2 }}deg); z-index: {{ 10 - $index }}; opacity: {{ 1 - ($index * 0.2) }}">
                                @if($prev->type === 'photo')
                                    <img src="{{ asset('storage/'.$prev->file_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-red-950/40 flex items-center justify-center">
                                        <svg class="w-8 h-8 text-system-gold/50" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path></svg>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Item Count Badge -->
                    <div class="absolute top-4 right-4 z-20 px-2 py-1 bg-system-gold text-bg-deep text-[10px] font-black rounded shadow-lg">
                        {{ $album->items_count }} {{ $album->items_count > 1 ? 'ITEMS' : 'ITEM' }}
                    </div>
                </div>

                <div class="p-4 border-t border-white/5">
                    <h3 class="text-xs font-bold text-white truncate uppercase tracking-wider">{{ $album->title ?: 'UNTITLED_COLLECTION' }}</h3>
                    <div class="flex items-center justify-between mt-2">
                        <span class="text-[9px] text-text-dim font-heading uppercase">{{ $album->batch->name }}</span>
                        <div class="flex gap-1">
                            @if($album->all_items->where('type', 'photo')->count() > 0)
                                <div class="w-1 h-1 rounded-full bg-system-gold"></div>
                            @endif
                            @if($album->all_items->where('type', 'video')->count() > 0)
                                <div class="w-1 h-1 rounded-full bg-system-danger"></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center glass-panel rounded-2xl">
                <p class="text-sm text-text-dim italic">NEXUS_IS_VOID // NO_DATA_TRANSMITTED</p>
            </div>
        @endforelse
    </div>

    <!-- Album Preview Modal -->
    <div id="album-modal" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-bg-deep/95 backdrop-blur-xl" onclick="closeAlbum()"></div>
        <div class="relative w-full max-w-6xl glass-panel rounded-3xl overflow-hidden border border-white/10 animate-system-boot">
            <!-- Modal Header -->
            <div class="bg-white/[0.02] px-8 py-6 border-b border-white/5 flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-1 h-6 bg-system-gold rounded-full"></div>
                    <div>
                        <h2 id="modal-album-title" class="text-xl font-heading font-black text-white tracking-widest uppercase"></h2>
                        <p id="modal-album-meta" class="text-[10px] text-text-dim font-heading uppercase tracking-widest mt-0.5"></p>
                    </div>
                </div>
                <button onclick="closeAlbum()" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/5 hover:bg-white/10 transition-all text-text-dim hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Modal Content (Grid of items in folder) -->
            <div class="p-8 max-h-[70vh] overflow-y-auto custom-scrollbar">
                <div id="album-items-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <!-- Javascript will populate this -->
                </div>
            </div>
        </div>
    </div>


    <!-- Upload Modal -->
    <div id="upload-modal" class="hidden fixed inset-0 z-[100] bg-bg-deep/80 backdrop-blur-md transition-all duration-300">
        <div class="flex items-center justify-center min-h-screen p-4">
            <!-- Modal Content -->
            <div class="bg-[#0A0A0B] w-full max-w-xl p-0 rounded-2xl border border-white/10 shadow-2xl overflow-hidden animate-system-boot relative">
                <!-- Header -->
                <div class="bg-white/[0.02] px-8 py-6 border-b border-white/5 flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-1 h-6 bg-system-gold rounded-full"></div>
                        <h2 class="text-lg font-heading font-bold text-white tracking-wide">Upload Media Asset</h2>
                    </div>
                    <button onclick="document.getElementById('upload-modal').classList.add('hidden')" class="w-10 h-10 flex items-center justify-center rounded-xl bg-white/5 hover:bg-white/10 transition-all text-text-dim hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6" id="upload-form">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-text-dim uppercase tracking-wider">Target Sector</label>
                            <select name="batch_id" required class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3.5 text-sm text-white outline-none focus:border-system-gold/50 transition-all appearance-none cursor-pointer">
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}">{{ $batch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-text-dim uppercase tracking-wider">Media Category</label>
                            <select name="type" id="media-type" required class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3.5 text-sm text-white outline-none focus:border-system-gold/50 transition-all appearance-none cursor-pointer">
                                <option value="photo">Photo (WEBP/JPG)</option>
                                <option value="video">Video (MP4/Youtube)</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-text-dim uppercase tracking-wider">Asset Title</label>
                        <input type="text" name="title" placeholder="Enter asset description..." required
                            class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3.5 text-sm text-white focus:border-system-gold/50 outline-none transition-all placeholder:text-text-dim/30">
                    </div>

                    <!-- Video Method Toggle -->
                    <div id="video-protocol" class="space-y-3 hidden">
                        <label class="text-xs font-bold text-system-gold uppercase tracking-wider">Transmission Protocol</label>
                        <div class="flex p-1 bg-white/5 rounded-xl border border-white/5">
                            <button type="button" onclick="setVideoMethod('url')" id="method-url" class="flex-1 py-3 bg-system-gold text-bg-deep rounded-lg text-xs font-black uppercase transition-all">Link YouTube</button>
                            <button type="button" onclick="setVideoMethod('upload')" id="method-upload" class="flex-1 py-3 text-text-dim hover:text-white rounded-lg text-xs font-bold uppercase transition-all">Direct Upload</button>
                        </div>
                        <input type="hidden" id="video-method-input" value="url">
                    </div>

                    <!-- Input Area -->
                    <div class="relative">
                        <!-- File Upload -->
                        <div id="payload-upload" class="space-y-2">
                            <label id="upload-label" class="text-xs font-bold text-text-dim uppercase tracking-wider">Payload Transceiver</label>
                            <div class="relative group">
                                <input type="file" name="file[]" id="file-input" multiple
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-50">
                                <div class="w-full bg-bg-deep border-2 border-dashed border-white/10 rounded-2xl p-10 flex flex-col items-center justify-center group-hover:border-system-gold/30 transition-all bg-gradient-to-b from-transparent to-white/[1%]">
                                    <div id="upload-icon" class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center mb-4 group-hover:bg-system-gold/10 group-hover:text-system-gold transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                    </div>
                                    <span id="file-name" class="text-xs text-text-dim uppercase font-bold tracking-widest group-hover:text-white transition-colors">Select media file to upload</span>
                                    <p class="text-[10px] text-text-dim/50 mt-1 uppercase font-bold tracking-tighter">Support: WEBP, JPG, PNG, MP4 (MAX 50MB)</p>
                                </div>
                            </div>
                        </div>

                        <!-- URL Input -->
                        <div id="payload-url" class="space-y-2 hidden">
                            <label class="text-xs font-bold text-text-dim uppercase tracking-wider">YouTube Transmission Link</label>
                            <div class="relative">
                                <input type="url" name="youtube_url" id="youtube_url" placeholder="https://youtube.com/watch?v=..."
                                    class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-4 text-sm text-white focus:border-system-gold/50 outline-none transition-all placeholder:text-text-dim/20">
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div id="progress-container" class="hidden mt-6 space-y-2">
                            <div class="flex justify-between items-center text-[10px] uppercase font-bold">
                                <span class="text-system-gold" id="progress-status">Transmitting Data...</span>
                                <span class="text-white" id="progress-percent">0%</span>
                            </div>
                            <div class="w-full h-1.5 bg-white/5 rounded-full overflow-hidden">
                                <div id="progress-bar" class="h-full bg-system-gold w-0 transition-all duration-300 shadow-[0_0_10px_#FFD600]"></div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pt-4">
                        <button type="button" id="cancel-btn" onclick="abortTransmission(); document.getElementById('upload-modal').classList.add('hidden')" 
                            class="py-4 bg-white/5 border border-white/10 text-xs font-bold text-white uppercase rounded-xl hover:bg-white/10 transition-all tracking-widest">Cancel</button>
                        <button type="submit" id="submit-btn"
                            class="py-4 bg-system-gold text-bg-deep text-xs font-black uppercase rounded-xl hover:shadow-[0_4px_20px_rgba(255,214,0,0.3)] transition-all tracking-widest">Initialize Sync</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const mediaType = document.getElementById('media-type');
        const videoProtocol = document.getElementById('video-protocol');
        const payloadUpload = document.getElementById('payload-upload');
        const payloadUrl = document.getElementById('payload-url');
        const uploadLabel = document.getElementById('upload-label');
        const videoMethodInput = document.getElementById('video-method-input');
        const fileInput = document.getElementById('file-input');
        const fileName = document.getElementById('file-name');
        const form = document.getElementById('upload-form');
        const progressContainer = document.getElementById('progress-container');
        const progressBar = document.getElementById('progress-bar');
        const progressPercent = document.getElementById('progress-percent');
        const progressStatus = document.getElementById('progress-status');

        mediaType.addEventListener('change', function() {
            if (this.value === 'photo') {
                videoProtocol.classList.add('hidden');
                payloadUpload.classList.remove('hidden');
                payloadUrl.classList.add('hidden');
                uploadLabel.innerText = 'Upload Photo Asset';
                fileInput.setAttribute('accept', 'image/*');
                fileInput.required = true;
                document.getElementById('youtube_url').required = false;
            } else {
                videoProtocol.classList.remove('hidden');
                setVideoMethod(videoMethodInput.value);
            }
        });

        let currentXHR = null;
        let isAborted = false;

        form.addEventListener('submit', async function(e) {
            if (mediaType.value === 'photo' || (mediaType.value === 'video' && videoMethodInput.value === 'upload')) {
                const files = fileInput.files;
                if (files.length > 0) {
                    e.preventDefault();
                    isAborted = false;
                    
                    // Group files into batches (Max 15MB for better memory stability during WebP conversion)
                    const batches = [];
                    let currentBatch = [];
                    let currentBatchSize = 0;
                    const limit = 15 * 1024 * 1024; 

                    for (let i = 0; i < files.length; i++) {
                        if (currentBatchSize + files[i].size > limit && currentBatch.length > 0) {
                            batches.push(currentBatch);
                            currentBatch = [];
                            currentBatchSize = 0;
                        }
                        currentBatch.push(files[i]);
                        currentBatchSize += files[i].size;
                    }
                    if (currentBatch.length > 0) batches.push(currentBatch);

                    startSequentialUpload(batches);
                }
            }
        });

        function abortTransmission() {
            isAborted = true;
            if (currentXHR) {
                currentXHR.abort();
                currentXHR = null;
            }
            progressStatus.innerText = 'Transmission Aborted.';
            progressStatus.classList.replace('text-system-gold', 'text-system-danger');
            
            setTimeout(() => {
                progressContainer.classList.add('hidden');
                document.getElementById('submit-btn').disabled = false;
                progressStatus.classList.replace('text-system-danger', 'text-system-gold');
            }, 1000);
        }

        async function startSequentialUpload(batches) {
            progressContainer.classList.remove('hidden');
            document.getElementById('submit-btn').disabled = true;
            // cancel-btn remains enabled
            
            const totalBatches = batches.length;

            for (let i = 0; i < totalBatches; i++) {
                if (isAborted) return;

                // Add small delay between batches to let server breathe
                if (i > 0) await new Promise(resolve => setTimeout(resolve, 800));

                const batch = batches[i];
                progressStatus.innerText = `Transmitting Batch ${i + 1}/${totalBatches}...`;
                
                try {
                    await uploadBatch(batch, (percent) => {
                        if (isAborted) return;
                        // Overall progress calculation
                        const overallPercent = Math.round(((i / totalBatches) * 100) + (percent / totalBatches));
                        progressBar.style.width = overallPercent + '%';
                        progressPercent.innerText = overallPercent + '%';
                    });
                } catch (error) {
                    if (isAborted) return;
                    alert('Transmission Failed at Batch ' + (i + 1) + ': ' + error);
                    document.getElementById('submit-btn').disabled = false;
                    progressContainer.classList.add('hidden');
                    return;
                }
            }

            if (isAborted) return;
            progressStatus.innerText = 'All Transmissions Complete. Reloading...';
            progressBar.style.width = '100%';
            progressPercent.innerText = '100%';
            setTimeout(() => window.location.reload(), 1000);
        }

        function uploadBatch(batch, onProgress) {
            return new Promise((resolve, reject) => {
                const formData = new FormData();
                
                const otherInputs = form.querySelectorAll('input:not([type="file"]), select');
                otherInputs.forEach(input => {
                    if (input.name) formData.append(input.name, input.value);
                });

                batch.forEach(file => {
                    formData.append('file[]', file);
                });

                const xhr = new XMLHttpRequest();
                currentXHR = xhr;

                xhr.upload.addEventListener('progress', (e) => {
                    if (e.lengthComputable) {
                        const percent = Math.round((e.loaded / e.total) * 100);
                        onProgress(percent);
                    }
                });

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4) {
                        currentXHR = null;
                        if (xhr.status === 200 || xhr.status === 302) {
                            resolve();
                        } else if (xhr.status === 0) {
                            // Aborted
                            reject('Aborted');
                        } else {
                            reject(xhr.status === 413 ? 'Payload Too Large' : 'Service Disrupted (' + xhr.status + ')');
                        }
                    }
                };

                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.send(formData);
            });
        }

        function openAlbum(title, items) {
            const modal = document.getElementById('album-modal');
            const titleEl = document.getElementById('modal-album-title');
            const metaEl = document.getElementById('modal-album-meta');
            const grid = document.getElementById('album-items-grid');

            titleEl.innerText = title;
            metaEl.innerText = `${items.length} ASSETS_LOCATED_IN_NEXUS`;
            grid.innerHTML = '';

            items.forEach(item => {
                const card = document.createElement('div');
                card.className = 'glass-panel rounded-xl overflow-hidden border border-white/5 flex flex-col group';
                
                let mediaHtml = '';
                if (item.type === 'photo') {
                    mediaHtml = `<img src="/storage/${item.file_path}" class="w-full h-40 object-cover group-hover:scale-110 transition-transform duration-500">`;
                } else {
                    mediaHtml = `
                        <div class="w-full h-40 bg-bg-deep flex items-center justify-center">
                            <svg class="w-10 h-10 text-system-gold/30" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path></svg>
                        </div>`;
                }

                card.innerHTML = `
                    <div class="relative overflow-hidden aspect-video">
                        ${mediaHtml}
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                             ${item.type === 'photo' ? `<a href="/storage/${item.file_path}" target="_blank" class="p-2 bg-white/10 rounded-lg hover:bg-system-gold hover:text-bg-deep transition-all text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a>` : ''}
                             ${item.youtube_url ? `<a href="${item.youtube_url}" target="_blank" class="p-2 bg-red-600/20 rounded-lg hover:bg-red-600 transition-all text-white"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>` : ''}
                             <form action="/admin/gallery/${item.id}" method="POST" onsubmit="return confirm('Purge individual asset?')">
                                <input type="hidden" name="_token" value="${document.querySelector('input[name="_token"]').value}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="p-2 bg-system-danger/20 text-system-danger rounded-lg hover:bg-system-danger hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                             </form>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });

            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeAlbum() {
            document.getElementById('album-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function setVideoMethod(method) {
            videoMethodInput.value = method;
            const btnUrl = document.getElementById('method-url');
            const btnUpload = document.getElementById('method-upload');

            if (method === 'url') {
                payloadUpload.classList.add('hidden');
                payloadUrl.classList.remove('hidden');
                btnUrl.className = "flex-1 py-3 bg-system-gold text-bg-deep rounded-lg text-xs font-black uppercase transition-all";
                btnUpload.className = "flex-1 py-3 text-text-dim hover:text-white rounded-lg text-xs font-bold uppercase transition-all";
                document.getElementById('youtube_url').required = true;
                fileInput.required = false;
            } else {
                payloadUpload.classList.remove('hidden');
                payloadUrl.classList.add('hidden');
                btnUrl.className = "flex-1 py-3 text-text-dim hover:text-white rounded-lg text-xs font-bold uppercase transition-all";
                btnUpload.className = "flex-1 py-3 bg-system-gold text-bg-deep rounded-lg text-xs font-black uppercase transition-all";
                uploadLabel.innerText = 'Upload Video File';
                fileInput.setAttribute('accept', 'video/*');
                fileInput.required = true;
                document.getElementById('youtube_url').required = false;
            }
        }

        fileInput.addEventListener('change', function() {
            if (this.files && this.files.length > 0) {
                if (this.files.length === 1) {
                    fileName.innerText = this.files[0].name;
                } else {
                    fileName.innerText = this.files.length + ' files selected for transmission';
                }
                fileName.classList.remove('text-text-dim');
                fileName.classList.add('text-system-gold');
            } else {
                fileName.innerText = 'Select media file to upload';
                fileName.classList.add('text-text-dim');
                fileName.classList.remove('text-system-gold');
            }
        });
    </script>
</div>
@endsection
