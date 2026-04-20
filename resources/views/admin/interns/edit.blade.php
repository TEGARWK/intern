@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.interns.show', $intern->id) }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">RECONFIGURE_OPERATIVE</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Updating profile data for {{ $intern->intern_code }}</p>
        </div>
    </div>

    <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
        <form action="{{ route('admin.interns.update', $intern->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- Photo Upload -->
            <div class="flex flex-col items-center mb-8">
                <label for="photo-input" class="w-32 h-32 rounded-xl border-2 border-dashed border-white/20 p-2 relative group cursor-pointer block">
                    <div class="w-full h-full rounded-lg overflow-hidden bg-bg-deep">
                        @if($intern->photo_path)
                            <img src="{{ asset('storage/'.$intern->photo_path) }}" id="photo-preview" class="w-full h-full object-cover">
                        @else
                            <div id="photo-placeholder" class="w-full h-full flex items-center justify-center text-white/10">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <img id="photo-preview" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity rounded-xl pointer-events-none">
                        <span class="text-xs text-white font-bold uppercase tracking-widest">Upload New</span>
                    </div>
                </label>
                <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden" onchange="previewImage(this)">
                <p class="text-xs text-text-dim mt-3">Recommended: 1:1 Aspect Ratio, Max 2MB</p>
            </div>

            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Full_Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $intern->full_name) }}" required
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    @error('full_name') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                </div>


            </div>

            <!-- Academic Info -->
            <div class="border-t border-white/10 pt-6">
                <h3 class="text-xs font-bold text-system-blue uppercase tracking-widest mb-4">Academic_Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2 md:col-span-3">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">School_/_University_Origin</label>
                        <select name="university_id" id="university_select" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                            <option value="">-- Select Institution --</option>
                            @foreach($universities as $univ)
                                <option value="{{ $univ->id }}"
                                    {{ old('university_id', $intern->university_id) == $univ->id ? 'selected' : '' }}>
                                    {{ $univ->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('university_id') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Jurusan_(Major)</label>
                        <input type="text" name="major" value="{{ old('major', $intern->major) }}"
                            placeholder="Contoh: Teknik Informatika"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>

                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Program_Studi</label>
                        <input type="text" name="study_program" value="{{ old('study_program', $intern->study_program) }}"
                            placeholder="Contoh: S1 Teknik Informatika"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Batch & Status -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Assigned_Batch</label>
                    <select name="batch_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ $intern->batch_id == $batch->id ? 'selected' : '' }}>{{ $batch->name }} ({{ $batch->year }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Operative_Status</label>
                    <select name="status" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        <option value="active" {{ $intern->status == 'active' ? 'selected' : '' }}>ACTIVE</option>
                        <option value="inactive" {{ $intern->status == 'inactive' ? 'selected' : '' }}>INACTIVE</option>
                        <option value="graduated" {{ $intern->status == 'graduated' ? 'selected' : '' }}>GRADUATED</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Special_Rank</label>
                    <select name="special_rank" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                        <option value="" {{ !$intern->special_rank ? 'selected' : '' }}>-- Auto (XP Based) --</option>
                        <option value="S" {{ $intern->special_rank == 'S' ? 'selected' : '' }}>S - LEGENDARY</option>
                        <option value="A" {{ $intern->special_rank == 'A' ? 'selected' : '' }}>A - ELITE</option>
                        <option value="B" {{ $intern->special_rank == 'B' ? 'selected' : '' }}>B - VETERAN</option>
                        <option value="C" {{ $intern->special_rank == 'C' ? 'selected' : '' }}>C - REGULAR</option>
                        <option value="D" {{ $intern->special_rank == 'D' ? 'selected' : '' }}>D - ROOKIE</option>
                        <option value="E" {{ $intern->special_rank == 'E' ? 'selected' : '' }}>E - NEWBIE</option>
                    </select>
                    <p class="text-[10px] text-text-dim uppercase mt-1 italic">Leave empty for automatic XP-based ranking</p>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="border-t border-white/10 pt-6">
                <h3 class="text-xs font-bold text-system-blue uppercase tracking-widest mb-4">Contact_Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Phone_Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $intern->phone_number) }}" placeholder="08xxxxxxxxxx"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">WhatsApp_Number</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $intern->whatsapp_number) }}" placeholder="628xxxxxxxxxx"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Instagram_Username</label>
                    <div class="flex">
                        <span class="bg-white/5 border border-white/10 border-r-0 rounded-l-lg px-3 py-3 text-sm text-white/50">@</span>
                        <input type="text" name="instagram_username" value="{{ old('instagram_username', $intern->instagram_username) }}" placeholder="username"
                            class="flex-1 bg-bg-deep border border-white/10 rounded-r-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Date_Of_Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $intern->date_of_birth?->format('Y-m-d')) }}"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                </div>
            </div>

            <!-- Address -->
            <div class="border-t border-white/10 pt-6">
                <h3 class="text-xs font-bold text-system-blue uppercase tracking-widest mb-4">Address_Information</h3>
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Full_Address</label>
                    <textarea name="address" rows="3" placeholder="Street address, building, etc..."
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all resize-none">{{ old('address', $intern->address) }}</textarea>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">RT</label>
                        <input type="text" name="rt" value="{{ old('rt', $intern->rt) }}" placeholder="001"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">RW</label>
                        <input type="text" name="rw" value="{{ old('rw', $intern->rw) }}" placeholder="001"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                </div>
            </div>

            <!-- System Fields (Editable) -->
            <div class="border-t border-white/10 pt-6">
                <h3 class="text-xs font-bold text-system-blue uppercase tracking-widest mb-4">System_Fields</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Operative_Code</label>
                        <input type="text" name="intern_code" value="{{ old('intern_code', $intern->intern_code) }}" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white font-mono focus:border-system-gold outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">QR_Code</label>
                        <input type="text" name="qr_code" value="{{ old('qr_code', $intern->qr_code) }}" required
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white font-mono focus:border-system-gold outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Joined_At</label>
                        <input type="date" name="joined_at" value="{{ old('joined_at', $intern->joined_at?->format('Y-m-d')) }}"
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-system-gold text-sm font-heading font-bold text-bg-deep uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#FFD700] transition-all">
                    SAVE_PROFILE_CHANGES
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('photo-preview');
            const placeholder = document.getElementById('photo-placeholder');
            if (preview) {
                preview.src = e.target.result;
            } else if (placeholder) {
                const img = document.createElement('img');
                img.id = 'photo-preview';
                img.className = 'w-full h-full object-cover';
                img.src = e.target.result;
                placeholder.parentElement.appendChild(img);
                placeholder.remove();
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}


</script>
@endpush
@endsection
