@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.batches.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">RECONFIGURE_SECTOR</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Modifying sector parameters for {{ $batch->name }}</p>
        </div>
    </div>

    <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
        <form action="{{ route('admin.batches.update', $batch->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Sector_Name</label>
                <input type="text" name="name" value="{{ old('name', $batch->name) }}" required
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-secondary outline-none transition-all">
                @error('name') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Operational_Year</label>
                <input type="number" name="year" value="{{ old('year', $batch->year) }}" required
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-secondary outline-none transition-all">
                @error('year') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="p-4 bg-white/5 rounded-xl border border-white/10 flex items-center justify-between">
                <div>
                    <span class="block text-xs font-bold text-white uppercase tracking-widest">Operational_Status</span>
                    <span class="text-[10px] text-text-dim uppercase">Current state: {{ $batch->is_active ? 'ONLINE' : 'OFFLINE' }}</span>
                </div>
                <select name="is_active" class="bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none">
                    <option value="1" {{ $batch->is_active ? 'selected' : '' }}>ACTIVE</option>
                    <option value="0" {{ !$batch->is_active ? 'selected' : '' }}>INACTIVE</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Supervisor_Name <span class="text-system-blue/50">(Pembimbing Industri)</span></label>
                <input type="text" name="supervisor_name" value="{{ old('supervisor_name', $batch->supervisor_name) }}"
                    placeholder="Nama lengkap pembimbing dari industri"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-secondary outline-none transition-all placeholder:text-white/20">
                @error('supervisor_name') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Supervisor_Title <span class="text-system-blue/50">(Jabatan)</span></label>
                <input type="text" name="supervisor_title" value="{{ old('supervisor_title', $batch->supervisor_title) }}"
                    placeholder="Contoh: Manager HRD, Senior Engineer, dll"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-secondary outline-none transition-all placeholder:text-white/20">
                @error('supervisor_title') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- COMPANY STAMP SECTION --}}
            <div class="space-y-3 border border-system-blue/20 p-4 rounded-xl">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Cap Perusahaan <span class="text-system-blue/50">(Untuk PDF Logbook)</span></label>

                {{-- Current stamp preview --}}
                @if($batch->company_stamp_path)
                    <div class="flex items-center gap-3 p-3 bg-white/5 rounded-lg">
                        <img src="{{ asset('storage/' . $batch->company_stamp_path) }}" alt="Cap saat ini" class="w-16 h-16 object-contain rounded border border-system-blue/30">
                        <div>
                            <p class="text-[10px] text-system-blue font-bold uppercase tracking-widest">Cap Terpasang</p>
                            <p class="text-[9px] text-text-dim mt-1">Pilih atau upload baru untuk mengganti</p>
                        </div>
                    </div>
                @endif

                {{-- Tabs: Upload vs Gallery --}}
                <div class="flex gap-2">
                    <button type="button" onclick="switchTab('upload')" id="tab-upload"
                        class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg bg-system-blue text-bg-deep transition-all">
                        Upload Baru
                    </button>
                    <button type="button" onclick="switchTab('gallery')" id="tab-gallery"
                        class="px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg bg-white/5 text-text-dim hover:text-white transition-all">
                        Pilih dari Galeri
                    </button>
                </div>

                {{-- Upload Tab --}}
                <div id="panel-upload" class="space-y-2">
                    <div class="relative border-2 border-dashed border-system-blue/30 rounded-xl p-6 text-center group hover:border-system-blue transition-all cursor-pointer">
                        <input type="file" name="company_stamp_file" id="stamp-file-input" accept="image/*"
                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                        <div id="stamp-preview-area">
                            <svg class="w-8 h-8 text-text-dim mx-auto mb-2 group-hover:text-system-blue transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            <p class="text-[10px] text-text-dim group-hover:text-white uppercase font-bold tracking-widest">Upload Cap Perusahaan</p>
                            <p class="text-[8px] text-white/20 mt-1">PNG / JPG / WEBP (PNG transparan direkomendasikan)</p>
                        </div>
                        <img id="stamp-new-preview" src="" class="hidden max-h-24 mx-auto rounded mt-2">
                    </div>
                </div>

                {{-- Gallery Tab --}}
                <div id="panel-gallery" class="hidden space-y-2">
                    <input type="hidden" name="company_stamp_path" id="gallery-stamp-path" value="">
                    <p class="text-[10px] text-text-dim uppercase">Pilih gambar dari galeri yang sudah ada:</p>
                    <div class="grid grid-cols-4 gap-2 max-h-48 overflow-y-auto pr-1">
                        @foreach($galleryImages as $img)
                            <div onclick="selectGalleryImage('{{ $img->file_path }}', this)"
                                class="gallery-item cursor-pointer border-2 border-transparent rounded-lg overflow-hidden hover:border-system-blue transition-all aspect-square">
                                <img src="{{ asset('storage/' . $img->file_path) }}" class="w-full h-full object-cover">
                            </div>
                        @endforeach
                        @if($galleryImages->isEmpty())
                            <p class="col-span-4 text-[10px] text-text-dim italic text-center py-4">Galeri kosong. Upload ke Media Nexus terlebih dahulu.</p>
                        @endif
                    </div>
                    @if(!empty($selectedGalleryPath))
                        <p class="text-[10px] text-system-blue">Terpilih: {{ $selectedGalleryPath }}</p>
                    @endif
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-secondary text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#9D00FF] transition-all">
                    SAVE_RECONFIGURATION
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Tab switching
    function switchTab(tab) {
        const uploadPanel = document.getElementById('panel-upload');
        const galleryPanel = document.getElementById('panel-gallery');
        const tabUpload = document.getElementById('tab-upload');
        const tabGallery = document.getElementById('tab-gallery');
        const stampFileInput = document.getElementById('stamp-file-input');
        const galleryPath = document.getElementById('gallery-stamp-path');

        if (tab === 'upload') {
            uploadPanel.classList.remove('hidden');
            galleryPanel.classList.add('hidden');
            tabUpload.className = 'px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg bg-system-blue text-bg-deep transition-all';
            tabGallery.className = 'px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg bg-white/5 text-text-dim hover:text-white transition-all';
            galleryPath.name = ''; // disable gallery path when in upload mode
            stampFileInput.name = 'company_stamp_file';
        } else {
            uploadPanel.classList.add('hidden');
            galleryPanel.classList.remove('hidden');
            tabUpload.className = 'px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg bg-white/5 text-text-dim hover:text-white transition-all';
            tabGallery.className = 'px-4 py-2 text-[10px] font-bold uppercase tracking-widest rounded-lg bg-system-blue text-bg-deep transition-all';
            galleryPath.name = 'company_stamp_path'; // enable gallery path
            stampFileInput.name = ''; // disable file input
        }
    }

    // Gallery item selection
    function selectGalleryImage(path, el) {
        document.querySelectorAll('.gallery-item').forEach(item => {
            item.classList.remove('border-system-blue', 'shadow-[0_0_8px_rgba(0,168,255,0.5)]');
            item.classList.add('border-transparent');
        });
        el.classList.add('border-system-blue', 'shadow-[0_0_8px_rgba(0,168,255,0.5)]');
        el.classList.remove('border-transparent');
        document.getElementById('gallery-stamp-path').value = path;
    }

    // Upload preview
    document.getElementById('stamp-file-input').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('stamp-new-preview');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                document.getElementById('stamp-preview-area').classList.add('opacity-30');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
