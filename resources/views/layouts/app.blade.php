<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-bg-deep text-white antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="googlebot" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Dagang Creative - Intern Solutions') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts -->
    <link rel="icon" type="image/webp" href="{{ asset('images/logo.webp') }}">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head_scripts')
    @stack('styles')
    @livewireStyles
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.4); }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(0, 168, 255, 0.3); border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(0, 168, 255, 0.6); }
    </style>
</head>
<body class="font-body selection:bg-system-blue selection:text-white min-h-screen relative bg-bg-deep">
    
    <!-- Dark Abyss Background -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute inset-0 bg-solo-leveling opacity-80 mix-blend-overlay"></div>
        <div class="absolute inset-0 bg-bg-deep opacity-90"></div>
        
        <!-- Sci-Fi Grid Animation -->
        <div class="bg-grid-animate opacity-20"></div>
        
        <!-- Magical Particles -->
        <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-system-blue/20 to-transparent"></div>
    </div>

    <div class="relative z-10 flex flex-col min-h-screen pb-20 md:pb-0">
        
        <!-- Desktop Header (Hunter Guild Interface) -->
        @if(!request()->routeIs('login'))
        <header class="hidden md:flex border-b border-white/5 bg-bg-glass/80 backdrop-blur-xl sticky top-0 z-50 h-20 items-center px-8 justify-between relative group/header">
            <!-- Animated Top Border -->
            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-60"></div>
            <div class="absolute top-0 left-0 w-20 h-[2px] bg-system-gold animate-[scanline_3s_ease-in-out_infinite]"></div>
            
            <!-- Scanline Effect -->
            <div class="absolute inset-0 bg-[linear-gradient(transparent_50%,rgba(0,168,255,0.02)_50%)] bg-[length:100%_4px] pointer-events-none"></div>
            
            <!-- Left: Branding -->
            <div class="flex items-center gap-4 relative z-10">
                <a href="/" class="flex items-center gap-4 group">
                    <!-- Logo Container -->
                    <div class="relative">
                        <img src="{{ asset('images/logo.webp') }}" alt="Logo" class="w-10 h-10 object-contain drop-shadow-[0_0_8px_rgba(0,168,255,0.4)] group-hover:drop-shadow-[0_0_12px_rgba(255,215,0,0.6)] transition-all">
                    </div>
                    <!-- Brand Text -->
                    <div class="flex flex-col">
                        <h1 class="font-heading font-bold text-xl leading-none tracking-[0.2em] text-white uppercase flex items-center gap-2">
                            <span class="w-1 h-5 bg-gradient-to-b from-system-blue to-system-gold"></span>
                            {{ config('app.name') }}
                        </h1>
                        <span class="text-[10px] uppercase text-system-blue tracking-[0.4em] font-heading mt-1 opacity-80">INTERN SOLUTIONS PROGRAM</span>
                    </div>
                </a>
            </div>

            
            <nav class="flex gap-4 xl:gap-6 font-heading uppercase text-xs tracking-widest font-bold text-text-dim relative z-10 flex-wrap md:flex-nowrap">
                @auth
                    @if(auth()->user()->role === 'admin')
                        {{-- SYSTEM --}}
                        <a href="{{ route('admin.dashboard') }}" class="py-2 border-b-2 {{ request()->routeIs('admin.dashboard') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm">SYSTEM</a>

                        {{-- OPS GROUP --}}
                        <div class="relative group h-full flex items-center">
                            <button class="py-2 border-b-2 {{ request()->is('admin/interns*', 'admin/batches*', 'admin/alumni*', 'admin/attendance*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase flex items-center gap-1 cursor-pointer">
                                OPS
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <!-- Dropdown -->
                            <div class="absolute top-full left-0 mt-0 w-48 bg-bg-deep/95 backdrop-blur-xl border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.5)] rounded-b-lg overflow-hidden hidden group-hover:block z-50">
                                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>
                                <div class="flex flex-col py-2">
                                    <a href="{{ route('admin.interns.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">HUNTERS</a>
                                    <a href="{{ route('admin.universities.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">INSTITUSI</a>
                                    <a href="{{ route('admin.batches.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">SECTORS</a>
                                    <a href="{{ route('admin.alumni.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">VETERANS</a>
                                    <a href="{{ route('admin.attendance.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">ATTENDANCE</a>
                                    <a href="{{ route('admin.leave.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">LEAVE</a>
                                    <a href="{{ route('admin.logbook.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">LOGBOOKS</a>
                                </div>
                            </div>
                        </div>

                        {{-- REWARDS GROUP --}}
                        <div class="relative group h-full flex items-center">
                            <button class="py-2 border-b-2 {{ request()->is('admin/missions*', 'admin/gamification*', 'admin/finance*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase flex items-center gap-1 cursor-pointer">
                                REWARDS
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="absolute top-full left-0 mt-0 w-48 bg-bg-deep/95 backdrop-blur-xl border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.5)] rounded-b-lg overflow-hidden hidden group-hover:block z-50">
                                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>
                                <div class="flex flex-col py-2">
                                    <a href="{{ route('admin.missions.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">QUESTS</a>
                                    <a href="{{ route('admin.gamification.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">HONORS</a>
                                    <a href="{{ route('admin.rank_rewards.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-gold transition-colors text-xs tracking-wider">RANK REWARDS</a>
                                    <a href="{{ route('admin.finance.ledger') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">LEDGER</a>
                                </div>
                            </div>
                        </div>

                        {{-- NEXUS GROUP --}}
                        <div class="relative group h-full flex items-center">
                            <button class="py-2 border-b-2 {{ request()->is('admin/gallery*', 'admin/users*', 'admin/security*', 'admin/audit*', 'admin/settings*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase flex items-center gap-1 cursor-pointer">
                                NEXUS
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="absolute top-full right-0 md:left-auto md:right-0 lg:left-0 lg:right-auto mt-0 w-48 bg-bg-deep/95 backdrop-blur-xl border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.5)] rounded-b-lg overflow-hidden hidden group-hover:block z-50">
                                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>
                                <div class="flex flex-col py-2">
                                    <a href="{{ route('admin.gallery.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">GALLERY</a>
                                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">ACCOUNTS</a>
                                    <a href="{{ route('admin.security.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">FIREWALL</a>
                                    <a href="{{ route('admin.audit.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">SYSTEM LOGS</a>
                                    <div class="h-[1px] bg-white/5 my-1"></div>
                                    <a href="{{ route('admin.settings') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider opacity-70 hover:opacity-100">PROTOCOLS</a>
                                    <a href="{{ route('petugas.scan') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider opacity-70 hover:opacity-100">SCANNER</a>
                                </div>
                            </div>
                        </div>
                    @elseif(auth()->user()->isPetugas())
                        <a href="{{ route('petugas.scan') }}" class="py-2 border-b-2 {{ request()->routeIs('petugas.scan') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all">Gate Scanner</a>
                    @elseif(auth()->user()->isDosen())
                        <a href="{{ route('dosen.students.index') }}" class="py-2 border-b-2 {{ request()->routeIs('dosen.students.*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all uppercase text-sm">Bimbingan</a>
                        <a href="{{ route('dosen.reports.index') }}" class="py-2 border-b-2 {{ request()->routeIs('dosen.reports.*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all uppercase text-sm">Logbook Reports</a>
                        <a href="{{ route('dosen.profile.edit') }}" class="py-2 border-b-2 {{ request()->routeIs('dosen.profile.*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all uppercase text-sm">Profile</a>
                    @else
                        <a href="{{ route('intern.dashboard') }}" class="py-2 border-b-2 {{ request()->is('intern/dashboard*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase whitespace-nowrap">My Status</a>
                        
                        {{-- MISSIONS GROUP --}}
                        <div class="relative group h-full flex items-center">
                            <button class="py-2 border-b-2 {{ request()->is('intern/missions*', 'intern/rewards*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase whitespace-nowrap flex items-center gap-1 cursor-pointer">
                                MISSIONS
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="absolute top-full left-0 mt-0 w-48 bg-bg-deep/95 backdrop-blur-xl border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.5)] rounded-b-lg overflow-hidden hidden group-hover:block z-50">
                                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>
                                <div class="flex flex-col py-2">
                                    <a href="{{ route('intern.missions') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">QUESTS</a>
                                    <a href="{{ route('intern.rewards') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-gold transition-colors text-xs tracking-wider">REWARDS</a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('intern.history') }}" class="py-2 border-b-2 {{ request()->is('intern/history*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase whitespace-nowrap">History</a>
                        <a href="{{ route('intern.ai_chat') }}" class="py-2 border-b-2 {{ request()->is('intern/ai-chat*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase whitespace-nowrap flex items-center gap-1.5">
                            <span>System AI</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 shadow-[0_0_5px_#22c55e] animate-pulse"></span>
                        </a>
                        
                        {{-- HQ GROUP --}}
                        <div class="relative group h-full flex items-center">
                            <button class="py-2 border-b-2 {{ request()->is('intern/leave*', 'protocol*', 'intern/logbook*') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase whitespace-nowrap flex items-center gap-1 cursor-pointer">
                                HQ
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div class="absolute top-full left-0 mt-0 w-48 bg-bg-deep/95 backdrop-blur-xl border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.5)] rounded-b-lg overflow-hidden hidden group-hover:block z-50">
                                <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>
                                <div class="flex flex-col py-2">
                                    <a href="{{ route('intern.logbook.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">LOGBOOK</a>
                                    <a href="{{ route('intern.leave.index') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">LEAVE REQUESTS</a>
                                    <a href="{{ route('protocol') }}" class="px-4 py-2 hover:bg-white/5 hover:text-system-blue transition-colors text-xs tracking-wider">PROTOCOLS</a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('intern.profile') }}" class="py-2 border-b-2 {{ request()->routeIs('intern.profile') ? 'border-system-blue text-system-blue text-glow-blue' : 'border-transparent hover:text-white' }} transition-all text-sm uppercase whitespace-nowrap">Profile</a>
                    @endif
                @else

                    <div class="flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 rounded-full">
                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                        <span class="text-xs font-heading uppercase tracking-widest text-text-dim">Public Server</span>
                    </div>
                @endauth
            </nav>

            <div class="flex items-center gap-6">
                @auth
                    <!-- Notification Bell (Global) -->
                    <div class="relative group h-full flex items-center pr-4 border-r border-white/10" x-data="{ open: false }">
                        <button @click="open = !open" class="relative p-2 rounded-lg bg-white/5 border border-white/10 hover:border-system-gold transition-all group-hover:bg-white/10">
                            <svg class="w-5 h-5 text-text-dim group-hover:text-system-gold transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="absolute -top-1 -right-1 w-4 h-4 bg-system-danger text-white text-[9px] font-black flex items-center justify-center rounded-full shadow-[0_0_10px_rgba(230,30,37,0.5)] animate-pulse">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <!-- Notification Dropdown -->
                    <div x-show="open" @click.away="open = false" 
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                        style="display: none;" 
                        {{-- 1. PARENT CONTAINER: Gue ubah jadi Border Biru + Shadow Glow --}}
                        class="absolute top-full right-0 mt-4 w-[min(calc(100vw-2rem),400px)] bg-[#050914] border-2 border-system-blue shadow-[0_0_30px_rgba(0,168,255,0.25)] rounded-lg overflow-hidden z-[100]">

                        {{-- 2. HEADER SECTION (YANG LO MINTA) --}}
                        {{-- Gue bikin mirip System Header: Gradient Biru, Font Italic, Garis Tegas --}}
                        <div class="relative px-6 py-4 border-b-2 border-system-blue bg-gradient-to-r from-system-blue/20 via-system-blue/10 to-system-blue/20 flex justify-between items-center">
                            
                            {{-- Dekorasi: Garis cahaya di tengah atas --}}
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-1/3 h-[2px] bg-system-blue shadow-[0_0_10px_#00A8FF]"></div>
                            
                            <div class="flex flex-col relative z-10">
                                <h3 class="text-sm font-black text-white italic uppercase tracking-[0.15em] drop-shadow-[0_0_5px_rgba(0,168,255,0.8)] flex items-center gap-2">
                                    <span class="text-system-blue">!</span> SYSTEM_NOTIFICATIONS
                                </h3>
                                <span class="text-[9px] text-system-blue uppercase tracking-widest mt-0.5 opacity-80">
                                    UNREAD_MESSAGES: <span class="font-bold text-white">{{ $unreadCount }}</span>
                                </span>
                            </div>

                            @if($unreadCount > 0)
                                <form action="{{ route('notifications.readAll') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="group flex items-center gap-1 text-[9px] font-bold text-white/50 hover:text-white uppercase tracking-widest transition-all hover:bg-white/10 px-2 py-1 rounded border border-transparent hover:border-white/20">
                                        <span class="group-hover:text-system-danger transition-colors">Clear_All</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            @endif
                        </div>

                        {{-- LIST CONTENT (Sedikit update biar sinkron sama header biru) --}}
                        <div class="max-h-[450px] overflow-y-auto custom-scrollbar bg-bg-deep relative" id="notification-list">
                            {{-- Background Grid Halus di dalam list --}}
                            <div class="absolute inset-0 bg-[linear-gradient(rgba(0,168,255,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(0,168,255,0.03)_1px,transparent_1px)] bg-[size:20px_20px] pointer-events-none"></div>

                            @forelse(auth()->user()->unreadNotifications()->limit(15)->get() as $notification)
                                {{-- ... (Logic PHP URL tetap sama) ... --}}
                                @php
                                    $targetUrl = '#'; 
                                    if (isset($notification->data['action_url'])) {
                                        $targetUrl = $notification->data['action_url'];
                                    } else {
                                        if (auth()->user()->role === 'admin') {
                                            $targetUrl = route('admin.rank_rewards.claims');
                                        } elseif (auth()->user()->role === 'intern') {
                                            $targetUrl = route('intern.history');
                                        } elseif (auth()->user()->role === 'dosen') {
                                            $targetUrl = route('dosen.students.index');
                                        }
                                    }
                                @endphp
                                
                                <div class="group/item relative border-b border-system-blue/20 bg-transparent hover:bg-system-blue/5 transition-all cursor-pointer" 
                                    id="notif-{{ $notification->id }}"
                                    onclick="handleNotificationClick('{{ $notification->id }}', '{{ $targetUrl }}')">
                                    
                                    {{-- Status Indicator (Dot Biru Menyala) --}}
                                    <div class="absolute left-3 top-5 w-1.5 h-1.5 bg-system-blue rounded-full shadow-[0_0_8px_#00A8FF]"></div>

                                    <div class="p-4 pl-8 relative z-10">
                                        <div class="flex flex-col gap-1">
                                            <div class="flex justify-between items-start gap-4">
                                                <span class="text-[10px] font-bold text-white uppercase tracking-wider group-hover/item:text-system-blue transition-colors">
                                                    {{ $notification->data['title'] ?? 'System Message' }}
                                                </span>
                                                <span class="text-[8px] text-system-blue/50 font-mono whitespace-nowrap">{{ $notification->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-[10px] text-text-dim leading-relaxed group-hover/item:text-white/90 transition-colors line-clamp-2">
                                                {{ $notification->data['message'] ?? '' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-12 text-center relative z-10" id="empty-notif">
                                    <div class="w-12 h-12 border border-white/10 rounded-full flex items-center justify-center mx-auto mb-4 opacity-20">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 4-8-4"></path></svg>
                                    </div>
                                    <p class="text-[10px] text-text-dim italic uppercase tracking-widest">No transmissions detected.</p>
                                </div>
                            @endforelse
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.rank_rewards.claims') }}" class="group/btn block p-3 text-center bg-system-blue/10 text-[9px] font-black text-system-blue hover:text-white transition-all uppercase tracking-[0.2em] border-t border-system-blue hover:bg-system-blue">
                                Access_Personnel_Requests
                            </a>
                        @endif
                    </div>

                    <script>
                        function handleNotificationClick(id, url) {
                            fetch('/notifications/' + id + '/read', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            }).then(() => {
                                window.location.href = url;
                            }).catch(() => {
                                // Fail gracefully and still navigate
                                window.location.href = url;
                            });
                        }

                        function markAsRead(id, btn) {
                            const item = document.getElementById('notif-' + id);
                            item.style.opacity = '0.5';
                            item.style.pointerEvents = 'none';
                            
                            fetch('/notifications/' + id + '/read', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            }).then(() => {
                                item.classList.add('scale-95', 'opacity-0');
                                setTimeout(() => {
                                    item.remove();
                                    const list = document.getElementById('notification-list');
                                    if (list.children.length === 0) {
                                        list.innerHTML = `
                                            <div class="p-12 text-center" id="empty-notif">
                                                <div class="w-12 h-12 border border-white/10 rounded-full flex items-center justify-center mx-auto mb-4 opacity-20">
                                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 4-8-4"></path></svg>
                                                </div>
                                                <p class="text-[10px] text-text-dim italic uppercase tracking-widest">No transmissions detected in this region.</p>
                                            </div>`;
                                    }
                                    
                                    // Update badge count if needed (simplified)
                                    const badge = document.querySelector('.bg-system-danger');
                                    if (badge) {
                                        let count = parseInt(badge.innerText);
                                        if (count > 1) {
                                            badge.innerText = count - 1;
                                        } else {
                                            badge.remove();
                                        }
                                    }
                                }, 300);
                            });
                        }
                    </script>

                    <div class="flex items-center gap-4 pl-4">
                        <div class="text-right hidden lg:block text-glow-none">
                            <span class="block text-[9px] font-heading uppercase text-system-gold leading-none mb-1">Rank: {{ auth()->user()->role === 'intern' ? (auth()->user()->internProfile?->rank ?? 'E') . '-Rank' : 'S-Rank' }}</span>
                            <span class="block text-xs font-heading font-bold uppercase text-white leading-none">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="w-10 h-10 rounded-full border border-white/10 bg-white/5 overflow-hidden flex items-center justify-center">
                            @if(auth()->user()->role === 'intern' && auth()->user()->internProfile && auth()->user()->internProfile->photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->internProfile->photo_path) }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-heading text-xs font-bold text-white/50">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            @endif
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="group relative px-4 py-1.5 overflow-hidden transition-all duration-300">
                                <!-- Background Glow -->
                                <div class="absolute inset-0 bg-system-danger/10 group-hover:bg-system-danger/20 transition-all border border-system-danger/30 rounded-sm"></div>
                                <!-- Scanline Effect -->
                                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-white/5 to-transparent h-[200%] -translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                                <!-- Content -->
                                <span class="relative z-10 text-[10px] font-heading font-black text-system-danger tracking-widest uppercase group-hover:text-white transition-colors">Terminate_Session</span>
                                <!-- Bottom Accent -->
                                <div class="absolute bottom-0 left-0 w-0 group-hover:w-full h-[1px] bg-system-danger shadow-[0_0_10px_#e61e25] transition-all duration-300"></div>
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-8 py-3 bg-system-blue text-bg-deep font-heading font-bold text-sm uppercase tracking-widest rounded-lg hover:bg-system-gold hover:shadow-[0_0_25px_rgba(255,215,0,0.5)] transition-all flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Login
                    </a>
                @endauth
            </div>
        </header>

        <!-- Mobile Top Bar (Premium Minimal) -->
        <header class="md:hidden flex justify-between items-center px-4 py-3 sticky top-0 z-40 bg-bg-deep/95 backdrop-blur-xl border-b border-white/5">
            <a href="/" class="flex items-center gap-2">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo" class="w-8 h-8 object-contain">
                <div class="flex flex-col">
                    <span class="font-heading font-bold text-white tracking-wider text-sm uppercase leading-none">{{ config('app.name') }}</span>
                    <span class="text-[9px] text-system-blue/70 tracking-widest uppercase">Intern Program</span>
                </div>
            </a>
            @auth
                <div class="flex items-center gap-3">
                    <span class="text-[9px] font-heading uppercase text-system-gold">{{ auth()->user()->role === 'intern' ? (auth()->user()->internProfile?->rank ?? 'E') . '-Rank' : 'S-Rank' }}</span>
                    <div class="relative">
                        <div class="w-8 h-8 rounded-lg border border-white/10 bg-white/5 flex items-center justify-center overflow-hidden">
                            @if(auth()->user()->role === 'intern' && auth()->user()->internProfile && auth()->user()->internProfile->photo_path)
                                <img src="{{ asset('storage/' . auth()->user()->internProfile->photo_path) }}" class="w-full h-full object-cover">
                            @else
                                <span class="font-heading text-xs font-bold text-white/50">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            @endif
                        </div>
                        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-system-danger rounded-full border-2 border-bg-deep shadow-[0_0_8px_rgba(230,30,37,0.6)] animate-pulse"></span>
                        @endif
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-5 py-2 bg-system-blue text-bg-deep font-heading font-bold text-xs uppercase rounded-lg">
                    Login
                </a>
            @endauth
        </header>
        @endif

        <!-- Main Content -->
        <main class="flex-grow flex flex-col p-4 md:p-8 max-w-[1600px] w-full mx-auto overflow-x-hidden">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <!-- Mobile Bottom Nav (Floating Glass) -->
        @if(!request()->routeIs('login'))
        <nav class="md:hidden fixed bottom-6 left-4 right-4 h-16 bg-bg-glass/90 backdrop-blur-xl border border-white/10 rounded-2xl z-50 shadow-[0_10px_40px_rgba(0,0,0,0.5)] overflow-hidden">
            <style>
                .nav-scroll::-webkit-scrollbar { display: none; }
                .nav-scroll { -ms-overflow-style: none; scrollbar-width: none; }
            </style>
            <!-- Left & Right Shadows for Scroll Indication -->
            <div class="pointer-events-none absolute inset-y-0 left-0 w-4 bg-gradient-to-r from-bg-deep to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 w-4 bg-gradient-to-l from-bg-deep to-transparent z-10"></div>
            
            <div class="flex items-center h-full w-full overflow-x-auto nav-scroll px-6 gap-8 [&>a]:flex-shrink-0 flex-nowrap">
            @auth
                @if(auth()->user()->role === 'admin')
                     <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/dashboard*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">System</span>
                    </a>
                    <a href="{{ route('admin.attendance.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/attendance*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Audit</span>
                    </a>
                    <a href="{{ route('admin.missions.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/missions*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Quests</span>
                    </a>
                    <a href="{{ route('admin.finance.ledger') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/finance*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Ledger</span>
                    </a>
                    <a href="{{ route('admin.gamification.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/gamification*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Honors</span>
                    </a>
                    <a href="{{ route('admin.alumni.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/alumni*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m4 0h1m-5 4h1m4 0h1m-5 4h1m4 0h1"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Veterans</span>
                    </a>
                    <a href="{{ route('admin.gallery.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/gallery*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Nexus</span>
                    </a>
                    <a href="{{ route('admin.security.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/security*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Firewall</span>
                    </a>
                    <a href="{{ route('admin.audit.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/audit*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Audits</span>
                    </a>
                    <a href="{{ route('admin.settings.mainframe') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/settings/mainframe*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Protocols</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/users*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Accounts</span>
                    </a>
                    <a href="{{ route('admin.interns.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/interns*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Hunters</span>
                    </a>
                    <a href="{{ route('admin.logbook.index') }}" class="flex flex-col items-center gap-1 {{ request()->is('admin/logbooks*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-xs uppercase font-bold tracking-tight">Logbook</span>
                    </a>
                @elseif(auth()->user()->isDosen())
                    <a href="{{ route('dosen.students.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('dosen.students.*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider">Bimbingan</span>
                    </a>
                    <a href="{{ route('dosen.reports.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('dosen.reports.*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider">Logbook</span>
                    </a>
                    <a href="{{ route('dosen.profile.edit') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('dosen.profile.*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider">Profil</span>
                    </a>
                @elseif(auth()->user()->isPetugas())
                    <a href="{{ route('petugas.scan') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('petugas.scan') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider">Scan</span>
                    </a>
                @else
                    <a href="{{ route('intern.dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('intern.dashboard') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider whitespace-nowrap">Home</span>
                    </a>
                    
                    <!-- Quests Group -->
                    <a href="{{ route('intern.missions') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('intern.missions') || request()->routeIs('intern.history') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider whitespace-nowrap">Quests</span>
                    </a>    

                    <!-- Hunt Group (Growth + Rewards) -->
                    <a href="{{ route('intern.rewards') }}" class="flex flex-col items-center gap-1 {{ request()->is('intern/rewards*') || request()->routeIs('protocol') ? 'text-system-gold' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider whitespace-nowrap">Growth</span>
                    </a>

                    <a href="{{ route('intern.leave.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('intern.leave.*') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider whitespace-nowrap">Leave</span>
                    </a>

                    <!-- System AI -->
                    <a href="{{ route('intern.ai_chat') }}" class="flex flex-col items-center gap-1 {{ request()->is('intern/ai-chat*') ? 'text-system-blue' : 'text-text-dim' }} relative">
                        <div class="relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-2M9 7h6"/></svg>
                            <span class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-green-500 border border-[#050914]"></span>
                        </div>
                        <span class="text-[8px] font-heading uppercase tracking-wider whitespace-nowrap">System AI</span>
                    </a>

                    <!-- System Group (Profile + Logout) -->
                     <a href="{{ route('intern.profile') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('intern.profile') ? 'text-primary' : 'text-text-dim' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="text-[8px] font-heading uppercase tracking-wider whitespace-nowrap">System</span>
                    </a>
                @endif
            @else
                <a href="/" class="flex flex-col items-center gap-1 {{ request()->is('/') ? 'text-primary' : 'text-text-dim' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span class="text-[8px] font-heading uppercase tracking-wider">Public</span>
                </a>
            @endauth
            </div>
        </nav>
        @endif

        <!-- Footer Desktop Only -->
        <footer class="hidden md:block pb-4 text-center text-[10px] font-heading uppercase tracking-widest text-text-dim/50 mt-auto">
            &copy; {{ date('Y') }} Dagang Creative Systems. Status: <span class="text-green-500">OPTIMAL</span>
        </footer>
    </div>
    
    @livewireScripts
    @stack('scripts')
</body>
</html>
