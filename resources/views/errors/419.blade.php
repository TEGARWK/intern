@extends('layouts.app')

@section('description', 'Sesi Anda telah berakhir. Silakan kembali ke pangkalan untuk melanjutkan operasi.')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;600&display=swap');

    :root {
        --bg-deep: #050914;
        --system-blue: #00A8FF;
        --system-danger: #EF4444;
        --system-gold: #FFD700;
        --font-heading: 'Rajdhani', sans-serif;
        --font-body: 'Inter', sans-serif;
    }

    body, html {
        background-color: var(--bg-deep) !important;
        color: white !important;
        font-family: var(--font-body) !important;
        height: 100%;
        margin: 0;
        overflow: hidden;
    }

    #error-container {
        background-color: var(--bg-deep) !important;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .font-heading { font-family: var(--font-heading) !important; }
    .text-system-blue { color: var(--system-blue) !important; }
    .text-system-danger { color: var(--system-danger) !important; }
    
    /* Glitch Title */
    .glitch-title {
        font-size: 8rem;
        font-weight: 700;
        background: -webkit-linear-gradient(#EF4444, transparent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 50px rgba(239, 68, 68, 0.4);
        line-height: 1;
        margin: 0;
    }
    
    @media (min-width: 768px) {
        .glitch-title { font-size: 12rem; }
    }

    /* Buttons */
    .system-btn-primary { 
        background-color: var(--system-blue) !important; 
        color: var(--bg-deep) !important;
        padding: 1rem 3rem !important;
        border-radius: 9999px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.3em !important;
        cursor: pointer !important;
        font-family: var(--font-heading) !important;
        font-weight: 700 !important;
        transition: all 0.3s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 0 30px rgba(0, 168, 255, 0.4);
    }

    .system-btn-primary:hover {
        background-color: white !important;
        box-shadow: 0 0 50px rgba(0, 168, 255, 0.6);
        transform: scale(1.05);
    }
</style>

<div id="error-container">
    <!-- Starfield Background -->
    <div id="canvas-container" class="absolute inset-0 z-0"></div>
    
    <!-- Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-bg-deep/80 via-transparent to-bg-deep/90 pointer-events-none z-0"></div>

    <!-- Main Content -->
    <div class="relative z-10 text-center px-4 max-w-3xl mx-auto">
        
        <!-- Header -->
        <h1 class="glitch-title font-heading animate-pulse">
            419
        </h1>

        <!-- Status Message -->
        <div class="space-y-6 mt-4">
            <h2 class="text-2xl md:text-3xl font-heading text-white font-bold tracking-[0.2em] uppercase drop-shadow-lg">
                <span class="text-system-danger">Sesi Berakhir</span>: Token Kedaluwarsa
            </h2>
            
            <p class="text-text-dim font-heading tracking-widest text-sm md:text-base max-w-lg mx-auto leading-relaxed drop-shadow-md bg-bg-deep/50 backdrop-blur-sm p-4 rounded-xl border border-white/5">
                Koneksi aman Anda telah terputus karena aktivitas yang terlalu lama. 
                Data formulir Anda mungkin tidak tersimpan. Silakan kembali ke beranda untuk melakukan otentikasi ulang.
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="mt-12 flex flex-col items-center justify-center">
            <a href="{{ url('/') }}" class="system-btn-primary group relative inline-flex items-center gap-3 px-12 py-4 bg-system-blue text-bg-deep rounded-full overflow-hidden hover:bg-white transition-all duration-300 shadow-[0_0_30px_rgba(0,168,255,0.4)] hover:shadow-[0_0_50px_rgba(0,168,255,0.6)]">
                <span class="relative z-10 font-heading font-bold text-sm tracking-[0.3em] uppercase">
                    KEMBALI KE PANGKALAN
                </span>
                <svg class="w-5 h-5 relative z-10 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            
            <p class="mt-8 text-[10px] text-white/30 font-heading tracking-[0.5em] uppercase">
                Kode Status: SESSION_TIMEOUT_DETECTED
            </p>
        </div>
    </div>
</div>

<!-- Simple Three.js for Background stars (matching 404) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('canvas-container');
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 2000);
    camera.position.z = 400;

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    container.appendChild(renderer.domElement);

    // Stars
    const starGeo = new THREE.BufferGeometry();
    const starCount = 3000;
    const starPos = new Float32Array(starCount * 3);
    for(let i=0; i<starCount*3; i++) {
        starPos[i] = (Math.random() - 0.5) * 3000;
    }
    starGeo.setAttribute('position', new THREE.BufferAttribute(starPos, 3));
    const starMat = new THREE.PointsMaterial({ color: 0xffffff, size: 1.2, transparent: true, opacity: 0.5 });
    const starField = new THREE.Points(starGeo, starMat);
    scene.add(starField);

    function animate() {
        requestAnimationFrame(animate);
        starField.rotation.y += 0.0002;
        starField.rotation.x += 0.0001;
        renderer.render(scene, camera);
    }
    animate();

    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
});
</script>
@endsection
