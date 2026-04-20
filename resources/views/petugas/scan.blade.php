@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center relative px-4">
    
    <!-- Hidden input for physical barcode scanner -->
    <input type="text" id="barcode-input" class="opacity-0 absolute top-0 left-0 w-0 h-0" autofocus autocomplete="off">

    <!-- Central Scan Unit -->
    <div class="relative w-full max-w-lg aspect-square" id="scan-container">
        <!-- Animated Rings -->
        <div class="absolute inset-0 border border-white/10 rounded-full animate-[spin_10s_linear_infinite]"></div>
        <div class="absolute inset-8 border border-primary/20 rounded-full animate-[spin_8s_linear_infinite_reverse]"></div>
        <div class="absolute inset-16 border-2 border-dashed border-primary/30 rounded-full animate-[spin_20s_linear_infinite]"></div>

        <!-- Glass Core (Initial State) -->
        <div class="absolute inset-24 glass-panel rounded-full flex flex-col items-center justify-center backdrop-blur-2xl shadow-[0_0_50px_rgba(230,30,37,0.2)]" id="scan-idle">
            <div class="text-center space-y-4 relative z-10 px-4">
                <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center mx-auto border border-primary/50 text-primary animate-pulse">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>
                <div>
                     <h2 class="text-2xl font-heading font-bold text-white text-glow">SCAN_MODE</h2>
                     <p class="text-[10px] uppercase tracking-[0.2em] text-text-dim">Waiting for Target</p>
                </div>
                
                <button id="btn-activate-camera" class="bg-primary hover:bg-red-600 text-white font-heading font-bold py-3 px-8 rounded-full uppercase tracking-wider shadow-[0_0_20px_rgba(230,30,37,0.4)] transition-all hover:scale-105 active:scale-95">
                    Activate Camera
                </button>
            </div>
        </div>

        <!-- Camera View (Hidden initially) -->
        <div class="absolute inset-8 rounded-3xl overflow-hidden hidden" id="camera-container">
            <div id="qr-reader" class="w-full h-full"></div>
            <button id="btn-stop-camera" class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-red-600 hover:bg-red-700 text-white font-heading font-bold py-2 px-6 rounded-full uppercase tracking-wider text-sm z-10">
                Stop Camera
            </button>
        </div>

        <!-- Result Overlay -->
        <div class="absolute inset-16 glass-panel rounded-full flex flex-col items-center justify-center backdrop-blur-2xl hidden" id="result-overlay">
            <div class="text-center space-y-3 px-4">
                <div id="result-icon" class="w-16 h-16 rounded-full flex items-center justify-center mx-auto"></div>
                <div id="result-name" class="text-xl font-heading font-bold text-white"></div>
                <div id="result-action" class="text-sm font-heading uppercase tracking-widest text-primary"></div>
                <div id="result-xp" class="text-xs text-system-gold font-heading"></div>
                <div id="result-message" class="text-[10px] text-text-dim"></div>
            </div>
        </div>
    </div>

    <!-- Status Ticker -->
    <div class="mt-12 glass-panel px-6 py-3 rounded-full flex items-center gap-4 flex-wrap justify-center">
        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse" id="status-dot"></span>
        <span class="text-xs font-heading uppercase tracking-widest text-text-dim">System: <span class="text-white" id="status-text">ONLINE</span></span>
        <span class="w-px h-4 bg-white/10"></span>
        <span class="text-xs font-heading uppercase tracking-widest text-text-dim">Mode: <span class="text-white" id="mode-text">STANDBY</span></span>
    </div>

    <!-- Manual Input (for physical scanners) -->
    <div class="mt-6 w-full max-w-sm">
        <div class="glass-panel p-4 rounded-xl">
            <label class="text-xs font-heading uppercase tracking-widest text-text-dim block mb-2">Manual Code Entry</label>
            <form id="manual-form" class="flex gap-2">
                @csrf
                <input type="text" id="manual-code" class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-white font-heading placeholder:text-text-dim/50 focus:border-primary focus:outline-none" placeholder="Enter QR/Intern Code">
                <button type="submit" class="bg-primary hover:bg-red-600 text-white font-heading font-bold py-2 px-4 rounded-lg uppercase tracking-wider transition-all">
                    Scan
                </button>
            </form>
        </div>
    </div>

    <!-- Recent Scans Log -->
    <div class="mt-6 w-full max-w-lg">
        <div class="glass-panel p-4 rounded-xl">
            <h3 class="text-xs font-heading uppercase tracking-widest text-text-dim mb-3">Recent Scans</h3>
            <div id="scan-log" class="space-y-2 max-h-40 overflow-y-auto text-xs font-mono">
                <div class="text-text-dim/50">No scans yet...</div>
            </div>
        </div>
    </div>

