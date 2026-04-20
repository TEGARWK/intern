class SystemAudio {
    constructor() {
        this.ctx = new (window.AudioContext || window.webkitAudioContext)();
        this.enabled = true; // Could be toggled by user preference
    }

    playTone(freq, type, duration, vol = 0.1) {
        if (!this.enabled) return;
        if (this.ctx.state === 'suspended') this.ctx.resume();

        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(freq, this.ctx.currentTime);

        gain.gain.setValueAtTime(vol, this.ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, this.ctx.currentTime + duration);

        osc.connect(gain);
        gain.connect(this.ctx.destination);

        osc.start();
        osc.stop(this.ctx.currentTime + duration);
    }

    hover() {
        // High tech blip
        this.playTone(800, 'sine', 0.05, 0.05);
    }

    click() {
        // Confirm tone
        this.playTone(600, 'square', 0.1, 0.05);
        setTimeout(() => this.playTone(1200, 'sine', 0.1, 0.05), 50);
    }

    error() {
        // Low buzzing error
        this.playTone(150, 'sawtooth', 0.3, 0.1);
    }

    boot() {
        // Startup glissando
        const now = this.ctx.currentTime;
        const osc = this.ctx.createOscillator();
        const gain = this.ctx.createGain();

        osc.frequency.setValueAtTime(100, now);
        osc.frequency.exponentialRampToValueAtTime(2000, now + 0.5);

        gain.gain.setValueAtTime(0, now);
        gain.gain.linearRampToValueAtTime(0.1, now + 0.1);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.5);

        osc.connect(gain);
        gain.connect(this.ctx.destination);

        osc.start();
        osc.stop(now + 0.5);
    }
}

// Initialize and export global instance
window.SystemAudio = new SystemAudio();

// Auto-attach to interactive elements
document.addEventListener('DOMContentLoaded', () => {
    // Play boot sound on first interaction to unlock AudioContext
    const unlockAudio = () => {
        window.SystemAudio.boot();
        document.removeEventListener('click', unlockAudio);
    };
    document.addEventListener('click', unlockAudio, { once: true });

    // Hover effects
    document.querySelectorAll('a, button, .system-window, input').forEach(el => {
        el.addEventListener('mouseenter', () => window.SystemAudio.hover());
    });

    // Click effects
    document.querySelectorAll('a, button').forEach(el => {
        el.addEventListener('click', () => window.SystemAudio.click());
    });
});
