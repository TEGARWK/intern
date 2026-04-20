@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 border-b border-system-gold/30 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                SYSTEM_PROTOCOLS
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Central Command // Configuration Matrix</p>
        </div>
    </div>

    <!-- Tab Switcher -->
    <div class="flex flex-wrap gap-2 md:gap-4 border-b border-white/10 pb-2 md:pb-0">
        <button type="button" onclick="switchTab('system')" id="tab-system" class="tab-button active flex-shrink-0 px-4 md:px-6 py-2 md:py-3 font-heading font-bold text-[10px] md:text-xs uppercase tracking-widest border-b-2 transition-all">
            <svg class="w-3 h-3 md:w-4 md:h-4 inline mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            System_Config
        </button>
        <button type="button" onclick="switchTab('attendance')" id="tab-attendance" class="tab-button flex-shrink-0 px-4 md:px-6 py-2 md:py-3 font-heading font-bold text-[10px] md:text-xs uppercase tracking-widest border-b-2 transition-all">
            <svg class="w-3 h-3 md:w-4 md:h-4 inline mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Attendance_Rules
        </button>
        <button type="button" onclick="switchTab('holidays')" id="tab-holidays" class="tab-button flex-shrink-0 px-4 md:px-6 py-2 md:py-3 font-heading font-bold text-[10px] md:text-xs uppercase tracking-widest border-b-2 transition-all">
            <svg class="w-3 h-3 md:w-4 md:h-4 inline mr-1 md:mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            Holidays
        </button>
    </div>

    <form id="mainframeForm" action="{{ route('admin.settings.mainframe.update') }}" method="POST">
        @csrf
        <input type="hidden" name="active_tab" id="active_tab" value="system">

        <!-- Tab Content Container -->
        <div class="tab-content-container">
            
            <!-- TAB 1: System Config -->
            <div id="content-system" class="tab-content active">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Core Branding -->
                    <div class="space-y-6">
                        <div class="glass-panel p-6 rounded-2xl border-t-2 border-t-system-gold/30">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Institutional_Branding</h3>
                            
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <label class="text-[10px] uppercase font-bold text-text-dim tracking-tight">Institution_Name</label>
                                    <input type="text" name="institution_name" value="{{ $settings['institution_name'] }}"
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="glass-panel p-6 rounded-2xl border border-white/5 opacity-50 cursor-not-allowed">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-4">SMTP_Protocol</h3>
                            <p class="text-[10px] text-text-dim leading-relaxed">External messaging services are currently locked. Contact System Admin for manual override.</p>
                        </div>
                    </div>

                    <!-- Center: System State -->
                    <div class="space-y-6">
                        <div class="glass-panel p-6 rounded-2xl @if($settings['system_maintenance'] === '1') border-system-danger @endif">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Global_System_State</h3>
                            
                            <div class="space-y-6">
                                <div class="flex items-center justify-between p-4 bg-black/20 rounded-xl border border-white/5">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-bold text-white">Maintenance_Mode</span>
                                        <span class="text-[8px] text-text-dim">Restrict Operative Access</span>
                                    </div>
                                    <select name="system_maintenance" class="bg-bg-deep border border-white/10 rounded px-2 py-1 text-[10px] text-white outline-none">
                                        <option value="0" {{ $settings['system_maintenance'] === '0' ? 'selected' : '' }}>OFFLINE</option>
                                        <option value="1" {{ $settings['system_maintenance'] === '1' ? 'selected' : '' }}>ACTIVE</option>
                                    </select>
                                </div>

                                <div class="flex items-center justify-between p-4 bg-black/20 rounded-xl border border-white/5">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] uppercase font-bold text-white">Security_Class</span>
                                        <span class="text-[8px] text-text-dim">Encryption High Density</span>
                                    </div>
                                    <select name="security_level" class="bg-bg-deep border border-white/10 rounded px-2 py-1 text-[10px] text-white outline-none">
                                        <option value="ALPHA" {{ $settings['security_level'] === 'ALPHA' ? 'selected' : '' }}>ALPHA</option>
                                        <option value="BETA" {{ $settings['security_level'] === 'BETA' ? 'selected' : '' }}>BETA</option>
                                        <option value="GAMMA" {{ $settings['security_level'] === 'GAMMA' ? 'selected' : '' }}>GAMMA</option>
                                    </select>
                                </div>
                            </div>
                        </div>



                        <div class="glass-panel p-6 rounded-2xl border-t-2 border-t-system-blue/30">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Gamification_Config</h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label class="text-[8px] uppercase font-bold text-text-dim">Threshold_Rank_A</label>
                                        <input type="number" name="rank_threshold_a" value="{{ $settings['rank_threshold_a'] }}"
                                            class="w-full bg-bg-deep border border-white/10 rounded px-3 py-2 text-xs text-white focus:border-system-blue outline-none">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[8px] uppercase font-bold text-text-dim">Threshold_Rank_B</label>
                                        <input type="number" name="rank_threshold_b" value="{{ $settings['rank_threshold_b'] }}"
                                            class="w-full bg-bg-deep border border-white/10 rounded px-3 py-2 text-xs text-white focus:border-system-blue outline-none">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-1">
                                        <label class="text-[8px] uppercase font-bold text-text-dim">Threshold_Rank_C</label>
                                        <input type="number" name="rank_threshold_c" value="{{ $settings['rank_threshold_c'] }}"
                                            class="w-full bg-bg-deep border border-white/10 rounded px-3 py-2 text-xs text-white focus:border-system-blue outline-none">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[8px] uppercase font-bold text-text-dim">Threshold_Rank_D</label>
                                        <input type="number" name="rank_threshold_d" value="{{ $settings['rank_threshold_d'] }}"
                                            class="w-full bg-bg-deep border border-white/10 rounded px-3 py-2 text-xs text-white focus:border-system-blue outline-none">
                                    </div>
                                </div>
                                <p class="text-[8px] text-text-dim uppercase leading-tight mt-4 italic">Rank S is assigned manually via Leaderboard and ignores XP thresholds.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Network Status & Commit -->
                    <div class="space-y-6">
                        <div class="glass-panel p-6 rounded-2xl bg-gradient-to-br from-bg-glass to-system-gold/5">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Service_Uptime</h3>
                            
                            <div class="space-y-4">
                                <div class="flex justify-between items-center py-2 border-b border-white/5">
                                    <span class="text-[9px] uppercase font-bold text-text-dim">Telegram_Bot</span>
                                    <span class="text-[9px] font-bold text-green-500 uppercase">{{ $settings['telegram_bot_status'] }}</span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-white/5">
                                    <span class="text-[9px] uppercase font-bold text-text-dim">Mail_Relay</span>
                                    <span class="text-[9px] font-bold text-green-500 uppercase">{{ $settings['smtp_status'] }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- AI Protocol Card --}}
                        <div class="glass-panel p-6 rounded-2xl border-t-2 border-t-system-blue/50 bg-gradient-to-br from-bg-glass to-system-blue/5">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-system-blue mb-1 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-2M9 7h6"/></svg>
                                AI_Protocol
                            </h3>
                            <p class="text-[8px] text-text-dim uppercase tracking-widest mb-5 leading-relaxed">Google Gemini API integration. DB key overrides .env value.</p>

                            <div class="space-y-4">
                                {{-- API Key Input --}}
                                <div class="space-y-1">
                                    <label class="text-[10px] uppercase font-bold text-text-dim tracking-widest">Gemini_API_Key</label>
                                    <div class="relative" x-data="{ show: false }">
                                        <input :type="show ? 'text' : 'password'"
                                               name="gemini_api_key"
                                               value="{{ $settings['gemini_api_key'] }}"
                                               placeholder="AIza••••••••••••••••••••••••••••"
                                               autocomplete="off"
                                               class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 pr-12 text-sm text-white focus:border-system-blue outline-none transition-all font-mono tracking-wider placeholder:text-white/20">
                                        <button type="button" @click="show = !show"
                                                class="absolute right-3 top-1/2 -translate-y-1/2 text-text-dim hover:text-white transition-colors">
                                            <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                        </button>
                                    </div>
                                    <p class="text-[8px] text-text-dim leading-tight mt-1">Kosongkan untuk menggunakan nilai dari file <code class="text-system-blue">.env</code></p>
                                </div>

                                {{-- Model Input --}}
                                <div class="space-y-1">
                                    <label class="text-[10px] uppercase font-bold text-text-dim tracking-widest">Gemini_Model</label>
                                    <input type="text"
                                           name="gemini_model"
                                           value="{{ $settings['gemini_model'] }}"
                                           placeholder="gemini-2.5-flash"
                                           class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                                    <p class="text-[8px] text-text-dim leading-tight mt-1">Contoh: <span class="text-white/50">gemini-2.5-flash</span> / <span class="text-white/50">gemini-2.0-flash</span></p>
                                </div>

                                {{-- Status Indicator --}}
                                <div class="flex items-center gap-2 pt-2 border-t border-white/5">
                                    @if(!empty($settings['gemini_api_key']))
                                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse shadow-[0_0_6px_#22c55e]"></div>
                                        <span class="text-[9px] text-green-500 uppercase font-bold tracking-widest">Key_Active (DB Override)</span>
                                    @else
                                        <div class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></div>
                                        <span class="text-[9px] text-yellow-500 uppercase font-bold tracking-widest">Using .env Key</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Vending API Card --}}
                        <div class="glass-panel p-6 rounded-2xl border-t-2 border-t-system-gold/50 bg-gradient-to-br from-bg-glass to-system-gold/5">
                            <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-system-gold mb-1 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                Vending_API
                            </h3>
                            <p class="text-[8px] text-text-dim uppercase tracking-widest mb-5 leading-relaxed">IoT Vending Machine Integration Key</p>

                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <label class="text-[10px] uppercase font-bold text-text-dim tracking-widest">API_Key</label>
                                    <div class="relative" x-data="{ showVending: false }">
                                        <input :type="showVending ? 'text' : 'password'"
                                               name="vending_api_key"
                                               id="vending-api-key-input"
                                               value="{{ $settings['vending_api_key'] }}"
                                               placeholder="Masukkan API key untuk vending machine..."
                                               autocomplete="off"
                                               class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 pr-20 text-sm text-white focus:border-system-gold outline-none transition-all font-mono tracking-wider placeholder:text-white/20">
                                        <div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-1">
                                            {{-- Copy Key --}}
                                            <button type="button" onclick="copyToClipboard(document.getElementById('vending-api-key-input').value, this)"
                                                    class="p-1.5 text-text-dim hover:text-system-gold transition-colors" title="Copy Key">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                            </button>
                                            {{-- Toggle Visibility --}}
                                            <button type="button" @click="showVending = !showVending"
                                                    class="p-1.5 text-text-dim hover:text-white transition-colors">
                                                <svg x-show="!showVending" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                <svg x-show="showVending" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Status --}}
                                <div class="flex items-center gap-2 pt-2 border-t border-white/5">
                                    @if(!empty($settings['vending_api_key']))
                                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse shadow-[0_0_6px_#22c55e]"></div>
                                        <span class="text-[9px] text-green-500 uppercase font-bold tracking-widest">Vending_API Active</span>
                                    @else
                                        <div class="w-2 h-2 rounded-full bg-red-500"></div>
                                        <span class="text-[9px] text-red-500 uppercase font-bold tracking-widest">No Key Configured</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-white/5 rounded-2xl border border-white/10">
                            <p class="text-[10px] text-text-dim leading-relaxed italic text-center">
                                "Institutional integrity is maintained through absolute control of the mainframe DNA."
                            </p>
                        </div>
                    </div>
                </div>

                {{-- API Contract Documentation (Full Width, below grid) --}}
                <div class="mt-8">
                    <div onclick="toggleApiDocs()"
                            class="w-full flex items-center justify-between p-4 bg-white/5 rounded-xl border border-white/10 hover:border-system-gold/30 transition-all group cursor-pointer">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-system-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="text-xs font-heading font-bold uppercase tracking-widest text-white group-hover:text-system-gold transition-colors">API Contract Documentation</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="event.stopPropagation(); copyApiDocs()" class="px-3 py-1 bg-system-gold/10 border border-system-gold/30 rounded text-[9px] font-bold text-system-gold uppercase tracking-widest hover:bg-system-gold/20 transition-all">
                                Copy All Docs
                            </button>
                            <svg id="api-docs-icon" class="w-4 h-4 text-text-dim transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>

                    <div id="api-docs-container" class="hidden mt-4 glass-panel rounded-2xl border border-white/10 overflow-hidden transition-all">
                        <div class="p-6 space-y-6" id="api-docs-content">

                            {{-- Overview --}}
                            <div>
                                <h4 class="text-xs font-heading font-bold uppercase tracking-widest text-system-gold mb-3 flex items-center gap-2">
                                    <span class="w-1 h-4 bg-system-gold"></span> Overview
                                </h4>
                                <div class="bg-bg-deep p-4 rounded-lg border border-white/5 space-y-1">
                                    <p class="text-[10px] text-white font-mono">Base URL: <span class="text-system-blue">{{ url('/api/v1/vending') }}</span></p>
                                    <p class="text-[10px] text-white font-mono">Auth: Header <span class="text-system-gold">X-API-Key: YOUR_API_KEY</span></p>
                                    <p class="text-[10px] text-white font-mono">Format: <span class="text-green-400">JSON</span></p>
                                </div>
                            </div>

                            {{-- Endpoint 1: Health --}}
                            <div class="border-t border-white/5 pt-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-green-500/20 border border-green-500/30 rounded text-[9px] font-bold text-green-400 uppercase">GET</span>
                                    <code class="text-xs text-white font-mono">/api/v1/vending/health</code>
                                    <span class="text-[8px] text-text-dim uppercase ml-auto">No Auth</span>
                                </div>
                                <p class="text-[10px] text-text-dim mb-2">Cek status API apakah online.</p>
                                <div class="bg-bg-deep p-3 rounded-lg border border-white/5">
                                    <p class="text-[8px] text-text-dim uppercase mb-1">Response:</p>
                                    <pre class="text-[10px] text-green-400 font-mono leading-relaxed">{{ json_encode(['success' => true, 'status' => 'online', 'service' => 'Dagang Creative Vending API', 'version' => 'v1'], JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>

                            {{-- Endpoint 2: Get Intern --}}
                            <div class="border-t border-white/5 pt-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-green-500/20 border border-green-500/30 rounded text-[9px] font-bold text-green-400 uppercase">GET</span>
                                    <code class="text-xs text-white font-mono">/api/v1/vending/intern/{intern_code}</code>
                                </div>
                                <p class="text-[10px] text-text-dim mb-2">Mendapatkan profil intern beserta XP, rank, dan saldo wallet. Bisa pakai <code class="text-system-blue">intern_code</code> atau <code class="text-system-blue">qr_code</code>. <span class="text-system-gold block mt-1">NB: Saldo (balance) diambil/dikonversi langsung dari jumlah XP mahasiswa.</span></p>
                                <div class="bg-bg-deep p-3 rounded-lg border border-white/5">
                                    <p class="text-[8px] text-text-dim uppercase mb-1">Response:</p>
                                    <pre class="text-[10px] text-green-400 font-mono leading-relaxed whitespace-pre-wrap">{{ json_encode(['success' => true, 'data' => ['intern_code' => 'DC-001', 'full_name' => 'John Doe', 'photo_url' => url('/storage/photos/john.jpg'), 'batch' => 'Batch 5', 'rank' => 'B', 'total_xp' => 1250, 'status' => 'active', 'wallet' => ['personal_balance' => 150000, 'farewell_balance' => 50000]]], JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>

                            {{-- Endpoint 3: Get Wallet --}}
                            <div class="border-t border-white/5 pt-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-green-500/20 border border-green-500/30 rounded text-[9px] font-bold text-green-400 uppercase">GET</span>
                                    <code class="text-xs text-white font-mono">/api/v1/vending/intern/{intern_code}/wallet</code>
                                </div>
                                <p class="text-[10px] text-text-dim mb-2">Detail semua wallet yang dimiliki intern (personal, farewell, dll).</p>
                            </div>

                            {{-- Endpoint 4: Purchase --}}
                            <div class="border-t border-white/5 pt-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-yellow-500/20 border border-yellow-500/30 rounded text-[9px] font-bold text-yellow-400 uppercase">POST</span>
                                    <code class="text-xs text-white font-mono">/api/v1/vending/intern/{intern_code}/purchase</code>
                                </div>
                                <p class="text-[10px] text-text-dim mb-2">Mengurangi saldo wallet untuk pembelian via vending machine <span class="text-system-gold">(Saldo didapatkan dari konversi XP mahasiswa)</span>.</p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div class="bg-bg-deep p-3 rounded-lg border border-white/5">
                                        <p class="text-[8px] text-text-dim uppercase mb-1">Request Body:</p>
                                        <pre class="text-[10px] text-system-blue font-mono leading-relaxed">{{ json_encode(['amount' => 5000, 'item_name' => 'Kopi Susu', 'machine_id' => 'VM-001'], JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                    <div class="bg-bg-deep p-3 rounded-lg border border-white/5">
                                        <p class="text-[8px] text-text-dim uppercase mb-1">Response (success):</p>
                                        <pre class="text-[10px] text-green-400 font-mono leading-relaxed whitespace-pre-wrap">{{ json_encode(['success' => true, 'message' => 'Purchase successful.', 'data' => ['transaction_id' => 42, 'amount_charged' => 5000, 'item_name' => 'Kopi Susu', 'remaining_balance' => 145000]], JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                </div>
                                <div class="mt-2 bg-bg-deep p-3 rounded-lg border border-system-danger/20">
                                    <p class="text-[8px] text-system-danger uppercase mb-1">Error: Insufficient Balance (400)</p>
                                    <pre class="text-[10px] text-system-danger/80 font-mono leading-relaxed">{{ json_encode(['success' => false, 'error' => 'Insufficient balance.', 'data' => ['current_balance' => 3000, 'required' => 5000, 'shortfall' => 2000]], JSON_PRETTY_PRINT) }}</pre>
                                </div>
                            </div>

                            {{-- Endpoint 5: Transactions --}}
                            <div class="border-t border-white/5 pt-4">
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 bg-green-500/20 border border-green-500/30 rounded text-[9px] font-bold text-green-400 uppercase">GET</span>
                                    <code class="text-xs text-white font-mono">/api/v1/vending/intern/{intern_code}/transactions</code>
                                </div>
                                <p class="text-[10px] text-text-dim mb-2">20 transaksi vending terakhir untuk intern tersebut.</p>
                            </div>

                            {{-- Error Codes --}}
                            <div class="border-t border-white/5 pt-4">
                                <h4 class="text-xs font-heading font-bold uppercase tracking-widest text-system-gold mb-3 flex items-center gap-2">
                                    <span class="w-1 h-4 bg-system-gold"></span> HTTP Status Codes
                                </h4>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                    <div class="p-2 bg-green-500/10 border border-green-500/20 rounded text-center">
                                        <span class="text-xs font-bold text-green-400">200</span>
                                        <p class="text-[8px] text-text-dim mt-0.5">Success</p>
                                    </div>
                                    <div class="p-2 bg-yellow-500/10 border border-yellow-500/20 rounded text-center">
                                        <span class="text-xs font-bold text-yellow-400">400</span>
                                        <p class="text-[8px] text-text-dim mt-0.5">Bad Request</p>
                                    </div>
                                    <div class="p-2 bg-red-500/10 border border-red-500/20 rounded text-center">
                                        <span class="text-xs font-bold text-red-400">401</span>
                                        <p class="text-[8px] text-text-dim mt-0.5">Unauthorized</p>
                                    </div>
                                    <div class="p-2 bg-red-500/10 border border-red-500/20 rounded text-center">
                                        <span class="text-xs font-bold text-red-400">404</span>
                                        <p class="text-[8px] text-text-dim mt-0.5">Not Found</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: Attendance Rules -->
            <div id="content-attendance" class="tab-content hidden">
                @if($rule)
                <div class="max-w-4xl mx-auto">
                    <div class="glass-panel p-8 rounded-2xl">
                        <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6 flex items-center gap-2">
                            <svg class="w-4 h-4 text-system-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Work_Schedule
                        </h3>
                        
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Shift_Start</label>
                                    <input type="time" name="work_start_time" value="{{ \Carbon\Carbon::parse($rule->work_start_time)->format('H:i') }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Shift_End</label>
                                    <input type="time" name="work_end_time" value="{{ \Carbon\Carbon::parse($rule->work_end_time)->format('H:i') }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-white/5">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-yellow-500 uppercase tracking-widest">Break_Start</label>
                                    <input type="time" name="break_start_time" value="{{ \Carbon\Carbon::parse($rule->break_start_time)->format('H:i') }}" required
                                        class="w-full bg-bg-deep border border-yellow-500/20 rounded-lg px-4 py-3 text-sm text-white focus:border-yellow-500 outline-none transition-all focus:shadow-[0_0_10px_rgba(234,179,8,0.2)]">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-yellow-500 uppercase tracking-widest">Break_End</label>
                                    <input type="time" name="break_end_time" value="{{ \Carbon\Carbon::parse($rule->break_end_time)->format('H:i') }}" required
                                        class="w-full bg-bg-deep border border-yellow-500/20 rounded-lg px-4 py-3 text-sm text-white focus:border-yellow-500 outline-none transition-all focus:shadow-[0_0_10px_rgba(234,179,8,0.2)]">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Min_Work (min)</label>
                                    <input type="number" name="min_work_minutes" value="{{ $rule->min_work_minutes }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Late_Tolerance</label>
                                    <input type="number" name="late_tolerance_minutes" value="{{ $rule->late_tolerance_minutes }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Early_Leave</label>
                                    <input type="number" name="early_leave_tolerance_minutes" value="{{ $rule->early_leave_tolerance_minutes }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                            </div>

                            <div class="pt-4 border-t border-white/5">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-orange-500 uppercase tracking-widest">Max_Overtime_Limit (Minutes)</label>
                                    <input type="number" name="max_overtime_minutes" value="{{ $rule->max_overtime_minutes }}" required
                                        class="w-full bg-bg-deep border border-orange-500/20 rounded-lg px-4 py-3 text-sm text-white focus:border-orange-500 outline-none transition-all focus:shadow-[0_0_10px_rgba(249,115,22,0.2)]"
                                        placeholder="Default: 240 (4 hours)">
                                    <p class="text-[9px] text-text-dim italic uppercase tracking-tighter opacity-50">Sistem akan melakukan AUTO-STOP jika magang melewati batas waktu ini demi keamanan koin.</p>
                                </div>
                            </div>

                            <div class="space-y-4 pt-4 border-t border-white/5">
                                <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Active_Work_Days</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                                    @php
                                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                        $activeDays = $rule->work_days ?? ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                                    @endphp
                                    @foreach($days as $day)
                                        <label class="flex items-center gap-2 cursor-pointer group">
                                            <input type="checkbox" name="work_days[]" value="{{ $day }}" 
                                                {{ in_array($day, $activeDays) ? 'checked' : '' }}
                                                class="w-4 h-4 rounded border-white/10 bg-bg-deep text-system-gold focus:ring-system-gold focus:ring-offset-0 transition-all">
                                            <span class="text-[10px] uppercase font-bold text-text-dim group-hover:text-white transition-colors">{{ substr($day, 0, 3) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <h3 class="text-[10px] font-bold text-white uppercase tracking-widest mt-8 border-l-2 border-system-gold pl-2">XP_Configuration</h3>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Check_In_XP</label>
                                    <input type="number" name="checkin_xp" value="{{ $rule->checkin_xp ?? 5 }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Base_Checkout_XP</label>
                                    <input type="number" name="checkout_xp" value="{{ $rule->checkout_xp ?? 0 }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Checkout_Multiplier</label>
                                    <input type="number" step="0.1" name="checkout_xp_multiplier" value="{{ $rule->checkout_xp_multiplier ?? 2.0 }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>

                                <!-- Overtime Bonus XP -->
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-purple-500 uppercase tracking-widest">Overtime_Extra_XP</label>
                                    <input type="number" name="overtime_xp" value="{{ $rule->overtime_xp ?? 8 }}" required
                                        class="w-full bg-bg-deep border border-purple-500/30 rounded-lg px-4 py-3 text-sm text-white focus:border-purple-500 outline-none transition-all hover:shadow-[0_0_10px_#a855f7]">
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Penalty_XP (Negative)</label>
                                    <input type="number" name="penalty_xp" value="{{ $rule->penalty_xp ?? -5 }}" required
                                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                                </div>
                            </div>

                            <!-- Geofence Parameters Removed per User Request -->
                        </div>
                    </div>
                </div>
                @else
                <div class="text-center py-12">
                    <p class="text-sm text-text-dim">No attendance rules configured. Please contact system administrator.</p>
                </div>
                @endif
            </div>
        </div>

    </form>

    <!-- TAB 3: Holidays (Outside Main Form to avoid nesting) -->
    <div id="content-holidays" class="tab-content hidden">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6 flex items-center gap-2">
                    <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Holiday_Calendar
                </h3>

                <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                    @forelse($holidays as $holiday)
                        <div class="flex items-center justify-between p-4 bg-white/5 rounded-xl border border-white/5 group">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-white uppercase">{{ $holiday->name }}</span>
                                <span class="text-[10px] text-text-dim font-mono">{{ $holiday->date->format('d F Y') }}</span>
                            </div>
                            <form action="{{ route('admin.settings.holidays.destroy', $holiday->id) }}" method="POST" onsubmit="return confirm('DANGER: This will restore normal attendance for this date. Proceed?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-text-dim hover:text-system-danger transition-colors opacity-0 group-hover:opacity-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-text-dim italic uppercase">No_Holidays_Configured</p>
                    @endforelse
                </div>

                <div class="mt-6 pt-6 border-t border-white/10">
                    <h4 class="text-[10px] font-bold text-text-dim uppercase mb-4">Add_New_Holiday</h4>
                    <form action="{{ route('admin.settings.holidays') }}" method="POST" class="flex flex-col md:flex-row gap-4">
                        @csrf
                        <div class="flex-1 space-y-2 sm:space-y-0 sm:flex sm:gap-4 border-b border-transparent">
                            <input type="text" name="name" required placeholder="Event Name (e.g. Eid al-Fitr)"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 md:py-2 text-xs text-white focus:border-secondary outline-none transition-all">
                            <input type="date" name="date" required
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 md:py-2 text-xs text-white focus:border-secondary outline-none transition-all">
                        </div>
                        <div class="flex items-end justify-end md:justify-start">
                            <button type="submit" class="w-full md:w-auto px-6 py-3 md:py-2 bg-secondary text-[10px] font-bold text-white uppercase tracking-widest rounded-lg hover:shadow-[0_0_15px_#9D00FF] transition-all">
                                Add
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Button (Always at the bottom) -->
    <div class="mt-8 flex justify-center relative z-10 w-full">
        <button type="submit" form="mainframeForm" class="px-10 py-4 bg-system-gold text-bg-deep font-heading font-black text-xs uppercase tracking-[0.2em] rounded-lg shadow-[0_10px_20px_rgba(255,215,0,0.2)] hover:shadow-[0_15px_30px_rgba(255,215,0,0.4)] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 flex items-center justify-center pl-[1.2rem]">
            EXECUTE_OVERRIDE
        </button>
    </div>
</div>

<script>
function switchTab(tabName) {
    // Hide all tab content
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
        content.classList.remove('active');
    });
    
    // Remove active state from all tab buttons
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('active', 'border-system-gold', 'text-white');
        button.classList.add('border-transparent', 'text-text-dim');
    });
    
    // Show selected tab content
    const selectedContent = document.getElementById(`content-${tabName}`);
    selectedContent.classList.remove('hidden');
    selectedContent.classList.add('active');
    
    // Activate selected tab button
    const selectedButton = document.getElementById(`tab-${tabName}`);
    selectedButton.classList.remove('border-transparent', 'text-text-dim');
    selectedButton.classList.add('active', 'border-system-gold', 'text-white');
    
    // Update hidden input for form submission
    const activeTabInput = document.getElementById('active_tab');
    if (activeTabInput) {
        activeTabInput.value = tabName;
    }
}

// Initialize tabs on page load
document.addEventListener('DOMContentLoaded', function() {
    // switchTab('system'); // Keep default or let server decide? Defaulting to system
    // Check if there are errors or success messages to potentially switch tab?
    // For now, let's just default to 'attendance' if the user was editing attendance
    if(window.location.hash === '#attendance') {
        switchTab('attendance');
    } else {
        switchTab('system'); // Default
    }
});

// Copy to clipboard helper
function copyToClipboard(text, btn) {
    if (!text) return;
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
        setTimeout(() => { btn.innerHTML = orig; }, 1500);
    });
}

// Toggle API Docs visibility
function toggleApiDocs() {
    const container = document.getElementById('api-docs-container');
    const icon = document.getElementById('api-docs-icon');
    
    if (container.classList.contains('hidden')) {
        container.classList.remove('hidden');
        icon.classList.add('rotate-180');
    } else {
        container.classList.add('hidden');
        icon.classList.remove('rotate-180');
    }
}

// Copy full API documentation as plain text
function copyApiDocs() {
    const baseUrl = @json(url('/api/v1/vending'));
    const docs = `=== DAGANG CREATIVE VENDING API v1 ===
Base URL: ${baseUrl}
Auth: Header X-API-Key: YOUR_API_KEY
Format: JSON

─────────────────────────────────────
1. GET /api/v1/vending/health
   [No Auth Required]
   Cek status API.

   Response:
   { "success": true, "status": "online", "service": "Dagang Creative Vending API", "version": "v1" }

─────────────────────────────────────
2. GET /api/v1/vending/intern/{intern_code}
   Mendapatkan profil intern + XP + rank + wallet.
   Bisa pakai intern_code atau qr_code.
   *Note: Saldo balance secara otomatis mengambil dari jumlah total XP mahasiswa.

   Response:
   {
     "success": true,
     "data": {
       "intern_code": "DC-001",
       "full_name": "John Doe",
       "photo_url": "https://example.com/storage/photos/john.jpg",
       "batch": "Batch 5",
       "rank": "B",
       "total_xp": 1250,
       "status": "active",
       "wallet": { "personal_balance": 150000, "farewell_balance": 50000 }
     }
   }

─────────────────────────────────────
3. GET /api/v1/vending/intern/{intern_code}/wallet
   Detail semua wallet (personal, farewell, dll).

─────────────────────────────────────
4. POST /api/v1/vending/intern/{intern_code}/purchase
   Deduct saldo wallet personal.

   Request Body:
   { "amount": 5000, "item_name": "Kopi Susu", "machine_id": "VM-001" }

   Response (success):
   {
     "success": true,
     "message": "Purchase successful.",
     "data": {
       "transaction_id": 42,
       "amount_charged": 5000,
       "item_name": "Kopi Susu",
       "remaining_balance": 145000
     }
   }

   Response (error 400):
   { "success": false, "error": "Insufficient balance.", "data": { "current_balance": 3000, "required": 5000, "shortfall": 2000 } }

─────────────────────────────────────
5. GET /api/v1/vending/intern/{intern_code}/transactions
   20 transaksi vending terakhir.

─────────────────────────────────────
HTTP Status Codes:
  200 = Success
  400 = Bad Request (validation / balance)
  401 = Unauthorized (invalid API key)
  403 = Forbidden (intern not active)
  404 = Not Found
  500 = Server Error
  503 = API key not configured
`;

    navigator.clipboard.writeText(docs).then(() => {
        alert('API documentation copied to clipboard!');
    });
}
</script>

<style>
.tab-button {
    border-bottom-color: transparent;
}
.tab-button.active {
    border-bottom-color: #FFD700;
    color: white;
}
.tab-button:not(.active) {
    color: rgba(255, 255, 255, 0.4);
}
.tab-button:not(.active):hover {
    color: rgba(255, 255, 255, 0.7);
}
</style>
@endsection
