@extends('layouts.app')

@section('title', 'System AI — Neural Link')

@push('styles')
<style>
    /* Message bubbles */
    .msg-user {
        background: rgba(0, 168, 255, 0.1);
        border: 1px solid rgba(0, 168, 255, 0.25);
        border-radius: 20px 20px 4px 20px;
        box-shadow: 0 4px 20px -2px rgba(0, 168, 255, 0.15);
        position: relative;
    }
    .msg-user::after {
        content: '';
        position: absolute;
        bottom: -1px; right: -1px;
        width: 15px; height: 15px;
        border-bottom: 2px solid #00A8FF;
        border-right: 2px solid #00A8FF;
        border-bottom-right-radius: 4px;
        opacity: 0.5;
    }
    
    .msg-ai {
        background: rgba(15, 23, 42, 0.85); /* Dark blue with 85% opacity */
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-left: 3px solid #00A8FF;
        border-radius: 12px 12px 12px 4px;
        backdrop-filter: blur(12px);
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.5);
    }

    /* Thinking Animation */
    .thinking-box {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 12px 18px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(56, 189, 248, 0.2);
        border-radius: 12px 12px 12px 4px;
        position: relative;
        overflow: hidden;
    }
    .thinking-box::before {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 50%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(56, 189, 248, 0.1), transparent);
        animation: scan-thinking 1.5s infinite linear;
    }
    @keyframes scan-thinking {
        0% { left: -50%; }
        100% { left: 150%; }
    }
    
    .wave-dot {
        width: 6px;
        height: 6px;
        background-color: #38bdf8;
        border-radius: 50%;
        display: inline-block;
        animation: typing-wave 1.2s infinite ease-in-out;
        box-shadow: 0 0 8px rgba(56, 189, 248, 0.6);
    }
    .wave-dot:nth-child(1) { animation-delay: -0.4s; }
    .wave-dot:nth-child(2) { animation-delay: -0.2s; }
    .wave-dot:nth-child(3) { animation-delay: 0s; }
    
    @keyframes typing-wave {
        0%, 100% { transform: translateY(0); opacity: 0.4; }
        50% { transform: translateY(-4px); opacity: 1; box-shadow: 0 0 12px rgba(56, 189, 248, 1); }
    }

    /* Message appear */
    @keyframes msg-appear {
        from { opacity: 0; transform: translateY(8px) scale(0.98); filter: blur(4px); }
        to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }
    .msg-appear { animation: msg-appear 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

    /* Sci-fi scanning glow for AI messages */
    @keyframes sci-fi-glow {
        0% { box-shadow: 0 4px 20px -2px rgba(0, 168, 255, 0.1), inset 0 0 0 rgba(0, 168, 255, 0); border-left-color: #00A8FF; }
        50% { box-shadow: 0 4px 25px 2px rgba(0, 168, 255, 0.3), inset 2px 0 10px rgba(0, 168, 255, 0.2); border-left-color: #38bdf8; }
        100% { box-shadow: 0 4px 20px -2px rgba(0, 168, 255, 0.1), inset 0 0 0 rgba(0, 168, 255, 0); border-left-color: #00A8FF; }
    }
    .msg-ai.typing {
        animation: sci-fi-glow 2s ease-in-out infinite;
    }

    /* Scan line on header */
    .neural-header::after {
        content: '';
        position: absolute;
        left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00A8FF, transparent);
        animation: neural-scan 3s linear infinite;
        bottom: 0;
    }
    @keyframes neural-scan {
        0%   { transform: translateX(-100%); opacity: 0; }
        20%  { opacity: 1; }
        80%  { opacity: 1; }
        100% { transform: translateX(100%); opacity: 0; }
    }

    /* Conversation item hover */
    .conv-item {
        transition: all 0.2s ease;
        border-left: 2px solid transparent;
    }
    .conv-item:hover, .conv-item.active {
        background: rgba(0, 168, 255, 0.08);
        border-left-color: #00A8FF;
    }

    /* Scrollbar styling */
    .chat-messages-area, .sidebar-list {
        scrollbar-width: thin;
        scrollbar-color: rgba(0,168,255,0.3) transparent;
    }
    .chat-messages-area::-webkit-scrollbar,
    .sidebar-list::-webkit-scrollbar { width: 4px; }
    .chat-messages-area::-webkit-scrollbar-track,
    .sidebar-list::-webkit-scrollbar-track { background: transparent; }
    .chat-messages-area::-webkit-scrollbar-thumb,
    .sidebar-list::-webkit-scrollbar-thumb {
        background: rgba(0,168,255,0.3);
        border-radius: 2px;
    }

    .ai-content {
        word-break: break-word;
        overflow-wrap: break-word;
    }

    /* Code blocks in AI responses */
    .ai-content pre {
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 14px 16px;
        overflow-x: auto;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 12.5px;
        line-height: 1.6;
        color: #a5b4fc;
        margin: 0;
        box-shadow: none;
    }
    .ai-content code:not(pre code) {
        background: rgba(0, 168, 255, 0.15);
        border: 1px solid rgba(0, 168, 255, 0.3);
        border-radius: 4px;
        padding: 2px 6px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 12px;
        color: #38bdf8;
    }
    .ai-content strong { color: #fff; font-weight: 600; }
    .ai-content ul {
        list-style-type: disc;
        padding-left: 20px;
        margin: 8px 0;
        color: rgba(255,255,255,0.85);
    }
    .ai-content ol {
        list-style-type: decimal;
        padding-left: 20px;
        margin: 8px 0;
        color: rgba(255,255,255,0.85);
    }
    .ai-content li { margin: 4px 0; line-height: 1.5; }
    .ai-content p { margin: 10px 0; line-height: 1.6; color: rgba(255,255,255,0.85); font-size: 14px; }
    
    /* Quote blocks in AI */
    .ai-content blockquote {
        border-left: 3px solid #00A8FF;
        padding-left: 12px;
        margin: 12px 0;
        color: rgba(255, 255, 255, 0.6);
        font-style: italic;
    }
    
    /* Table styling for AI */
    .ai-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 12px 0;
        font-size: 13px;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 6px;
        overflow: hidden;
    }
    .ai-content th, .ai-content td {
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 8px 12px;
        text-align: left;
    }
    .ai-content th { background: rgba(0, 168, 255, 0.15); color: #38bdf8; }

    /* Mobile sidebar */
    @media (max-width: 768px) {
        .chat-page-wrapper { height: calc(100vh - 64px - 64px); }
        .chat-sidebar {
            z-index: 30;
        }
        .chat-sidebar.open { transform: translateX(0); }
    }

    /* Input textarea auto-grow */
    .chat-input { resize: none; min-height: 44px; max-height: 120px; }

    /* Welcome screen */
    .welcome-glow {
        filter: drop-shadow(0 0 20px rgba(0, 168, 255, 0.4));
    }
    .suggestion-chip {
        transition: all 0.2s ease;
        border: 1px solid rgba(0, 168, 255, 0.25);
        background: rgba(0, 168, 255, 0.05);
    }
    .suggestion-chip:hover {
        border-color: rgba(0, 168, 255, 0.6);
        background: rgba(0, 168, 255, 0.12);
        transform: translateY(-1px);
    }

    /* Input border states */
    .input-bar-focused {
        border-color: rgba(0, 168, 255, 0.5) !important;
        box-shadow: 0 0 20px rgba(0, 168, 255, 0.1);
    }
    .input-bar-normal {
        border-color: rgba(255,255,255,0.1);
    }

    /* Send button states */
    .send-btn-active {
        background: #00A8FF;
        color: #050914;
        box-shadow: 0 0 15px rgba(0, 168, 255, 0.4);
        cursor: pointer;
    }
    .send-btn-active:hover {
        background: #33BBFF;
        box-shadow: 0 0 25px rgba(0, 168, 255, 0.6);
    }
    .send-btn-disabled {
        background: rgba(255,255,255,0.05);
        color: rgba(255,255,255,0.2);
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div
    class="flex h-[calc(100vh-80px)] md:h-[calc(100vh-100px)] w-full overflow-hidden bg-[#050914] relative -mx-4 md:mx-0 md:rounded-xl md:border md:border-blue-500/20 md:shadow-[0_0_30px_rgba(0,0,0,0.5)]"
    x-data="chatApp"
    data-conversations="{{ $conversations->values()->toJson() }}"
    data-send-url="{{ route('intern.ai_chat.send') }}"
    data-usage-used="{{ $usage->request_count }}"
    data-usage-limit="{{ 20 }}"
>

    {{-- ═══════════════════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════════════════ --}}
    <aside :class="sidebarOpen ? 'w-[280px] shrink-0 bg-[#050914] border-r border-blue-500/15 flex flex-col overflow-hidden transition-transform duration-300 z-30 md:relative absolute inset-y-0 left-0 translate-x-0 shadow-2xl' : 'w-[280px] shrink-0 bg-[#050914] border-r border-blue-500/15 flex flex-col overflow-hidden transition-transform duration-300 z-30 md:relative absolute inset-y-0 left-0 -translate-x-full md:translate-x-0'">

        {{-- Sidebar Header --}}
        <div class="p-4 border-b border-white/5 flex-shrink-0 border-r border-blue-500/20 bg-[#050914]">
            <div class="flex items-center gap-3 mb-4">
                <div class="relative w-8 h-8 rounded-full bg-blue-500/10 border border-blue-500/30 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('assets/img/Chibi.png') }}" alt="Dagang AI" class="w-full h-full object-cover">
                </div>
                <div>
                    <h2 class="text-white font-heading font-bold uppercase tracking-widest text-sm">Dagang AI</h2>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-[9px] text-green-400 font-mono uppercase tracking-widest">Online</span>
                    </div>
                </div>
            </div>

            {{-- New Conversation Button --}}
            <button
                @click="startNewChat()"
                class="w-full flex items-center gap-2 px-3 py-2.5 rounded-lg border border-blue-500/40 bg-blue-500/5 hover:bg-blue-500/15 hover:border-blue-400/70 transition-all text-blue-400 text-xs font-heading uppercase tracking-widest group"
            >
                <svg class="w-4 h-4 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>New Conversation</span>
            </button>
        </div>

        {{-- Conversations List --}}
        <div class="sidebar-list flex-1 overflow-y-auto py-2 flex flex-col relative">
            <div class="px-4 pb-2 pt-1 sticky top-0 bg-[#050914]/95 backdrop-blur z-10 flex items-center justify-between border-b border-white/5 mb-1" x-show="conversations.length > 0">
                <span class="text-white/40 font-mono text-[10px] tracking-widest uppercase">Archived Links</span>
                <span class="text-white/20 font-mono text-[10px]" x-text="conversations.length"></span>
            </div>

            <template x-if="conversations.length === 0">
                <div class="px-4 py-8 text-center">
                    <div class="w-10 h-10 mx-auto mb-3 rounded-full bg-white/5 flex items-center justify-center">
                        <svg class="w-5 h-5 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <p class="text-white/20 text-xs font-mono">No conversations yet.<br>Start your first neural link.</p>
                </div>
            </template>

            <template x-for="conv in conversations" :key="conv.id">
                <div
                    @click="loadConversation(conv.id)"
                    :class="activeConversation && activeConversation.id === conv.id ? 'conv-item px-4 py-3 cursor-pointer group relative bg-blue-500/10 border-l-2 border-blue-500' : 'conv-item px-4 py-3 cursor-pointer group relative hover:bg-white/5 border-l-2 border-transparent hover:border-white/20 transition-all'"
                >
                    <div class="flex items-start gap-2.5">
                        <svg class="w-3.5 h-3.5 text-blue-400/50 mt-0.5 flex-shrink-0 group-hover:text-blue-400/80 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <p class="text-white/75 text-xs leading-tight truncate group-hover:text-white transition-colors" x-text="conv.title"></p>
                            <p class="text-white/25 font-mono mt-0.5" style="font-size:10px" x-text="formatDate(conv.updated_at || conv.created_at)"></p>
                        </div>
                        {{-- Delete button --}}
                        <button
                            @click.stop="deleteConversation(conv.id)"
                            class="opacity-0 group-hover:opacity-100 transition-opacity p-0.5 rounded hover:text-red-400 text-white/30"
                        >
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Sidebar Footer — Usage Indicator --}}
        <div class="p-3 border-t border-white/5 flex-shrink-0 space-y-2">
            {{-- Daily usage bar --}}
            <div>
                <div class="flex justify-between items-center mb-1">
                    <span class="font-mono text-white/30" style="font-size:9px">DAILY REQUESTS</span>
                    <span class="font-mono" style="font-size:9px"
                        :class="usageUsed >= usageLimit ? 'text-red-400' : usageUsed >= usageLimit * 0.8 ? 'text-yellow-400' : 'text-blue-400'"
                        x-text="usageUsed + '/' + usageLimit"
                    ></span>
                </div>
                <div class="h-1 rounded-full bg-white/5 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500"
                        :style="'width:' + Math.min(100, (usageUsed / usageLimit) * 100) + '%'"
                        :class="usageUsed >= usageLimit ? 'bg-red-500' : usageUsed >= usageLimit * 0.8 ? 'bg-yellow-400' : 'bg-blue-400'"
                    ></div>
                </div>
                <p class="text-white/20 font-mono mt-1" style="font-size:9px"
                    x-show="usageUsed >= usageLimit">
                    Limit habis. Reset besok pagi.
                </p>
            </div>
            <div class="text-center tracking-widest text-white/10 font-mono" style="font-size:9px">
                SYSTEM_AI_v2.0 // DAGANG_CREATIVE_HQ
            </div>
        </div>
    </aside>

    {{-- ═══════════════════════════════════════════════════
         MAIN CHAT AREA
    ═══════════════════════════════════════════════════ --}}
    <main class="flex-1 flex flex-col min-w-0 relative overflow-hidden">

        {{-- Chat Header --}}
        <div class="relative flex-shrink-0 px-5 py-4 border-b border-white/5 bg-gray-950/90 backdrop-blur-xl flex items-center justify-between z-10">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="md:hidden text-white/70 hover:text-white p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl overflow-hidden border border-blue-500/40 bg-[#00A8FF]/10 shadow-[0_0_15px_rgba(0,168,255,0.2)] flex items-center justify-center">
                        <img src="{{ asset('assets/img/Chibi.png') }}" alt="Dagang AI" class="w-full h-full object-cover" style="transform:scale(0.8)">
                    </div>
                    <div class="flex flex-col">
                        <h3 class="text-white font-heading font-bold md:text-lg uppercase tracking-widest" x-text="activeConversation ? activeConversation.title : 'Dagang AI'"></h3>
                        <span x-show="activeConversation" class="px-2 py-0.5 rounded text-[10px] uppercase font-bold tracking-widest bg-blue-500/10 text-blue-400 border border-blue-500/20 shadow-[0_0_10px_rgba(0,168,255,0.2)]">Active</span>
                    </div>
                </div>
            </div>

            {{-- Status --}}
            <div class="flex items-center gap-3 flex-shrink-0">
                <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-green-500/5 border border-green-500/20 shadow-[0_0_15px_rgba(34,197,94,0.1)]">
                    <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse" style="box-shadow: 0 0 8px #22c55e"></div>
                    <span class="text-green-400 font-mono font-semibold uppercase tracking-widest text-[10px] md:text-xs">Synchronized</span>
                </div>
            </div>
            
            {{-- Neural scan line --}}
            <div class="absolute bottom-0 left-0 h-[2px] w-full bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-50" style="animation: neural-scan 3s linear infinite;"></div>
        </div>

        {{-- ─── MESSAGES AREA ─── --}}
        <div
            class="chat-messages-area flex-1 overflow-y-auto px-4 py-6"
            x-ref="messagesArea"
        >

            {{-- Welcome Screen --}}
            <template x-if="!activeConversation">
                <div class="flex flex-col items-center justify-center h-full text-center px-4 pt-20">
                    <div class="relative mb-6">
                        <div class="absolute inset-0 rounded-full bg-blue-500/10 blur-3xl" style="transform:scale(1.5)"></div>
                        <img src="{{ asset('assets/img/Chibi.png') }}"
                             alt="Dagang AI"
                             class="relative w-32 h-32 object-contain welcome-glow animate-float">
                    </div>

                    <h2 class="text-white font-heading text-xl uppercase tracking-widest mb-1">Dagang AI</h2>
                    <p class="text-blue-400/70 text-xs font-mono mb-1">[ HUNTER MANAGEMENT SYSTEM ]</p>
                    <p class="text-white/40 text-sm max-w-sm mb-8 leading-relaxed">
                        Selamat datang, Hunter. Aku adalah Dagang AI yang akan membantumu dalam perjalanan magang ini. Apa yang bisa aku bantu hari ini?
                    </p>

                    {{-- Quick suggestions --}}
                    <div class="grid grid-cols-2 gap-2 max-w-lg w-full">
                        @foreach(['Cara submit logbook?', 'Jelaskan rank system', 'Tips coding produktif', 'Cara dapat XP lebih banyak?', 'Bagaimana sistem quest bekerja?', 'Motivasi untuk hari ini'] as $suggestion)
                        <button
                            @click="sendSuggestion('{{ $suggestion }}')"
                            class="suggestion-chip px-3 py-2.5 rounded-lg text-xs text-white/60 hover:text-white text-left transition-all font-mono"
                        >
                            <span class="text-blue-400/50 mr-1">›</span> {{ $suggestion }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </template>

            {{-- Messages --}}
            <template x-if="activeConversation">
                <div class="space-y-8 max-w-[850px] mx-auto pb-6">
                    <template x-for="(msg, idx) in messages" :key="msg.id || idx">
                        <div :class="msg.role === 'user' ? 'msg-appear flex gap-4 flex-row-reverse' : 'msg-appear flex gap-4 flex-row'">

                            {{-- AI Avatar --}}
                            <template x-if="msg.role === 'model'">
                                <div class="w-10 h-10 rounded-xl overflow-hidden border border-blue-500/40 bg-gray-900 shadow-[0_0_15px_rgba(0,168,255,0.2)] flex items-center justify-center flex-shrink-0 relative">
                                    <div class="absolute inset-0 bg-blue-500/10"></div>
                                    <img src="{{ asset('assets/img/Chibi.png') }}" alt="Dagang AI" class="w-full h-full object-cover z-10" style="transform:scale(0.8)">
                                    <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-gray-900 z-20"></div>
                                </div>
                            </template>

                            {{-- User Avatar --}}
                            <template x-if="msg.role === 'user'">
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 border border-indigo-400/50 shadow-[0_0_15px_rgba(99,102,241,0.2)] flex items-center justify-center flex-shrink-0 relative">
                                    <div class="absolute inset-0 bg-white/5 rounded-xl"></div>
                                    <svg class="w-5 h-5 text-white z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                            </template>

                            {{-- Bubble --}}
                            <div class="max-w-[75%] lg:max-w-[70%] flex flex-col gap-1 mt-1">
                                <div :class="msg.role === 'user' ? 'msg-user px-5 py-4 text-[14px] md:text-[15px] text-white/95 leading-relaxed tracking-wide font-sans' : ('msg-ai px-5 py-4 text-[14px] md:text-[15px] text-white/95 leading-relaxed tracking-wide font-sans ' + (msg.isTyping ? 'typing' : ''))">
                                    <template x-if="msg.role === 'user'">
                                        <span x-html="msg.content.replace(/\n/g, '<br>')"></span>
                                    </template>
                                    <template x-if="msg.role === 'model'">
                                        <div class="ai-content" x-html="renderMarkdown(msg.content, msg.isTyping)"></div>
                                    </template>
                                </div>
                                <span class="text-white/30 font-mono px-2 tracking-widest uppercase mt-1" style="font-size: 10px;" x-text="formatTime(msg.created_at) + (msg.role === 'model' ? ' // SYSTEM GENERATED' : ' // HUNTER DATA')"></span>
                            </div>
                        </div>
                    </template>

                    {{-- Typing indicator --}}
                    <template x-if="isLoading">
                        <div class="flex gap-4 items-start msg-appear mt-4">
                            <div class="w-10 h-10 rounded-xl overflow-hidden border border-blue-500/40 bg-gray-900 shadow-[0_0_15px_rgba(0,168,255,0.2)] flex items-center justify-center flex-shrink-0 relative">
                                <div class="absolute inset-0 bg-blue-500/10"></div>
                                <img src="{{ asset('assets/img/Chibi.png') }}" alt="Dagang AI" class="w-full h-full object-cover z-10" style="transform:scale(0.8)">
                                <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-yellow-500 rounded-full border-2 border-gray-900 z-20 animate-pulse"></div>
                            </div>
                            <div class="msg-appear flex flex-col gap-1 mt-1">
                                <div class="thinking-box">
                                    <div class="wave-dot"></div>
                                    <div class="wave-dot"></div>
                                    <div class="wave-dot"></div>
                                </div>
                                <span class="text-white/30 font-mono tracking-widest uppercase mt-1 px-1" style="font-size: 10px;">ANALYZING DATA // SYSTEM</span>
                            </div>
                        </div>
                    </template>

                    {{-- Error message --}}
                    <template x-if="errorMsg">
                        <div class="flex justify-center msg-appear w-full my-4">
                            <div class="flex items-center gap-3 px-5 py-3 rounded-lg bg-red-950/80 backdrop-blur-md border border-red-500 shadow-[0_0_20px_rgba(239,68,68,0.4)] text-red-400 text-[11px] font-mono tracking-widest relative overflow-hidden group">
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-red-500/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                                <div class="w-2 h-full absolute left-0 top-0 bg-red-500 animate-pulse"></div>
                                <svg class="w-5 h-5 flex-shrink-0 ml-2 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                                <div class="flex flex-col">
                                    <span class="text-white font-bold uppercase tracking-[0.2em] mb-0.5">System Alert</span>
                                    <span x-text="errorMsg" class="uppercase"></span>
                                </div>
                                <button @click="errorMsg = null" class="ml-auto text-red-500 hover:text-white hover:bg-red-500/20 p-1.5 rounded transition-colors focus:outline-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        {{-- ─── INPUT BAR ─── --}}
        <div class="flex-shrink-0 px-4 py-3 border-t border-white/5 bg-gray-950/80 backdrop-blur-xl">
            <div class="max-w-3xl mx-auto">
                <div
                    class="flex gap-2 items-end rounded-xl border transition-all duration-200 bg-gray-900/80 px-3 py-2"
                    :class="inputFocused ? 'input-bar-focused' : 'input-bar-normal'"
                >
                    {{-- Textarea --}}
                    <textarea
                        x-ref="inputBox"
                        x-model="newMessage"
                        @focus="inputFocused = true"
                        @blur="inputFocused = false"
                        @input="autoResize($el)"
                        @keydown.enter="handleEnter($event)"
                        :disabled="isLoading || usageUsed >= usageLimit || rateLimitCountdown > 0"
                        class="chat-input flex-1 bg-transparent text-white/90 text-sm placeholder-white/20 focus:outline-none py-1 font-mono resize-none"
                        :placeholder="usageUsed >= usageLimit ? 'Daily limit reached. Reset tomorrow.' : rateLimitCountdown > 0 ? 'Waiting for cooldown...' : 'Tanyakan sesuatu, Hunter...'"
                        rows="1"
                    ></textarea>

                    {{-- Send Button --}}
                    <button
                        @click="sendMessage()"
                        :disabled="isLoading || !newMessage.trim() || usageUsed >= usageLimit || rateLimitCountdown > 0"
                        :class="isLoading || !newMessage.trim() || usageUsed >= usageLimit ? 'send-btn-disabled flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center transition-all duration-200' : 'send-btn-active flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center transition-all duration-200'"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </button>
                </div>

                {{-- Rate limit countdown banner --}}
                <div
                    x-show="rateLimitCountdown > 0"
                    x-transition
                    :class="globalLimit
                        ? 'mt-2 flex items-center gap-2 px-3 py-2 rounded-lg bg-orange-500/10 border border-orange-500/30'
                        : 'mt-2 flex items-center gap-2 px-3 py-2 rounded-lg bg-yellow-500/10 border border-yellow-500/30'"
                >
                    <svg class="w-4 h-4 flex-shrink-0 animate-spin" :class="globalLimit ? 'text-orange-400' : 'text-yellow-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-mono text-xs flex-1" :class="globalLimit ? 'text-orange-400' : 'text-yellow-400'">
                        <template x-if="globalLimit">
                            <span>Sistem AI sedang sibuk &mdash; tunggu <span class="font-bold" x-text="rateLimitCountdown + 's'"></span></span>
                        </template>
                        <template x-if="!globalLimit">
                            <span>Model AI sedang cooldown &mdash; bisa kirim lagi dalam <span class="font-bold" x-text="rateLimitCountdown + 's'"></span></span>
                        </template>
                    </span>
                    <div class="w-16 h-1 bg-white/10 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-1000"
                             :class="globalLimit ? 'bg-orange-400' : 'bg-yellow-400'"
                             :style="'width:' + (rateLimitCountdown / (rateLimitCountdown + 1)) * 100 + '%'"></div>
                    </div>
                </div>

                <div class="flex items-center justify-between mt-1.5 px-1">
                    <p class="text-white/15 font-mono" style="font-size:10px">
                        Enter to send &middot; Shift+Enter for newline
                    </p>
                    <p class="text-white/15 font-mono" style="font-size:10px" x-text="newMessage.length + '/2000'"></p>
                </div>
            </div>
        </div>
    </main>

    {{-- Mobile sidebar backdrop --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="md:hidden fixed inset-0 bg-black/50 z-20"
        x-transition:enter="transition-opacity duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>

    {{-- Sci-Fi Delete Confirmation Modal --}}
    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div @click.outside="showDeleteModal = false" 
             x-show="showDeleteModal"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             class="bg-[#050914] border border-red-500/50 w-full max-w-sm rounded-xl overflow-hidden shadow-[0_0_40px_rgba(239,68,68,0.2)] relative group">
            
            {{-- Decorative Elements --}}
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-600 to-red-400"></div>
            <div class="absolute inset-0 bg-red-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>
            <div class="absolute -right-10 -top-10 w-24 h-24 bg-red-500/10 rounded-full blur-2xl"></div>

            <div class="p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-red-500/10 border border-red-500/30 flex items-center justify-center flex-shrink-0 relative overflow-hidden">
                        <div class="absolute inset-0 bg-red-500/20 animate-pulse"></div>
                        <svg class="w-6 h-6 text-red-500 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-white font-heading font-black uppercase tracking-widest text-lg leading-tight">WARNING</h3>
                        <p class="text-[10px] text-red-400 font-mono tracking-widest mt-0.5 animate-pulse">ACTION: DELETE_LOG</p>
                    </div>
                </div>
                
                <p class="text-text-dim text-sm mt-3 mb-6 font-mono leading-relaxed">
                    Data percakapan ini akan dihapus secara permanen dari arsip memori.
                    <br><span class="text-red-400/80 text-[10px] uppercase mt-2 block">Tindakan ini tidak dapat dibatalkan.</span>
                </p>

                <div class="flex items-center gap-3">
                    <button @click="showDeleteModal = false" class="flex-1 px-4 py-2.5 rounded-lg border border-white/10 hover:border-white/30 text-white/70 hover:text-white font-mono text-xs uppercase tracking-widest transition-all">
                        Cancel
                    </button>
                    <button @click="confirmDelete()" class="flex-1 px-4 py-2.5 rounded-lg bg-red-500/20 hover:bg-red-500 border border-red-500/50 text-red-400 hover:text-white font-mono text-xs font-bold uppercase tracking-widest shadow-[0_0_15px_rgba(239,68,68,0.3)] transition-all">
                        Erase
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('livewire:init', function() {
    Livewire.hook('component.init', function() {});
    Alpine.data('chatApp', function() {
        return {
            conversations: [],
            activeConversation: null,
            messages: [],
            newMessage: '',
            isLoading: false,
            sidebarOpen: window.innerWidth >= 768,
            inputFocused: false,
            errorMsg: null,
            sendUrl: '',
            csrfToken: '{{ csrf_token() }}',
            usageUsed: 0,
            usageLimit: 20,
            showDeleteModal: false,
            conversationToDelete: null,
            rateLimitCountdown: 0,
            rateLimitTimer: null,
            globalLimit: false,

            init() {
                this.sendUrl = this.$el.dataset.sendUrl;
                this.usageUsed = parseInt(this.$el.dataset.usageUsed) || 0;
                this.usageLimit = parseInt(this.$el.dataset.usageLimit) || 20;

                var raw = this.$el.dataset.conversations;
                try {
                    this.conversations = JSON.parse(raw);
                    console.log("Conversations loaded:", this.conversations.length);
                } catch(e) {
                    console.error("Failed parsing conversations:", e);
                    this.conversations = [];
                }

                if (this.conversations.length > 0) {
                    this.loadConversation(this.conversations[0].id);
                }
            },

            async sendMessage() {
                var text = this.newMessage.trim();
                if (!text || this.isLoading || this.usageUsed >= this.usageLimit || this.rateLimitCountdown > 0) return;

                this.errorMsg = null;
                this.newMessage = '';
                var self = this;
                this.$nextTick(function() {
                    if (self.$refs.inputBox) self.autoResize(self.$refs.inputBox);
                });

                var optimisticId = 'opt-' + Date.now();
                this.messages.push({
                    id: optimisticId,
                    role: 'user',
                    content: text,
                    created_at: new Date().toISOString()
                });
                this.isLoading = true;
                var self = this;
                this.$nextTick(function() { self.scrollToBottom(); });

                var convId = this.activeConversation ? this.activeConversation.id : null;

                try {
                    var resp = await fetch(this.sendUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ message: text, conversation_id: convId })
                    });

                    var data = await resp.json();

                    if (data.success) {
                        if (!this.activeConversation || this.activeConversation.id !== data.conversation_id) {
                            this.activeConversation = { id: data.conversation_id, title: data.conversation_title };
                        }
                        this.activeConversation.title = data.conversation_title;

                        var cid = data.conversation_id;
                        var existing = this.conversations.find(function(c) { return c.id === cid; });
                        if (existing) {
                            existing.title = data.conversation_title;
                            existing.updated_at = new Date().toISOString();
                            this.conversations = [existing].concat(this.conversations.filter(function(c) { return c.id !== cid; }));
                        } else {
                            this.conversations.unshift({ id: data.conversation_id, title: data.conversation_title, updated_at: new Date().toISOString(), created_at: new Date().toISOString() });
                        }

                        let fullContent = data.message.content;
                        data.message.content = '';
                        data.message.isTyping = true;
                        
                        // Push original message to Alpine array
                        this.messages.push(data.message);
                        
                        // Pass the reactive proxy instance (last element in array) to the effect function
                        let reactiveMsg = this.messages[this.messages.length - 1];
                        this.typewriterEffect(reactiveMsg, fullContent);

                        if (data.usage) {
                            this.usageUsed = data.usage.used;
                            this.usageLimit = data.usage.limit;
                        }

                        // Reset rate limit countdown on success
                        this.rateLimitCountdown = 0;
                        this.globalLimit = false;
                        if (this.rateLimitTimer) {
                            clearInterval(this.rateLimitTimer);
                            this.rateLimitTimer = null;
                        }
                        this.errorMsg = null;
                    } else {
                        this.errorMsg = data.error || 'Gagal mengirim pesan.';
                        var oid = optimisticId;
                        this.messages = this.messages.filter(function(m) { return m.id !== oid; });
                        this.newMessage = text;
                        if (resp.status === 429) {
                            if (data.limit_hit) this.usageUsed = this.usageLimit;
                            if (data.retry_after && data.retry_after > 0) {
                                this.globalLimit = data.global_limit === true;
                                this.startRateLimitCountdown(data.retry_after);
                            }
                        }
                    }
                } catch (e) {
                    this.errorMsg = 'Koneksi gagal: ' + e.message;
                    var oid2 = optimisticId;
                    this.messages = this.messages.filter(function(m) { return m.id !== oid2; });
                    this.newMessage = text;
                }

                this.isLoading = false;
                var self2 = this;
                this.$nextTick(function() { self2.scrollToBottom(); });
            },

            startNewChat() {
                this.activeConversation = null;
                this.messages = [];
                this.errorMsg = null;
                if (window.innerWidth < 768) this.sidebarOpen = false;
            },

            async loadConversation(id) {
                if (this.activeConversation && this.activeConversation.id === id) {
                    if (window.innerWidth < 768) this.sidebarOpen = false;
                    return;
                }
                this.isLoading = true;
                this.messages = [];
                this.errorMsg = null;

                try {
                    var resp = await fetch('/intern/ai-chat/' + id + '/messages', {
                        headers: { 'Accept': 'application/json' }
                    });
                    var data = await resp.json();
                    if (data.success) {
                        this.activeConversation = data.conversation;
                        this.messages = data.messages;
                        var self = this;
                        this.$nextTick(function() { self.scrollToBottom(); });
                    }
                } catch (e) {
                    this.errorMsg = 'Gagal memuat riwayat.';
                }

                this.isLoading = false;
                if (window.innerWidth < 768) this.sidebarOpen = false;
            },

            deleteConversation(id) {
                this.conversationToDelete = id;
                this.showDeleteModal = true;
            },

            async confirmDelete() {
                if (!this.conversationToDelete) return;
                let id = this.conversationToDelete;
                this.showDeleteModal = false;
                
                try {
                    var resp = await fetch('/intern/ai-chat/' + id, {
                        method: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': this.csrfToken, 'Accept': 'application/json' }
                    });
                    var data = await resp.json();
                    if (data.success) {
                        var rmId = id;
                        this.conversations = this.conversations.filter(function(c) { return c.id !== rmId; });
                        if (this.activeConversation && this.activeConversation.id === id) {
                            this.activeConversation = null;
                            this.messages = [];
                            if (this.conversations.length > 0) this.loadConversation(this.conversations[0].id);
                        }
                    }
                } catch (e) {
                    this.errorMsg = 'Gagal menghapus conversation.';
                }
                this.conversationToDelete = null;
            },

            typewriterEffect(msg, fullText) {
                if (!fullText) fullText = '...';
                
                let i = 0;
                let speed = 10; // ms per char (faster for better sci-fi feel)
                let self = this;
                
                // If it's a huge message, speed it up to avoid waiting forever
                if (fullText.length > 500) speed = 5;
                if (fullText.length > 1500) speed = 2;

                let interval = setInterval(function() {
                    // Update property value completely for Alpine reactivity
                    msg.content = fullText.substring(0, i + 1);
                    i++;
                    
                    if (i % 5 === 0) {
                        self.$nextTick(function() { self.scrollToBottom(); });
                    }
                    
                    if(i >= fullText.length) {
                        clearInterval(interval);
                        msg.isTyping = false;
                        self.$nextTick(function() { self.scrollToBottom(); });
                    }
                }, speed);
            },

            startRateLimitCountdown(seconds) {
                this.rateLimitCountdown = seconds;
                if (this.rateLimitTimer) clearInterval(this.rateLimitTimer);
                this.rateLimitTimer = setInterval(() => {
                    this.rateLimitCountdown--;
                    if (this.rateLimitCountdown <= 0) {
                        this.rateLimitCountdown = 0;
                        this.globalLimit = false;
                        clearInterval(this.rateLimitTimer);
                        this.rateLimitTimer = null;
                        this.errorMsg = null;
                    }
                }, 1000);
            },

            sendSuggestion(text) {
                this.newMessage = text;
                this.sendMessage();
            },

            scrollToBottom() {
                var el = this.$refs.messagesArea;
                if (el) el.scrollTop = el.scrollHeight;
            },

            autoResize(el) {
                el.style.height = 'auto';
                el.style.height = Math.min(el.scrollHeight, 120) + 'px';
            },

            handleEnter(e) {
                if (e.shiftKey) return;
                e.preventDefault();
                this.sendMessage();
            },

            formatDate(iso) {
                if (!iso) return '';
                var d = new Date(iso);
                var now = new Date();
                var diff = (now - d) / 1000;
                if (diff < 86400) return d.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
                if (diff < 172800) return 'Kemarin';
                return d.toLocaleDateString('id-ID', {day: 'numeric', month: 'short'});
            },

            formatTime(iso) {
                if (!iso) return '';
                return new Date(iso).toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
            },

            renderMarkdown(text, isTyping = false) {
                if (!text) {
                    return isTyping ? '<span class="inline-block w-2.5 h-4 bg-blue-400 opacity-75 animate-pulse translate-y-1"></span>' : '';
                }
                var html = text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                
                // Track code blocks logic untuk mencegah paragraph text merusak layout code block
                let codeBlocks = [];
                
                html = html.replace(/```(\w*)\n?([\s\S]*?)```/g, function(_, lang, code) { 
                    var langLabel = lang || 'Code';
                    
                    // Create unescaped version for copying later
                    var rawCode = code.trim().replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                    
                    var blockHtml = `<div class="code-wrapper mt-4 mb-5 rounded-lg overflow-hidden bg-[#0A0F1C] border border-blue-500/30 shadow-[0_0_15px_rgba(0,168,255,0.05)]">
                        <div class="code-header flex justify-between items-center px-4 py-2 bg-[#050914] border-b border-blue-500/20">
                            <span class="code-lang text-[10px] text-blue-400 font-mono uppercase tracking-widest">${langLabel}</span>
                            <button onclick="window.copyToClipboard(this)" class="copy-btn flex items-center gap-1.5 px-2.5 py-1 rounded bg-blue-500/10 hover:bg-blue-500/20 border border-blue-500/30 hover:border-blue-500/60 text-blue-400 hover:text-white transition-all text-[10px] font-mono uppercase" data-code="${rawCode}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                <span>Copy</span>
                            </button>
                        </div>
                        <pre class="m-0 p-4 overflow-x-auto text-[12.5px] leading-relaxed font-mono text-indigo-200"><code>${code.trim()}</code></pre>
                    </div>`; 

                    codeBlocks.push(blockHtml);
                    return `\n\n___CODE_BLOCK_${codeBlocks.length - 1}___\n\n`;
                });
                
                html = html.replace(/`([^`\n]+)`/g, '<code>$1</code>');
                html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
                html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
                html = html.replace(/^### (.+)$/gm, '<h4 style="color:#60a5fa;font-size:16px;font-weight:600;margin:16px 0 8px">$1</h4>');
                html = html.replace(/^## (.+)$/gm, '<h3 style="color:#60a5fa;font-size:18px;font-weight:700;margin:18px 0 8px">$1</h3>');
                html = html.replace(/^# (.+)$/gm, '<h2 style="color:#60a5fa;font-size:20px;font-weight:800;margin:20px 0 8px">$1</h2>');
                html = html.replace(/^> (.+)$/gm, '<blockquote>$1</blockquote>');
                
                // Simple Table Parser
                if (html.includes('|')) {
                    html = html.replace(/(?:^|\n)((?:\|.*?)+\|)(?=\n|$)/g, function(match) {
                        if (match.includes('---')) return ''; // Skip separator row
                        var cells = match.trim().split('|').filter(c => c !== '').map(c => c.trim());
                        var cellTags = cells.map(c => '<td>' + c + '</td>').join('');
                        return '<tr>' + cellTags + '</tr>';
                    });
                    // Wrap multiple <tr> inside <table>
                    html = html.replace(/(<tr>.*?<\/tr>(\n<tr>.*?<\/tr>)*)/g, '<div style="overflow-x:auto;"><table><tbody>$1</tbody></table></div>');
                }

                html = html.replace(/^[\*\-] (.+)$/gm, '<li>$1</li>');
                html = html.replace(/^\d+\. (.+)$/gm, '<li>$1</li>');
                html = html.split(/\n\n+/).map(function(p) {
                    p = p.trim();
                    if (!p) return '';
                    if (p.match(/^___CODE_BLOCK_\d+___$/)) return p;
                    if (p.charAt(0) === '<' && !p.startsWith('<strong>') && !p.startsWith('<em>') && !p.startsWith('<code>')) return p;
                    return '<p>' + p.replace(/\n/g, '<br>') + '</p>';
                }).join('');
                
                // Re-inject code blocks back to the HTML
                for (let i = 0; i < codeBlocks.length; i++) {
                    html = html.replace(`<p>___CODE_BLOCK_${i}___</p>`, codeBlocks[i]);
                    html = html.replace(`___CODE_BLOCK_${i}___`, codeBlocks[i]);
                }
                
                if (isTyping) {
                    let cursor = '<span class="inline-block w-2.5 h-4 bg-blue-400 opacity-75 animate-pulse ml-1 translate-y-0.5 shadow-[0_0_8px_#60a5fa]"></span>';
                    html += cursor;
                }

                return html;
            }
        };
    });
});

// Global copy handler since injected HTML bypasses Alpine scope sometimes
window.copyToClipboard = function(btn) {
    var rawText = btn.getAttribute('data-code');
    // Decode html entities back to text
    var textDiv = document.createElement('textarea');
    textDiv.innerHTML = rawText;
    var decoded = textDiv.value;
    
    navigator.clipboard.writeText(decoded).then(() => {
        var originalHtml = btn.innerHTML;
        btn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Copied!</span>';
        btn.classList.add('bg-green-500/20', 'text-green-400', 'border-green-500/50');
        btn.classList.remove('bg-blue-500/10', 'text-blue-400', 'border-blue-500/30');
        
        setTimeout(() => {
            btn.innerHTML = originalHtml;
            btn.classList.remove('bg-green-500/20', 'text-green-400', 'border-green-500/50');
            btn.classList.add('bg-blue-500/10', 'text-blue-400', 'border-blue-500/30');
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy code: ', err);
    });
};
</script>
@endpush
