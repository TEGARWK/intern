@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto pb-20 animate-system-boot">
    <!-- Header Status Window -->
    <div class="glass-panel p-8 rounded-2xl relative overflow-hidden mb-8 border-l-4 border-system-blue animate-slide-in-right">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-system-blue/10 blur-[100px] rounded-full"></div>
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative z-10">
            <div class="flex items-center gap-6">
                <!-- Avatar HUD -->
                <div class="relative group">
                    <div class="w-20 h-20 rounded-full border-2 border-system-blue p-1 shadow-[0_0_20px_rgba(0,168,255,0.3)] group-hover:shadow-[0_0_30px_rgba(0,168,255,0.5)] transition-all">
                        <div class="w-full h-full rounded-full overflow-hidden bg-bg-deep flex items-center justify-center border border-white/5">
                            @if($intern->photo_path)
                                <img src="{{ asset('storage/' . $intern->photo_path) }}" alt="Profile" class="w-full h-full object-cover">
                            @else
                                <svg class="w-10 h-10 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"></path></svg>
                            @endif
                        </div>
                    </div>
                    <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-system-blue rounded-full flex items-center justify-center border-2 border-bg-deep shadow-lg">
                        <span class="text-[10px] font-bold text-bg-deep">E</span>
                    </div>
                </div>

                <div>
                    <h1 class="text-3xl font-heading font-bold text-white tracking-widest uppercase">{{ $intern->full_name ?? 'Unknown Player' }}</h1>
                    <p class="text-text-dim text-xs font-heading tracking-[0.2em] mt-1 italic">STATUS SISTEM: SINKRONISASI DATA...</p>
                </div>
            </div>
            
            @php
                // Simple calculation
                $profileProgress = 0;
                if(isset($intern)) {
                    $total = 17;
                    $filled = 0;
                    if($intern->intern_code) $filled++;
                    if($intern->major) $filled++;
                    if($intern->study_program) $filled++;
                    if($intern->photo_path) $filled++;
                    if($intern->full_name) $filled++;
                    if($intern->date_of_birth) $filled++;
                    if($intern->phone_number) $filled++;
                    if($intern->whatsapp_number) $filled++;
                    if($intern->province_id) $filled++;
                    if($intern->regency_id) $filled++;
                    if($intern->district_id) $filled++;
                    if($intern->village_id) $filled++;
                    if($intern->address) $filled++;
                    if($intern->rt) $filled++;
                    if($intern->rw) $filled++;
                    if($intern->instagram_username) $filled++;
                    if($intern->ktp_path) $filled++;
                    $profileProgress = round(($filled / $total) * 100);
                }
            @endphp

            {{-- PROFILE COMPLETION HUD (SIMPLIFIED) --}}
            <div class="flex flex-col items-end gap-2">
                {{-- Label --}}
                <div class="text-[10px] text-system-blue font-black tracking-[0.2em] uppercase flex items-center gap-2">
                    <span class="w-0.5 h-3 bg-system-blue shadow-[0_0_8px_#00A8FF]"></span>
                    PROFILE_SYNC
                </div>
                
                {{-- Progress Bar Container --}}
                <div class="relative w-80">
                    {{-- Background Track --}}
                    <div class="h-8 bg-black/50 border border-system-blue/30 relative overflow-hidden"
                         style="clip-path: polygon(8px 0, 100% 0, 100% calc(100% - 8px), calc(100% - 8px) 100%, 0 100%, 0 8px);">
                        
                        {{-- Grid Pattern --}}
                        <div class="absolute inset-0 opacity-10" style="background: repeating-linear-gradient(90deg, transparent, transparent 3px, rgba(0,168,255,0.3) 3px, rgba(0,168,255,0.3) 4px);"></div>
                        
                        {{-- Filled Bar --}}
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-500 via-system-blue to-blue-600 transition-all duration-1000 shadow-[inset_0_0_20px_rgba(0,168,255,0.5)]"
                             style="width: {{ $profileProgress }}%; clip-path: polygon(8px 0, 100% 0, 100% calc(100% - 8px), calc(100% - 8px) 100%, 0 100%, 0 8px);">
                            {{-- Shine Effect --}}
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent animate-shine"></div>
                        </div>
                        
                        {{-- Percentage Text --}}
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-[11px] font-mono font-black text-white drop-shadow-[0_0_4px_rgba(0,0,0,0.8)] tracking-wider z-10">
                                {{ $profileProgress }}%
                            </span>
                        </div>
                    </div>
                    
                    {{-- Corner Brackets --}}
                    <div class="absolute -top-1 -left-1 w-2 h-2 border-t border-l border-cyan-400"></div>
                    <div class="absolute -bottom-1 -right-1 w-2 h-2 border-b border-r border-cyan-400"></div>
                </div>
                
                {{-- Data Info --}}
                <div class="text-[8px] text-white/40 font-mono tracking-wider flex items-center gap-2">
                    <div class="w-1 h-1 rounded-full bg-cyan-400 animate-pulse shadow-[0_0_4px_#00A8FF]"></div>
                    <span class="text-cyan-400/80">{{ $profileProgress }}%</span>
                    <span class="text-white/20">|</span>
                    <span class="uppercase">17_DATA_NODES</span>
                </div>
            </div>

        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-500 p-4 rounded text-xs font-heading font-bold uppercase tracking-widest mb-8 flex items-center gap-3">
             <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-system-danger/10 border border-system-danger/30 text-system-danger p-4 rounded text-xs font-heading font-bold uppercase tracking-widest mb-8">
            <div class="flex items-center gap-3 mb-2 text-white">
                <div class="w-2 h-2 rounded-full bg-system-danger animate-pulse"></div>
                ERROR PROTOKOL: SINKRONISASI TERGANGGU
            </div>
            <ul class="list-disc list-inside opacity-70">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('intern.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- PHOTO & BASIC INFO SECTION -->
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden bg-gradient-to-br from-bg-glass to-white/[0.02] scroll-reveal">
            <h3 class="text-sm font-heading font-bold text-white uppercase tracking-widest mb-8 flex items-center gap-2">
                <span class="w-1 h-4 bg-system-blue"></span>
                Identitas Dasar [+1 XP Per Field]
            </h3>
            
            <div class="flex flex-col md:flex-row gap-8 items-start mb-8 border-b border-white/5 pb-8">
                <!-- Photo Upload Box -->
                <div class="w-full md:w-1/3">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest block mb-3">Foto Profil Player</label>
                    <div class="relative group aspect-square rounded-xl overflow-hidden border-2 border-dashed border-system-blue/30 hover:border-system-blue hover:shadow-[0_0_15px_rgba(0,168,255,0.3)] transition-all cursor-pointer bg-bg-deep/50">
                        <img id="photo_preview" src="{{ $intern->photo_path ? asset('storage/' . $intern->photo_path) : '' }}" class="w-full h-full object-cover {{ !$intern->photo_path ? 'hidden' : '' }}">
                        
                        <div id="photo_placeholder" class="absolute inset-0 flex flex-col items-center justify-center {{ $intern->photo_path ? 'opacity-0 group-hover:opacity-100' : '' }} bg-bg-deep/60 transition-all">
                             <svg class="w-8 h-8 text-system-blue mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                             <span class="text-[8px] font-bold text-white uppercase tracking-widest">Update Photo</span>
                        </div>
                        <input type="file" id="photo_input" name="photo_file" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer">
                    </div>
                    <p class="text-[8px] text-text-dim mt-2 italic text-center uppercase">AUTO-CONVERT TO WEBP & COMPRESSED</p>
                </div>

                <div class="flex-1 w-full space-y-6">
                    <!-- Full Name -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                            Nama Lengkap (Wajib)
                            @if($intern->full_name) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                        </label>
                        <input type="text" name="full_name" value="{{ old('full_name', $intern->full_name) }}" placeholder="Sesuai KTP" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                    </div>

                    <!-- NIM -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                            NIM / NIS
                            @if($intern->intern_code) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                        </label>
                        <input type="text" name="intern_code" value="{{ old('intern_code', $intern->intern_code) }}" placeholder="Nomor Induk Mahasiswa/Siswa" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- DOB -->
                        <div class="space-y-2">
                            <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                                Tanggal Lahir
                                @if($intern->date_of_birth) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                            </label>
                            <input type="text" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $intern->date_of_birth ? $intern->date_of_birth->format('Y-m-d') : '') }}" placeholder="Pilih Tanggal" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                        </div>

                        <!-- Major -->
                        <div class="space-y-2">
                            <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                                Jurusan
                                @if($intern->major) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                            </label>
                            <input type="text" name="major" value="{{ old('major', $intern->major) }}" placeholder="Contoh: Teknik Informatika" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                        </div>
                    </div>

                    <!-- Study Program (Prodi) -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                            Program Studi (Prodi)
                            @if($intern->study_program) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                        </label>
                        <input type="text" name="study_program" value="{{ old('study_program', $intern->study_program) }}" placeholder="Program Studi" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Phone -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                        No. Telepon Aktif (Wajib)
                        @if($intern->phone_number) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                    </label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $intern->phone_number) }}" placeholder="Contoh: 08123456789" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                </div>

                <!-- WA -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest flex justify-between">
                        No. WhatsApp (Wajib)
                        @if($intern->whatsapp_number) <span class="text-system-blue">★ XP TERKUMPUL</span> @endif
                    </label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $intern->whatsapp_number) }}" placeholder="Contoh: 08123456789" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                </div>
            </div>
        </div>

        <!-- ADDRESS SECTION -->
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden scroll-reveal">
            <h3 class="text-sm font-heading font-bold text-white uppercase tracking-widest mb-8 flex items-center gap-2">
                <span class="w-1 h-4 bg-system-purple"></span>
                Wilayah Protokol (Indonesia)
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Province -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Provinsi</label>
                    <select id="province_id" name="province_id" class="region-select w-full">
                        <option value="">Pilih Provinsi</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}" {{ $intern->province_id == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Regency -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Kota / Kabupaten</label>
                    <select id="regency_id" name="regency_id" class="region-select w-full">
                        <option value="">Pilih Kota/Kab</option>
                        @foreach($regencies as $regency)
                            <option value="{{ $regency->id }}" {{ $intern->regency_id == $regency->id ? 'selected' : '' }}>{{ $regency->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- District -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Kecamatan</label>
                    <select id="district_id" name="district_id" class="region-select w-full">
                        <option value="">Pilih Kecamatan</option>
                        @foreach($districts as $district)
                            <option value="{{ $district->id }}" {{ $intern->district_id == $district->id ? 'selected' : '' }}>{{ $district->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Village -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Kelurahan / Desa</label>
                    <select id="village_id" name="village_id" class="region-select w-full">
                        <option value="">Pilih Kelurahan</option>
                        @foreach($villages as $village)
                            <option value="{{ $village->id }}" {{ $intern->village_id == $village->id ? 'selected' : '' }}>{{ $village->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">Alamat Lengkap (Jl / No Rumah)</label>
                    <textarea name="address" rows="2" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all resize-none placeholder:text-white/20">{{ old('address', $intern->address) }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">RT</label>
                        <input type="text" name="rt" value="{{ old('rt', $intern->rt) }}" maxlength="3" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white text-center focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">RW</label>
                        <input type="text" name="rw" value="{{ old('rw', $intern->rw) }}" maxlength="3" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 text-white text-center focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all">
                    </div>
                </div>
            </div>
        </div>

        <!-- SOCIAL & VERIFICATION -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Instagram -->
            <div class="glass-panel p-8 rounded-2xl relative overflow-hidden scroll-reveal">
                <h3 class="text-[10px] font-heading font-bold text-white uppercase tracking-[0.2em] mb-6">Sinkronisasi Instagram</h3>
                <div class="space-y-4">
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-white/20 text-sm">@</span>
                        <input type="text" name="instagram_username" value="{{ old('instagram_username', $intern->instagram_username) }}" placeholder="username" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 pl-8 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                    </div>
                    <button type="button" class="w-full py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-[10px] font-bold uppercase tracking-widest text-white rounded-lg opacity-50 cursor-not-allowed">
                        VERIFIKASI AKUN [+1 XP]
                    </button>
                    <p class="text-[8px] text-center text-text-dim italic">Catatan: Verifikasi saat ini dilakukan manual oleh Admin.</p>
                </div>
            </div>

            <!-- Documents -->
            <div class="glass-panel p-8 rounded-2xl relative overflow-hidden scroll-reveal">
                <h3 class="text-[10px] font-heading font-bold text-white uppercase tracking-[0.2em] mb-6">Dokumen Verifikasi</h3>
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-system-blue/30 rounded-xl p-4 text-center group hover:border-system-blue hover:shadow-[0_0_15px_rgba(0,168,255,0.3)] transition-all cursor-pointer relative overflow-hidden bg-bg-deep/50">
                         <input type="file" id="ktp_input" name="ktp_file" accept="image/*,application/pdf" class="absolute inset-0 opacity-0 cursor-pointer z-10">
                         
                         <!-- Preview Container -->
                         @php
                            $ktpExists = $intern->ktp_path;
                            $isPdf = $ktpExists && str_ends_with(strtolower($intern->ktp_path), '.pdf');
                         @endphp
                         <div id="ktp_preview_container" class="{{ $ktpExists ? '' : 'hidden' }} mb-2 relative">
                            <img id="ktp_preview_img" 
                                 src="{{ $ktpExists && !$isPdf ? asset('storage/' . $intern->ktp_path) : '' }}" 
                                 class="max-h-32 mx-auto rounded-lg border border-system-blue/30 shadow-lg {{ $ktpExists && !$isPdf ? '' : 'hidden' }}">
                            
                            <div id="ktp_pdf_preview" class="{{ $isPdf ? 'flex' : 'hidden' }} flex-col items-center py-4">
                                <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414A2 2 0 0016.414 5L14 2.586A2 2 0 0012.586 2H9z"></path><path d="M3 8a2 2 0 012-2v10h8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"></path></svg>
                                <span id="ktp_filename" class="text-[10px] text-white mt-2 font-bold truncate max-w-full">
                                    {{ $isPdf ? basename($intern->ktp_path) : '' }}
                                </span>
                                <a id="ktp_existing_link" href="{{ asset('storage/' . $intern->ktp_path) }}" target="_blank" class="{{ $ktpExists ? '' : 'hidden' }} mt-2 text-[8px] text-system-blue underline uppercase tracking-widest hover:text-white transition-colors">Buka Dokumen</a>
                            </div>
                         </div>

                         <div id="ktp_upload_placeholder" class="{{ $ktpExists ? 'hidden' : '' }}">
                            <svg class="w-8 h-8 text-text-dim mx-auto mb-2 group-hover:text-system-blue transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            <p class="text-[10px] text-text-dim group-hover:text-white uppercase font-bold tracking-widest">Update Kartu Identitas (Optional)</p>
                            <p class="text-[8px] text-white/20 mt-1">KTP / KTM / KARTU PELAJAR</p>
                         </div>
                    </div>
                    @if($intern->ktp_path)
                        <div class="text-[10px] text-system-blue font-bold flex items-center justify-center gap-2">
                             <span class="w-1.5 h-1.5 rounded-full bg-system-blue shadow-[0_0_5px_#00A8FF]"></span>
                             DOKUMEN TERLAMPIR
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full py-5 bg-system-blue text-bg-deep font-heading font-bold uppercase tracking-[0.3em] rounded-xl hover:bg-white transition-all shadow-[0_0_30px_rgba(0,168,255,0.3)] hover:shadow-[0_0_40px_rgba(255,255,255,0.3)] active:scale-[0.98] group mt-8">
            <span class="group-active:scale-95 transition-transform inline-block">SINKRONISASI DATA PLAYER</span>
        </button>
    </form>

    <!-- ACCOUNT SECURITY SECTION -->
    <form action="{{ route('intern.profile.password') }}" method="POST" class="mt-8 space-y-8">
        @csrf
        <div class="glass-panel p-8 rounded-2xl relative overflow-hidden scroll-reveal">
            <h3 class="text-sm font-heading font-bold text-white uppercase tracking-widest mb-8 flex items-center gap-2">
                <span class="w-1 h-4 bg-red-500"></span>
                Keamanan Akun
            </h3>

            <div class="space-y-6">
                <!-- Current Password -->
                <div class="space-y-2">
                    <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">
                        Password Saat Ini
                    </label>
                    <div class="relative" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" name="current_password" required placeholder="Masukkan password saat ini" class="w-full bg-bg-deep border border-red-500/20 rounded-lg p-3 pr-10 text-white focus:border-red-500 focus:shadow-[0_0_10px_rgba(239,68,68,0.2)] outline-none transition-all placeholder:text-white/20">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-text-dim pr-3 hover:text-white transition-colors">
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- New Password -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">
                            Password Baru
                        </label>
                        <div class="relative" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 pr-10 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-text-dim hover:text-white transition-colors">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm New Password -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-heading font-bold uppercase text-text-dim tracking-widest">
                            Konfirmasi Password Baru
                        </label>
                        <div class="relative" x-data="{ show: false }">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru" class="w-full bg-bg-deep border border-system-blue/20 rounded-lg p-3 pr-10 text-white focus:border-system-blue focus:shadow-[0_0_10px_rgba(0,168,255,0.2)] outline-none transition-all placeholder:text-white/20">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-3 flex items-center text-text-dim hover:text-white transition-colors">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 bg-red-500/10 border border-red-500/50 text-red-500 font-heading font-bold uppercase tracking-[0.2em] rounded-xl hover:bg-red-500 hover:text-white transition-all shadow-[0_0_20px_rgba(239,68,68,0.2)] hover:shadow-[0_0_30px_rgba(239,68,68,0.4)] active:scale-[0.98]">
                    UBAH PASSWORD
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Custom Tom Select Styling to match theme */
.ts-control {
    background: #0D0E12 !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    color: white !important;
    border-radius: 0.5rem !important;
    padding: 0.75rem !important;
}
.ts-dropdown {
    background: #16181D !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    color: white !important;
}
.ts-dropdown .active {
    background: #00A8FF !important;
    color: black !important;
}
.ts-control input {
    color: white !important;
}
.ts-wrapper.focus .ts-control {
    border-color: #00A8FF !important;
    box-shadow: none !important;
}

/* Shine Animation for Progress Bar */
@keyframes shine {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(200%); }
}
.animate-shine {
    animation: shine 2s ease-in-out infinite;
}

/* Flatpickr Custom Sci-Fi Theme */
.flatpickr-calendar {
    background: #0D0E12 !important;
    border: 1px solid rgba(0, 168, 255, 0.3) !important;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.5), 0 0 10px rgba(0, 168, 255, 0.1) !important;
    font-family: 'Rajdhani', sans-serif !important;
}
.flatpickr-calendar.arrowTop:before, .flatpickr-calendar.arrowTop:after {
    border-bottom-color: #0D0E12 !important;
}
.flatpickr-day {
    color: #fff !important;
}
.flatpickr-day:hover {
    background: rgba(0, 168, 255, 0.2) !important;
    border-color: #00A8FF !important;
}
.flatpickr-day.selected {
    background: #00A8FF !important;
    border-color: #00A8FF !important;
    color: #000 !important;
    font-weight: bold;
    box-shadow: 0 0 10px #00A8FF;
}
.flatpickr-current-month, .flatpickr-current-month input, .flatpickr-month, .flatpickr-weekday {
    color: #00A8FF !important;
    fill: #00A8FF !important;
}
.flatpickr-months .flatpickr-prev-month, .flatpickr-months .flatpickr-next-month {
    color: #00A8FF !important;
    fill: #00A8FF !important;
}
.flatpickr-day.today {
    border-color: #00A8FF !important;
}
.flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover {
    color: rgba(255, 255, 255, 0.1) !important;
}
</style>

<!-- Dynamic Region Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selects = {};
    
    // Capture existing selected values BEFORE TomSelect takes over
    const preselected = {
        province_id:  document.getElementById('province_id')?.value || '',
        regency_id:   document.getElementById('regency_id')?.value || '',
        district_id:  document.getElementById('district_id')?.value || '',
        village_id:   document.getElementById('village_id')?.value || '',
    };

    // --- FILE PREVIEW LOGIC ---
    function setupPreview(inputId, previewImgId, placeholderId, containerId = null, pdfPreviewId = null, filenameId = null) {
        const input = document.getElementById(inputId);
        const previewImg = document.getElementById(previewImgId);
        const placeholder = document.getElementById(placeholderId);
        const container = containerId ? document.getElementById(containerId) : null;
        const pdfPreview = pdfPreviewId ? document.getElementById(pdfPreviewId) : null;
        const filename = filenameId ? document.getElementById(filenameId) : null;

        if (input) {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    
                    if (file.type.startsWith('image/')) {
                        reader.onload = function(e) {
                            if (previewImg) {
                                previewImg.src = e.target.result;
                                previewImg.classList.remove('hidden');
                            }
                            if (placeholder) placeholder.classList.add('opacity-0', 'group-hover:opacity-100');
                            if (container) container.classList.remove('hidden');
                            if (pdfPreview) pdfPreview.classList.add('hidden');
                            if (placeholderId === 'ktp_upload_placeholder') placeholder.classList.add('hidden');
                            if (document.getElementById('ktp_existing_link')) document.getElementById('ktp_existing_link').classList.add('hidden');
                        }
                        reader.readAsDataURL(file);
                    } else if (file.type === 'application/pdf' && pdfPreview) {
                        if (previewImg) previewImg.classList.add('hidden');
                        if (pdfPreview) {
                            pdfPreview.classList.remove('hidden');
                            pdfPreview.classList.add('flex');
                        }
                        if (filename) filename.textContent = file.name;
                        if (container) container.classList.remove('hidden');
                        if (placeholderId === 'ktp_upload_placeholder') placeholder.classList.add('hidden');
                        if (document.getElementById('ktp_existing_link')) document.getElementById('ktp_existing_link').classList.add('hidden');
                    }
                }
            });
        }
    }

    setupPreview('photo_input', 'photo_preview', 'photo_placeholder');
    setupPreview('ktp_input', 'ktp_preview_img', 'ktp_upload_placeholder', 'ktp_preview_container', 'ktp_pdf_preview', 'ktp_filename');

    // Initialize Flatpickr for Date of Birth
    flatpickr("#date_of_birth", {
        dateFormat: "Y-m-d",
        altInput: true,
        altFormat: "F j, Y",
        allowInput: true,
        disableMobile: "true",
        animate: true
    });

    // Initialize Tom Select
    ['province_id', 'regency_id', 'district_id', 'village_id'].forEach(id => {
        selects[id] = new TomSelect('#' + id, {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: 'Pilih...',
        });
    });

    // Restore previously saved selections
    if (preselected.province_id) selects['province_id'].setValue(preselected.province_id, true);
    if (preselected.regency_id)   selects['regency_id'].setValue(preselected.regency_id, true);
    if (preselected.district_id)  selects['district_id'].setValue(preselected.district_id, true);
    if (preselected.village_id)   selects['village_id'].setValue(preselected.village_id, true);

    async function fetchUpdate(type, id, targetId, restoreValue = null) {
        const targetSelect = selects[targetId];
        targetSelect.clearOptions();
        targetSelect.addOption({value: '', text: 'Memuat data...'});
        targetSelect.setValue('');
        
        try {
            const response = await fetch(`/intern/regions/${type}/${id}`);
            if (!response.ok) throw new Error('Protocol Error');
            const data = await response.json();
            
            targetSelect.clearOptions();
            const labels = {
                'regency_id': 'Kota / Kabupaten',
                'district_id': 'Kecamatan',
                'village_id': 'Kelurahan'
            };
            
            targetSelect.addOption({value: '', text: `Pilih ${labels[targetId]}`});
            data.forEach(item => {
                targetSelect.addOption({value: item.id, text: item.name});
            });
            targetSelect.refreshOptions(false);

            // Restore the saved value if provided
            if (restoreValue) {
                targetSelect.setValue(restoreValue, true);
            }
        } catch (error) {
            console.error('Regional Protocol Error:', error);
            targetSelect.clearOptions();
            targetSelect.addOption({value: '', text: 'Gagal Sinkron Server'});
        }
    }

    // On page load, cascade-load the dependent dropdowns if we have pre-selected values
    if (preselected.province_id) {
        fetchUpdate('regencies', preselected.province_id, 'regency_id', preselected.regency_id)
            .then(() => {
                if (preselected.regency_id) {
                    fetchUpdate('districts', preselected.regency_id, 'district_id', preselected.district_id)
                        .then(() => {
                            if (preselected.district_id) {
                                fetchUpdate('villages', preselected.district_id, 'village_id', preselected.village_id);
                            }
                        });
                }
            });
    }

    selects['province_id'].on('change', (value) => {
        if (value) {
            fetchUpdate('regencies', value, 'regency_id');
            selects['district_id'].clearOptions();
            selects['village_id'].clearOptions();
        }
    });

    selects['regency_id'].on('change', (value) => {
        if (value) {
            fetchUpdate('districts', value, 'district_id');
            selects['village_id'].clearOptions();
        }
    });

    selects['district_id'].on('change', (value) => {
        if (value) {
            fetchUpdate('villages', value, 'village_id');
        }
    });

    // Intersection Observer for Scroll Reveal
    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
});
</script>
@endsection
