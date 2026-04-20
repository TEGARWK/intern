@extends('layouts.app')

@section('content')
<div class="pb-24">

    {{-- ======================================================================== --}}
    {{-- HERO SECTION --}}
    {{-- ======================================================================== --}}
    <section class="relative text-center pt-20 pb-32 md:pt-28 md:pb-40 px-6 overflow-hidden hex-shield-bg">
        {{-- Subtle gradient background --}}
        <div class="absolute inset-0 bg-gradient-to-b from-primary/[0.03] via-transparent to-transparent"></div>
        
        <div class="relative z-10 max-w-3xl mx-auto">
            <p class="text-primary/80 font-heading font-bold uppercase tracking-[0.4em] text-[11px] md:text-xs mb-6" data-scramble data-scramble-delay="0">Level Up Your Life</p>
            
            <h1 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-heading font-black text-white uppercase tracking-tight leading-[0.9]" data-scramble data-scramble-delay="300">
                Hunter<br class="md:hidden"/> <span class="text-primary">Growth</span><br class="md:hidden"/> Protocol
            </h1>
            
            <p class="text-base md:text-lg text-white/60 max-w-lg mx-auto mt-8 leading-relaxed" data-scramble data-scramble-delay="600">
                Hadir. Bekerja. Naik Level. <span class="text-white/90 font-medium">Sesederhana itu.</span>
            </p>
        </div>
    </section>

    {{-- ======================================================================== --}}
    {{-- SECTION 1: HOW TO EARN XP --}}
    {{-- ======================================================================== --}}
    <section class="relative bg-white/[0.02] border-y border-white/5">
        <div class="max-w-5xl mx-auto px-6 py-20 md:py-28">
            <div class="text-center mb-16 scroll-reveal">
                <span class="inline-block px-4 py-1.5 bg-green-500/10 border border-green-500/20 rounded-full text-green-400 text-[10px] font-bold uppercase tracking-widest">Cara Dapat XP</span>
                <h2 class="text-2xl md:text-3xl font-heading font-black text-white uppercase mt-5 tracking-tight">Kumpulkan Point, Naik Rank</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                
                {{-- Card 1: Check-In --}}
                <div class="group bg-[#0d1117] border border-white/10 rounded-2xl p-8 flex flex-col items-center text-center transition-all hover:border-system-gold/30 scroll-reveal reveal-delay-1">
                    <div class="w-16 h-16 rounded-xl bg-system-gold/10 flex items-center justify-center text-system-gold mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"></path></svg>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-white uppercase tracking-wide">Check-In</h3>
                    <p class="text-sm text-white/50 mt-2 mb-6 leading-relaxed">Hadir tepat waktu sebelum 08:15</p>
                    <div class="mt-auto pt-5 border-t border-white/5 w-full">
                        <span class="text-4xl font-black text-system-gold">+1</span>
                        <span class="text-xs text-white/40 uppercase font-bold ml-1">XP</span>
                    </div>
                </div>

                {{-- Card 2: Check-Out --}}
                <div class="group bg-[#0d1117] border border-white/10 rounded-2xl p-8 flex flex-col items-center text-center transition-all hover:border-system-blue/30 scroll-reveal reveal-delay-2">
                    <div class="w-16 h-16 rounded-xl bg-system-blue/10 flex items-center justify-center text-system-blue mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-white uppercase tracking-wide">Check-Out</h3>
                    <p class="text-sm text-white/50 mt-2 mb-6 leading-relaxed">Selesaikan shift minimal 8 jam</p>
                    <div class="mt-auto pt-5 border-t border-white/5 w-full">
                        <span class="text-4xl font-black text-system-blue">+1</span>
                        <span class="text-xs text-white/40 uppercase font-bold ml-1">XP</span>
                    </div>
                </div>

                {{-- Card 3: Overtime (Bonus) --}}
                <div class="group bg-[#0d1117] border border-green-500/20 rounded-2xl p-8 flex flex-col items-center text-center transition-all hover:border-green-400/40 relative scroll-reveal reveal-delay-3 overflow-hidden">
                    <span class="absolute top-4 right-4 px-2 py-0.5 bg-green-500 text-[9px] font-black text-black uppercase rounded animate-bounce">Bonus</span>
                    
                    {{-- Animated Glow Background --}}
                    <div class="absolute inset-0 bg-green-500/5 group-hover:bg-green-500/10 transition-colors"></div>
                    
                    <div class="relative z-10 w-16 h-16 rounded-xl bg-green-500/10 flex items-center justify-center text-green-400 mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"></path></svg>
                    </div>
                    <h3 class="relative z-10 text-lg font-heading font-bold text-white uppercase tracking-wide">Lembur</h3>
                    <p class="relative z-10 text-sm text-white/50 mt-2 mb-6 leading-relaxed">Kerja lebih dari 8 jam</p>
                    <div class="relative z-10 mt-auto pt-5 border-t border-white/5 w-full">
                        <span class="inline-block text-xl font-black text-green-400 uppercase animate-xp-glow">Jam × 2</span>
                        <span class="text-xs text-white/40 uppercase font-bold ml-1">XP</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================================== --}}
    {{-- SECTION 2: PENALTIES --}}
    {{-- ======================================================================== --}}
    <section class="relative bg-[#0a0a0a]">
        <div class="max-w-5xl mx-auto px-6 py-20 md:py-28">
            <div class="text-center mb-16 scroll-reveal">
                <span class="inline-block px-4 py-1.5 bg-red-500/10 border border-red-500/20 rounded-full text-red-400 text-[10px] font-bold uppercase tracking-widest">Peringatan</span>
                <h2 class="text-2xl md:text-3xl font-heading font-black text-white uppercase mt-5 tracking-tight">Zona <span class="text-red-500">Penalti</span></h2>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                {{-- Telat --}}
                <div class="bg-[#110d0d] border border-dashed border-red-500/30 rounded-xl p-5 md:p-6 text-center scroll-reveal reveal-delay-1">
                    <div class="w-10 h-10 mx-auto rounded-lg bg-red-500/10 flex items-center justify-center text-red-400 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="block text-2xl md:text-3xl font-black text-red-500">-1</span>
                    <span class="text-[10px] text-white/40 uppercase font-bold">XP</span>
                    <h4 class="text-xs font-bold text-white/80 uppercase mt-3">Telat Masuk</h4>
                </div>
                {{-- Pulang Cepat --}}
                <div class="bg-[#110d0d] border border-dashed border-red-500/30 rounded-xl p-5 md:p-6 text-center scroll-reveal reveal-delay-2">
                    <div class="w-10 h-10 mx-auto rounded-lg bg-red-500/10 flex items-center justify-center text-red-400 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"></path></svg>
                    </div>
                    <span class="block text-2xl md:text-3xl font-black text-red-500">-1</span>
                    <span class="text-[10px] text-white/40 uppercase font-bold">XP</span>
                    <h4 class="text-xs font-bold text-white/80 uppercase mt-3">Pulang Cepat</h4>
                </div>
                {{-- Bolos --}}
                <div class="bg-red-500/10 border-2 border-red-500/50 rounded-xl p-5 md:p-6 text-center scroll-reveal reveal-delay-3">
                    <div class="w-10 h-10 mx-auto rounded-lg bg-red-500/20 flex items-center justify-center text-red-500 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                    </div>
                    <span class="block text-2xl md:text-3xl font-black text-red-500">-2</span>
                    <span class="text-[10px] text-white/40 uppercase font-bold">XP</span>
                    <h4 class="text-xs font-bold text-white uppercase mt-3">Mangkir</h4>
                </div>
                {{-- Izin --}}
                <div class="bg-[#0d1117] border border-white/10 rounded-xl p-5 md:p-6 text-center scroll-reveal reveal-delay-4">
                    <div class="w-10 h-10 mx-auto rounded-lg bg-white/5 flex items-center justify-center text-white/50 mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="block text-2xl md:text-3xl font-black text-white/40">±0</span>
                    <span class="text-[10px] text-white/40 uppercase font-bold">XP</span>
                    <h4 class="text-xs font-bold text-white/80 uppercase mt-3">Izin Resmi</h4>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================================================== --}}
    {{-- SECTION 3: RANKING LADDER (VERTICAL TIMELINE) --}}
    {{-- ======================================================================== --}}
    <section class="relative bg-white/[0.02] border-y border-white/5 overflow-hidden">
        {{-- Background Grid & Glow --}}
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:40px_40px] opacity-20"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-lg h-full bg-system-blue/5 blur-[100px] pointer-events-none"></div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 py-20 md:py-32">
            <div class="text-center mb-24 scroll-reveal">
                <span class="inline-block px-4 py-1.5 bg-primary/10 border border-primary/20 rounded-full text-primary text-[10px] font-bold uppercase tracking-widest mb-4">Evolution Path</span>
                <h2 class="text-3xl md:text-5xl font-heading font-black text-white uppercase tracking-tighter">
                    Hunter <span class="text-transparent bg-clip-text bg-gradient-to-r from-system-blue to-purple-500">Ranking</span> System
                </h2>
            </div>

            {{-- TIMELINE CONTAINER (V4: ZIGZAG TOWER + SEPARATORS + PROGRESSIVE ANIMATION) --}}
            <div class="relative">
                {{-- Central Line --}}
                <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-1 md:-ml-0.5 bg-gradient-to-b from-transparent via-system-blue/20 to-transparent shadow-[0_0_15px_rgba(0,168,255,0.2)]"></div>

                <div class="space-y-12 md:space-y-20 py-10">
                    
                    {{-- 1. E-RANK (Right Side) - NO ANIMATION / STATIC --}}
                    <div class="flex flex-col md:flex-row items-center w-full group scroll-reveal reveal-delay-1">
                        <div class="hidden md:block w-1/2"></div>
                        <div class="w-full md:w-1/2 pl-12 md:pl-16 relative">
                            {{-- Connector --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-0 md:left-0 w-12 md:w-16 h-[2px] bg-zinc-800"></div>
                            
                            {{-- THE NODE (Rank Letter - Static) --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-12 md:left-16 -translate-x-1/2 w-16 h-16 rounded-full bg-black border-2 border-zinc-700 flex items-center justify-center z-20 group-hover:border-zinc-500 transition-colors duration-500">
                                <span class="font-heading font-black text-2xl text-zinc-600 group-hover:text-zinc-400 transition-colors">E</span>
                            </div>

                            {{-- Card --}}
                            <div class="ml-8 bg-black/80 border-l-4 border-zinc-700 p-6 rounded-r-xl border-y border-r border-white/5 relative overflow-hidden group-hover:border-zinc-500 transition-colors">
                                <div class="absolute top-0 right-0 p-2 opacity-5 font-heading font-black text-6xl text-zinc-500 pointer-events-none">E</div>
                                <h4 class="text-xl font-heading font-bold text-zinc-400 uppercase tracking-wider">Novice Hunter</h4>
                                <p class="text-xs text-zinc-500 mt-2 leading-relaxed">Titik awal. Kumpulkan Experience point untuk membuka potensi.</p>
                                <span class="block mt-4 text-[10px] font-mono text-zinc-700 uppercase tracking-widest bg-zinc-900/50 px-2 py-1 rounded w-fit">Req: 0 - 99 XP</span>
                            </div>
                        </div>
                    </div>

                    {{-- SEPARATOR 1 --}}
                    <div class="relative flex items-center justify-center py-2 opacity-30">
                        <div class="w-24 h-px bg-gradient-to-r from-transparent via-zinc-500 to-transparent"></div>
                    </div>

                    {{-- 2. D-RANK (Left Side) - SUBTLE PULSE --}}
                    <div class="flex flex-col md:flex-row items-center w-full group scroll-reveal reveal-delay-2">
                        <div class="w-full md:w-1/2 pr-12 md:pr-16 pl-12 md:pl-0 relative text-left md:text-right">
                            <div class="absolute top-1/2 -translate-y-1/2 left-0 md:left-auto md:right-0 w-12 md:w-16 h-[2px] bg-gradient-to-r from-green-800 to-green-700 md:bg-gradient-to-l"></div>
                            
                            {{-- THE NODE (Rank Letter - Subtle) --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-12 md:left-auto md:right-16 -translate-x-1/2 md:translate-x-1/2 w-16 h-16 rounded-full bg-black border-2 border-green-800 flex items-center justify-center z-20 shadow-[0_0_10px_rgba(22,163,74,0.1)] group-hover:border-green-600 group-hover:scale-105 transition-all duration-500">
                                <span class="font-heading font-black text-2xl text-green-700 group-hover:text-green-500 transition-colors animate-pulse">D</span>
                            </div>

                            <div class="ml-8 md:ml-0 md:mr-8 bg-black/80 border-l-4 md:border-l-0 md:border-r-4 border-green-800 p-6 rounded-r-xl md:rounded-r-none md:rounded-l-xl border-y border-r md:border-r-0 md:border-l border-white/5 relative overflow-hidden group-hover:border-green-600 transition-colors">
                                <div class="absolute top-0 right-0 md:right-auto md:left-0 p-2 opacity-10 font-heading font-black text-6xl text-green-700 pointer-events-none">D</div>
                                <h4 class="text-xl font-heading font-bold text-green-100/80 uppercase tracking-wider">Apprentice</h4>
                                <p class="text-xs text-green-400/60 mt-2 leading-relaxed">Mulai konsisten. Kemampuan dasar telah terbentuk.</p>
                                <span class="block mt-4 text-[10px] font-mono text-green-900/80 uppercase tracking-widest bg-green-900/10 px-2 py-1 rounded w-fit md:ml-auto">Req: 100 - 299 XP</span>
                            </div>
                        </div>
                        <div class="hidden md:block w-1/2"></div>
                    </div>

                    {{-- SEPARATOR 2 --}}
                    <div class="relative flex items-center justify-center py-2 opacity-50">
                        <div class="w-32 h-px bg-gradient-to-r from-transparent via-green-500/50 to-transparent"></div>
                    </div>

                    {{-- 3. C-RANK (Right Side) - STANDARD --}}
                    <div class="flex flex-col md:flex-row items-center w-full group scroll-reveal reveal-delay-3">
                         <div class="hidden md:block w-1/2"></div>
                         <div class="w-full md:w-1/2 pl-12 md:pl-16 relative">
                            <div class="absolute top-1/2 -translate-y-1/2 left-0 md:left-0 w-12 md:w-16 h-[2px] bg-gradient-to-r from-system-blue/50 to-system-blue"></div>
                            
                            {{-- THE NODE (Standard) --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-12 md:left-16 -translate-x-1/2 w-16 h-16 rounded-full bg-black border-2 border-system-blue flex items-center justify-center z-20 shadow-[0_0_20px_rgba(0,168,255,0.4)] group-hover:scale-110 transition-transform duration-500">
                                <span class="font-heading font-black text-2xl text-system-blue group-hover:text-white transition-colors animate-pulse">C</span>
                                <div class="absolute inset-0 rounded-full border border-system-blue/30 animate-ping opacity-20"></div>
                            </div>

                            <div class="ml-8 bg-black/80 border-l-4 border-system-blue p-6 rounded-r-xl border-y border-r border-white/5 relative overflow-hidden group-hover:border-cyan-400 transition-colors">
                                <div class="absolute top-0 right-0 p-2 opacity-10 font-heading font-black text-6xl text-system-blue pointer-events-none">C</div>
                                <h4 class="text-xl font-heading font-bold text-white uppercase tracking-wider">Standard Hunter</h4>
                                <p class="text-xs text-system-blue/80 mt-2 leading-relaxed">Standar profesional. Dapat diandalkan dalam raid.</p>
                                <span class="block mt-4 text-[10px] font-mono text-system-blue/60 uppercase tracking-widest bg-system-blue/10 px-2 py-1 rounded w-fit">Req: 300 - 499 XP</span>
                            </div>
                        </div>
                    </div>

                    {{-- SEPARATOR 3 --}}
                    <div class="relative flex items-center justify-center py-2 opacity-70">
                        <div class="w-40 h-px bg-gradient-to-r from-transparent via-system-blue/50 to-transparent"></div>
                    </div>

                    {{-- 4. B-RANK (Left Side) - ACTIVE --}}
                    <div class="flex flex-col md:flex-row items-center w-full group scroll-reveal reveal-delay-4">
                        <div class="w-full md:w-1/2 pr-12 md:pr-16 pl-12 md:pl-0 relative text-left md:text-right">
                            <div class="absolute top-1/2 -translate-y-1/2 left-0 md:left-auto md:right-0 w-12 md:w-16 h-[2px] bg-gradient-to-r from-purple-700 to-purple-500 md:bg-gradient-to-l"></div>
                            
                            {{-- THE NODE (Active) --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-12 md:left-auto md:right-16 -translate-x-1/2 md:translate-x-1/2 w-16 h-16 rounded-full bg-black border-2 border-purple-600 flex items-center justify-center z-20 shadow-[0_0_20px_rgba(147,51,234,0.6)] group-hover:scale-110 transition-transform duration-500">
                                <span class="font-heading font-black text-2xl text-purple-500 group-hover:text-white transition-colors animate-pulse">B</span>
                                <div class="absolute inset-0 rounded-full border border-purple-500/50 animate-ping opacity-30"></div>
                            </div>

                            <div class="ml-8 md:ml-0 md:mr-8 bg-black/80 border-l-4 md:border-l-0 md:border-r-4 border-purple-600 p-6 rounded-r-xl md:rounded-r-none md:rounded-l-xl border-y border-r md:border-r-0 md:border-l border-white/5 relative overflow-hidden group-hover:border-purple-500 transition-colors">
                                <div class="absolute top-0 right-0 md:right-auto md:left-0 p-2 opacity-15 font-heading font-black text-6xl text-purple-600 pointer-events-none">B</div>
                                <h4 class="text-xl font-heading font-bold text-white uppercase tracking-wider">Elite Hunter</h4>
                                <p class="text-xs text-purple-400/80 mt-2 leading-relaxed">Elit yang diakui. Memiliki combat sense tinggi.</p>
                                <span class="block mt-4 text-[10px] font-mono text-purple-600/80 uppercase tracking-widest bg-purple-900/10 px-2 py-1 rounded w-fit md:ml-auto">Req: 500 - 999 XP</span>
                            </div>
                        </div>
                        <div class="hidden md:block w-1/2"></div>
                    </div>

                    {{-- SEPARATOR 4 --}}
                    <div class="relative flex items-center justify-center py-2 opacity-80">
                        <div class="w-48 h-px bg-gradient-to-r from-transparent via-purple-500/50 to-transparent"></div>
                    </div>

                    {{-- 5. A-RANK (Right Side) - INTENSE --}}
                    <div class="flex flex-col md:flex-row items-center w-full group scroll-reveal reveal-delay-5">
                         <div class="hidden md:block w-1/2"></div>
                         <div class="w-full md:w-1/2 pl-12 md:pl-16 relative">
                            <div class="absolute top-1/2 -translate-y-1/2 left-0 md:left-0 w-12 md:w-16 h-[2px] bg-gradient-to-r from-red-700 to-red-500 shadow-[0_0_10px_rgba(220,38,38,0.5)]"></div>
                            
                            {{-- THE NODE (Intense) --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-12 md:left-16 -translate-x-1/2 w-16 h-16 rounded-full bg-black border-2 border-red-600 flex items-center justify-center z-20 shadow-[0_0_25px_rgba(220,38,38,0.8)] group-hover:scale-110 transition-transform duration-500">
                                <span class="font-heading font-black text-2xl text-red-500 group-hover:text-white transition-colors animate-pulse">A</span>
                                <div class="absolute inset-0 rounded-full border-2 border-red-500/60 animate-ping opacity-40"></div>
                            </div>

                            <div class="ml-8 bg-black/80 border-l-4 border-red-600 p-6 rounded-r-xl border-y border-r border-white/5 relative overflow-hidden group-hover:border-red-500 transition-colors">
                                <div class="absolute top-0 right-0 p-2 opacity-20 font-heading font-black text-6xl text-red-600 pointer-events-none">A</div>
                                <h4 class="text-xl font-heading font-bold text-white uppercase tracking-wider">Veteran Hunter</h4>
                                <p class="text-xs text-red-400/80 mt-2 leading-relaxed">Kekuatan tempur utama. Menangani Dungeon tingkat tinggi.</p>
                                <span class="block mt-4 text-[10px] font-mono text-red-600/80 uppercase tracking-widest bg-red-900/10 px-2 py-1 rounded w-fit">Req: 1000+ XP</span>
                            </div>
                        </div>
                    </div>

                    {{-- SEPARATOR 5 --}}
                    <div class="relative flex items-center justify-center py-2">
                        <div class="w-56 h-px bg-gradient-to-r from-transparent via-red-500/60 to-transparent"></div>
                    </div>

                    {{-- 6. S-RANK (Left Side - Special) - MAXIMUM --}}
                    <div class="flex flex-col md:flex-row items-center w-full group scroll-reveal reveal-delay-6">
                        <div class="w-full md:w-1/2 pr-12 md:pr-16 pl-12 md:pl-0 relative text-left md:text-right">
                            <div class="absolute top-1/2 -translate-y-1/2 left-0 md:left-auto md:right-0 w-12 md:w-16 h-[2px] bg-gradient-to-r from-yellow-600 to-yellow-400 md:bg-gradient-to-l animate-pulse shadow-[0_0_15px_rgba(255,215,0,0.5)]"></div>
                            
                            {{-- S-RANK NODE (Maximum) --}}
                            <div class="absolute top-1/2 -translate-y-1/2 left-12 md:left-auto md:right-16 -translate-x-1/2 md:translate-x-1/2 w-20 h-20 rounded-full bg-black border-4 border-system-gold flex items-center justify-center z-20 shadow-[0_0_50px_rgba(255,215,0,0.8)] group-hover:scale-110 transition-transform duration-500">
                                <span class="font-heading font-black text-3xl text-system-gold group-hover:text-white transition-colors animate-pulse">S</span>
                                <div class="absolute inset-0 rounded-full border-4 border-system-gold/70 animate-ping opacity-50"></div>
                                <div class="absolute inset-0 rounded-full border-2 border-white/50 animate-ping delay-75 opacity-30"></div>
                            </div>

                            <div class="ml-8 md:ml-0 md:mr-10 bg-gradient-to-r from-black via-zinc-900 to-black border-2 border-system-gold p-8 rounded-xl relative overflow-hidden group-hover:shadow-[0_0_40px_rgba(255,215,0,0.3)] transition-shadow">
                                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-20"></div>
                                <div class="absolute -inset-full bg-gradient-to-r from-transparent via-system-gold/10 to-transparent rotate-45 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-1000 ease-in-out"></div>
                                <div class="relative z-10">
                                    <h4 class="text-2xl font-heading font-black text-system-gold uppercase tracking-tighter italic">National Level</h4>
                                    <p class="text-xs text-white/60 mt-2 leading-relaxed font-bold">Kekuatan yang melampaui nalar. Hanya untuk mereka yang terpilih.</p>
                                    <div class="mt-4 inline-flex items-center gap-2">
                                        <span class="px-3 py-1 bg-system-gold text-black text-[10px] font-black uppercase tracking-widest rounded-sm shadow-[0_0_15px_rgba(255,215,0,0.5)] animate-pulse">Special Authority</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:block w-1/2"></div>
                    </div>

                </div>
            </div>

            {{-- SYSTEM WINDOW FOOTER (Stats) --}}
            <div class="max-w-4xl mx-auto mt-20 border-t border-white/10 pt-10 scroll-reveal">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-white/10">
                    <div class="py-4 md:py-0">
                        <span class="block text-4xl md:text-5xl font-heading font-black text-white mb-2 tracking-tighter">1,248</span>
                        <span class="text-xs font-mono text-zinc-500 uppercase tracking-widest">Total Raids Completed</span>
                    </div>
                    <div class="py-4 md:py-0">
                        <span class="block text-4xl md:text-5xl font-heading font-black text-system-gold mb-2 tracking-tighter drop-shadow-[0_0_10px_rgba(255,215,0,0.5)]">42</span>
                        <span class="text-xs font-mono text-system-gold/70 uppercase tracking-widest">S-Rank Clears</span>
                    </div>
                    <div class="py-4 md:py-0">
                        <span class="block text-4xl md:text-5xl font-heading font-black text-system-blue mb-2 tracking-tighter">99.9%</span>
                        <span class="text-xs font-mono text-system-blue/70 uppercase tracking-widest">Efficiency Rate</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- ======================================================================== --}}
    {{-- SECTION 4: SYSTEM NOTES --}}
    {{-- ======================================================================== --}}
    <section class="max-w-4xl mx-auto px-6 py-16 md:py-20 scroll-reveal">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 md:gap-8 text-center">
            <div>
                <div class="w-11 h-11 mx-auto rounded-full bg-system-blue/10 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-system-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"></path></svg>
                </div>
                <h5 class="font-heading font-bold text-white text-sm uppercase">Sistem Off</h5>
                <p class="text-xs text-white/40 mt-1">Weekend & Hari Libur</p>
            </div>
            <div>
                <div class="w-11 h-11 mx-auto rounded-full bg-system-blue/10 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-system-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h5 class="font-heading font-bold text-white text-sm uppercase">Toleransi</h5>
                <p class="text-xs text-white/40 mt-1">15 Menit dari Jam Kerja</p>
            </div>
            <div>
                <div class="w-11 h-11 mx-auto rounded-full bg-system-blue/10 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5 text-system-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h5 class="font-heading font-bold text-white text-sm uppercase">Ajukan Izin</h5>
                <p class="text-xs text-white/40 mt-1">Via Menu "Leave"</p>
            </div>
        </div>
    </section>

    {{-- ======================================================================== --}}
    {{-- SECTION 5: CTA --}}
    {{-- ======================================================================== --}}
    <section class="max-w-2xl mx-auto px-6 py-16 md:py-24 text-center scroll-reveal">
        <h3 class="text-3xl md:text-4xl font-heading font-black text-white uppercase tracking-tight">Siap Naik Level?</h3>
        <p class="text-white/50 mt-4 mb-10 max-w-md mx-auto">Setiap hari adalah kesempatan baru untuk membuktikan dirimu.</p>
        
        <a href="{{ route('login') }}" class="inline-block px-14 py-5 bg-primary hover:bg-primary/90 text-white font-heading font-black text-sm uppercase tracking-widest rounded-full transition-all hover:scale-[1.03] active:scale-100">
            Mulai Sekarang
        </a>
        <p class="text-xs text-white/30 mt-5 uppercase tracking-wider">Tidak ada jalan pintas. Hanya kerja keras.</p>
    </section>

</div>
@push('scripts')
<style>
    @keyframes xp-glow {
        0%, 100% { text-shadow: 0 0 10px rgba(74, 222, 128, 0.5); transform: scale(1); }
        50% { text-shadow: 0 0 20px rgba(74, 222, 128, 0.8), 0 0 10px rgba(255, 255, 255, 0.2); transform: scale(1.05); }
    }
    .animate-xp-glow {
        animation: xp-glow 2s infinite ease-in-out;
        display: inline-block;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ===== TYPEWRITER ANIMATION (Hero Section Only) =====
        function typewriterEffect(element) {
            const originalText = element.textContent;
            element.textContent = '';
            let charIndex = 0;
            
            const interval = setInterval(() => {
                if (charIndex < originalText.length) {
                    element.textContent += originalText.charAt(charIndex);
                    charIndex++;
                } else {
                    clearInterval(interval);
                }
            }, 50); // Speed: 50ms per character
        }
        
        // Initialize typewriter for hero elements
        document.querySelectorAll('[data-scramble]').forEach(element => {
            const delay = parseInt(element.getAttribute('data-scramble-delay')) || 0;
            setTimeout(() => typewriterEffect(element), delay);
        });
        
        // ===== SCROLL REVEAL ANIMATION (Sections) =====
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        };

        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => {
            revealObserver.observe(el);
        });
    });
</script>

@endpush
@endsection