</div>

<!-- Audio feedback -->
<audio id="sound-success" preload="auto">
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACA/4B/gH+Af4B/gH+Af35/f3+Af4B/f3+Af4CAf3+AgH9/gIB/gH+AgIB/gIF/f4CAgH9/gYCAgH+BgH+AgYB/gYF/f4GBgH+BgYB/gIGAf4GBf3+BgYB/gYGAf4GBgH+BgYB/gYGAf4KBgH+CgYB/goGAf4KBgIKCgH+CgoCAgoKAgoKAgIKCgIKCgIKCgIGCgICCgoCBgoCAgYKAgIGBgICBgYCAgYGAgIGBgICBgYCAgYGAgIGBgICBgYCAgYGAgIGBgICBgYCAgYGAgIGBgICBgYCAgYF/gIGBf4CBgH+AgYB/gIF/f4CAf3+AgH9/gIB/f4B/f3+Af39/f39/f39/f39+f35/fn9+f35/fn9+f35/fn9+f35+fn5+fn5+fn5+fn5+" type="audio/wav">
</audio>
<audio id="sound-error" preload="auto">
    <source src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACA/4B/gH9/gH9/f39/f39/f39/f39/f39/f39/f39/f39/f39+f39/fn9/fn5/fn5+fn5+fn5+fn5+fn19fX19fX19fH18fHx8fHt8e3t7e3p7enp6enl6eXl5eXh5eHh4eHd4d3d3dnZ2dXV1dXR0c3NycnFxcHBvb25ubW1sbGtramppamhoZ2dmZmVlZGRjY2JhYWBfX15eXVxcW1taWllYWFdWVlVUVFNSUlFQUE9OTk1MS0tKSUlIR0dGRUVEQ0NCQUFAP0A/Pj49PD08Ozs6OTk4ODc3NjU1NDMzMjIxMTAwLy8uLi0tLCwrKyoqKSkpKCgoJycnJicmJiYlJSUlJCQk" type="audio/wav">
</audio>

@endsection

@push('scripts')
<!-- html5-qrcode library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
(function() {
    const SCAN_URL = "{{ route('petugas.scan.process') }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";
    
    let html5QrCode = null;
    let isProcessing = false;
    let lastScanTime = 0;
    const SCAN_COOLDOWN = 2000; // 2 seconds between scans

    // Elements
    const scanIdle = document.getElementById('scan-idle');
    const cameraContainer = document.getElementById('camera-container');
    const resultOverlay = document.getElementById('result-overlay');
    const btnActivate = document.getElementById('btn-activate-camera');
    const btnStop = document.getElementById('btn-stop-camera');
    const manualForm = document.getElementById('manual-form');
    const manualCode = document.getElementById('manual-code');
    const barcodeInput = document.getElementById('barcode-input');
    const scanLog = document.getElementById('scan-log');
    const statusText = document.getElementById('status-text');
    const modeText = document.getElementById('mode-text');
    const statusDot = document.getElementById('status-dot');

    // Audio
    const soundSuccess = document.getElementById('sound-success');
    const soundError = document.getElementById('sound-error');

    // Initialize
    function init() {
        btnActivate.addEventListener('click', startCamera);
        btnStop.addEventListener('click', stopCamera);
        manualForm.addEventListener('submit', handleManualSubmit);
        
        // Physical barcode scanner support
        setupBarcodeListener();
        
        // Smart focus management
        document.addEventListener('click', (e) => {
            // Don't auto-focus if clicking on manual input field or its parent form
            if (e.target === manualCode || manualForm.contains(e.target)) {
                return;
            }
            // Focus hidden barcode input for physical scanner
            barcodeInput.focus();
        });
        
        // Initial focus on manual input (user-friendly default)
        setTimeout(() => manualCode.focus(), 100);

        // Auto-submit for manual input (Scanner simulation)
        let manualTypingTimer;
        manualCode.addEventListener('input', (e) => {
            clearTimeout(manualTypingTimer);
            
            // If the scanner pastes or Types rapidly, wait for it to stop
            manualTypingTimer = setTimeout(() => {
                const code = manualCode.value.trim();
                // Assuming codes are at least 5 chars (e.g. INTERN-001)
                if (code.length >= 5) {
                    // Trigger submit
                    handleManualSubmit(new Event('submit'));
                }
            }, 300); // 300ms pause implies scanner finished typing
        });
    }


    // Physical barcode scanner - listens for rapid keyboard input
    function setupBarcodeListener() {
        let buffer = '';
        let lastKeyTime = 0;
        let submitTimeout = null;
        const SCAN_COMPLETE_DELAY = 100; // Auto-submit 100ms after last character

        document.addEventListener('keypress', (e) => {
            // Skip if in manual input or camera is active
            if (document.activeElement === manualCode) return;
            
            const now = Date.now();
            
            // Reset buffer if typing is too slow (not a barcode scanner)
            if (now - lastKeyTime > 500) {
                buffer = '';
            }
            
            // Handle Enter key (keep as backup for manual entry)
            if (e.key === 'Enter' && buffer.length > 0) {
                e.preventDefault();
                clearTimeout(submitTimeout);
                processScan(buffer.trim());
                buffer = '';
                return;
            }
            
            // Add character to buffer
            buffer += e.key;
            lastKeyTime = now;
            
            // Clear previous timeout
            clearTimeout(submitTimeout);
            
            // Set new timeout - if no more characters in 100ms, assume scan complete
            submitTimeout = setTimeout(() => {
                if (buffer.length >= 5) { // Minimum code length
                    processScan(buffer.trim());
                    buffer = '';
                }
            }, SCAN_COMPLETE_DELAY);
        });
    }


    // Start camera
    async function startCamera() {
        try {
            scanIdle.classList.add('hidden');
            cameraContainer.classList.remove('hidden');
            modeText.textContent = 'CAMERA';
            statusText.textContent = 'SCANNING';
            statusDot.classList.remove('bg-green-500');
            statusDot.classList.add('bg-yellow-500');

            html5QrCode = new Html5Qrcode("qr-reader");
            
            await html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 },
                    aspectRatio: 1.0
                },
                onScanSuccess,
                onScanFailure
            );
        } catch (err) {
            console.error('Camera error:', err);
            showResult({
                success: false,
                message: 'Camera access denied or not available',
                type: 'error'
            });
            stopCamera();
        }
    }

    // Stop camera
    async function stopCamera() {
        if (html5QrCode) {
            try {
                await html5QrCode.stop();
            } catch (e) {}
            html5QrCode = null;
        }
        cameraContainer.classList.add('hidden');
        scanIdle.classList.remove('hidden');
        modeText.textContent = 'STANDBY';
        statusText.textContent = 'ONLINE';
        statusDot.classList.remove('bg-yellow-500');
        statusDot.classList.add('bg-green-500');
    }

    // QR scan success callback
    function onScanSuccess(decodedText, decodedResult) {
        // Cooldown check
        const now = Date.now();
        if (now - lastScanTime < SCAN_COOLDOWN) return;
        lastScanTime = now;

        processScan(decodedText);
    }

    function onScanFailure(error) {
        // Ignore continuous scan failures
    }

    // Manual submit
    function handleManualSubmit(e) {
        e.preventDefault();
        const code = manualCode.value.trim();
        if (code) {
            processScan(code);
            manualCode.value = '';
        }
    }

    // Process scan
    async function processScan(code) {
        if (isProcessing) return;
        isProcessing = true;

        modeText.textContent = 'PROCESSING';
        
        try {
            const response = await fetch(SCAN_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ qr_code: code })
            });

            const data = await response.json();
            showResult(data);
            addToLog(code, data);

            if (data.success) {
                playSound('success');
            } else {
                playSound('error');
            }
        } catch (error) {
            console.error('Scan error:', error);
            showResult({
                success: false,
                message: 'Network error. Please try again.',
                type: 'error'
            });
            playSound('error');
        }

        isProcessing = false;
        modeText.textContent = html5QrCode ? 'CAMERA' : 'STANDBY';
    }

    // Show result overlay
    function showResult(data) {
        const iconEl = document.getElementById('result-icon');
        const nameEl = document.getElementById('result-name');
        const actionEl = document.getElementById('result-action');
        const xpEl = document.getElementById('result-xp');
        const messageEl = document.getElementById('result-message');

        // Set icon & color
        if (data.type === 'warning') {
            iconEl.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto bg-yellow-500/20 border border-yellow-500 text-yellow-500';
            iconEl.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>';
        } else if (data.success) {
            iconEl.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto bg-green-500/20 border border-green-500 text-green-500';
            iconEl.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
        } else {
            iconEl.className = 'w-16 h-16 rounded-full flex items-center justify-center mx-auto bg-red-500/20 border border-red-500 text-red-500';
            iconEl.innerHTML = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
        }

        // Set content
        nameEl.textContent = data.intern?.name || data.title || (data.success ? 'SUCCESS' : 'SYSTEM_REJECT');
        actionEl.textContent = data.action || data.title || '';
        xpEl.textContent = data.xp_awarded ? (data.xp_awarded >= 0 ? `+${data.xp_awarded} XP` : `${data.xp_awarded} XP`) : '';
        messageEl.textContent = data.message || '';

        // Show overlay
        resultOverlay.classList.remove('hidden');
        
        // Auto-hide after 3 seconds
        setTimeout(() => {
            resultOverlay.classList.add('hidden');
        }, 3000);
    }

    // Add to scan log
    function addToLog(code, data) {
        const time = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        const status = data.success ? '<span class="text-green-500">✓</span>' : '<span class="text-red-500">✗</span>';
        const name = data.intern?.name || code.substring(0, 15);
        const action = data.action || 'ERROR';
        
        const logEntry = document.createElement('div');
        logEntry.className = 'flex items-center gap-2 text-text-dim';
        logEntry.innerHTML = `
            <span class="text-white/30">${time}</span>
            ${status}
            <span class="text-white">${name}</span>
            <span class="text-primary">${action}</span>
            ${data.xp_awarded ? `<span class="text-system-gold">+${data.xp_awarded}XP</span>` : ''}
        `;

        // Remove "no scans" placeholder
        if (scanLog.children.length === 1 && scanLog.children[0].textContent.includes('No scans')) {
            scanLog.innerHTML = '';
        }

        scanLog.insertBefore(logEntry, scanLog.firstChild);

        // Keep only last 10 entries
        while (scanLog.children.length > 10) {
            scanLog.removeChild(scanLog.lastChild);
        }
    }

    // Play sound
    function playSound(type) {
        try {
            const audio = type === 'success' ? soundSuccess : soundError;
            audio.currentTime = 0;
            audio.play().catch(() => {});
        } catch (e) {}
    }

    // Start
    init();
})();
</script>
@endpush
