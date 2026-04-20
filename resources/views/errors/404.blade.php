@extends('layouts.app')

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
        background: -webkit-linear-gradient(#00A8FF, transparent);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 50px rgba(0, 168, 255, 0.4);
        line-height: 1;
        margin: 0;
    }
    
    @media (min-width: 768px) {
        .glitch-title { font-size: 12rem; }
    }

    /* Buttons */
    .system-btn { 
        background-color: rgba(0, 168, 255, 0.1) !important; 
        border: 1px solid rgba(0, 168, 255, 0.4) !important;
        color: white !important;
        padding: 1rem 2.5rem !important;
        border-radius: 9999px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.2em !important;
        cursor: pointer !important;
        font-family: var(--font-heading) !important;
        font-weight: 700 !important;
        transition: all 0.3s ease;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .system-btn:hover {
        background-color: rgba(0, 168, 255, 0.2) !important;
        box-shadow: 0 0 30px rgba(0, 168, 255, 0.4);
        transform: scale(1.05);
    }

    .subtitle {
        color: #94a3b8;
        letter-spacing: 0.1em;
        max-width: 500px;
        line-height: 1.6;
        background: rgba(5, 9, 20, 0.5);
        backdrop-filter: blur(4px);
        padding: 1rem;
        border-radius: 0.75rem;
        border: 1px solid rgba(255,255,255,0.05);
    }
</style>

<div id="error-container">
    <!-- Three.js Background Container -->
    <div id="canvas-container" class="absolute inset-0 z-0 cursor-crosshair"></div>
    
    <!-- Gradient Overlay for Readability -->
    <div class="absolute inset-0 bg-gradient-to-b from-bg-deep/80 via-transparent to-bg-deep/90 pointer-events-none z-0"></div>

    <!-- Gameplay HUD -->
    <div id="gameUI" class="absolute inset-0 z-20 pointer-events-none hidden flex justify-between items-start p-8">
        <div class="text-left">
            <div class="text-system-blue font-heading font-bold text-xl tracking-widest drop-shadow-[0_0_10px_rgba(0,168,255,0.5)]">
                SKOR: <span id="scoreDisplay">0</span>
            </div>
            <div class="text-white/50 font-heading text-xs tracking-wider mt-1">
                JARAK TEMPUH
            </div>
        </div>
        
        <div class="text-center">
            <div class="text-white/80 font-heading text-sm tracking-[0.2em] animate-pulse">
                GERAKKAN KURSOR UNTUK MENGHINDAR
            </div>
        </div>
        
        <div class="text-right">
            <div class="text-system-danger font-heading font-bold text-xl tracking-widest drop-shadow-[0_0_10px_rgba(239,68,68,0.5)] animate-pulse">
                ZONA BAHAYA
            </div>
            <div class="text-white/50 font-heading text-xs tracking-wider mt-1">
                AWAS PUING
            </div>
        </div>
    </div>

    <!-- Game Over Screen -->
    <div id="gameOverScreen" class="absolute inset-0 z-30 flex flex-col items-center justify-center bg-black/80 backdrop-blur-md transition-opacity duration-300 pointer-events-auto hidden">
        <h2 class="text-5xl font-heading font-bold text-system-danger mb-2 tracking-widest drop-shadow-lg">MISSION FAILED</h2>
        <p class="text-white font-heading text-lg mb-8 tracking-[0.2em] relative">
            FINAL SCORE: <span id="finalScore" class="text-system-blue font-bold">0</span>
            <span class="absolute -bottom-2 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>
        </p>
        
        <div class="flex flex-col items-center gap-4">
            <button id="retryBtn" class="group relative px-10 py-4 bg-system-blue text-bg-deep font-heading font-bold uppercase tracking-[0.2em] rounded-full overflow-hidden transition-all hover:scale-105 shadow-[0_0_20px_rgba(0,168,255,0.3)] hover:shadow-[0_0_40px_rgba(0,168,255,0.5)]">
                <span class="relative z-10">RE-INITIALIZE PROTOCOL</span>
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 transition-opacity"></div>
            </button>
            
            <a href="{{ url('/') }}" class="text-xs text-white/40 font-heading tracking-widest hover:text-white transition-colors uppercase border-b border-transparent hover:border-white/20 pb-1">
                ROGER THAT, RETURN TO BASE
            </a>
        </div>
    </div>

    <!-- Main Menu Content -->
    <div id="mainMenu" class="relative z-10 text-center px-4 max-w-3xl mx-auto transition-opacity duration-500">
        
        <!-- Glitch 404 -->
        <h1 class="glitch-title font-heading animate-pulse">
            404
        </h1>

        <!-- Status Message -->
        <div class="space-y-6 mt-4">
            <h2 class="text-2xl md:text-3xl font-heading text-white font-bold tracking-[0.2em] uppercase drop-shadow-lg">
                <span class="text-system-danger">Kegagalan Sistem</span>: Sektor Void
            </h2>
            
            <p class="text-text-dim font-heading tracking-widest text-sm md:text-base max-w-lg mx-auto leading-relaxed drop-shadow-md bg-bg-deep/50 backdrop-blur-sm p-4 rounded-xl border border-white/5">
                Koordinat target hilang dalam hyperspace. Anda telah hanyut di luar jaringan sektor yang diketahui. 
                Hindari puing-puing angkasa untuk bertahan hidup.
                <br><span class="text-system-blue text-xs block mt-2">(Gerakkan mouse/layar untuk mengendalikan pesawat)</span>
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="mt-12 flex flex-col md:flex-row items-center justify-center gap-6">
            <button id="startGameBtn" class="system-btn group relative inline-flex items-center gap-3 px-10 py-4 bg-system-blue/10 border border-system-blue/30 rounded-full overflow-hidden hover:bg-system-blue/20 hover:border-system-blue/60 transition-all duration-300 backdrop-blur-sm shadow-[0_0_20px_rgba(0,168,255,0.2)] hover:shadow-[0_0_30px_rgba(0,168,255,0.4)] cursor-pointer">
                <div class="absolute inset-0 bg-system-blue/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                
                <span class="relative font-heading font-bold text-sm tracking-[0.3em] text-white group-hover:scale-105 transition-all uppercase">
                    Mulai Permainan
                </span>
                
                <svg class="w-5 h-5 text-system-blue group-hover:scale-110 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </button>
            
            <a href="{{ url('/') }}" class="group relative inline-flex items-center gap-3 px-10 py-4 bg-white/5 border border-white/10 rounded-full hover:bg-white/10 hover:border-white/20 transition-all duration-300 backdrop-blur-sm shadow-lg">
                <span class="font-heading font-bold text-sm tracking-[0.2em] text-white/70 group-hover:text-white transition-colors uppercase">
                    Kembali ke Pangkalan
                </span>
                <svg class="w-4 h-4 text-white/50 group-hover:text-white group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Footer Decorative -->
    <div class="absolute bottom-6 left-0 right-0 text-center z-10 pointer-events-none">
        <p class="text-[10px] text-white/30 font-heading tracking-[0.5em] uppercase">
            Kode Error: ANOMALI_SPASIAL_TERDETEKSI
        </p>
    </div>
</div>

<!-- Three.js from CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- CONFIGURATION ---
    const CONFIG = {
        playerSpeed: 0.1,
        worldDepth: 1000,
        fogDensity: 0.002,
        obstacleSpeed: 5, // Increased speed for better gameplay feel
        obstacleSpawnRate: 60, // Frames between spawns
    };

    // --- STATE ---
    let gameState = {
        isPlaying: false,
        score: 0,
        speedMultiplier: 1
    };

    // --- SETUP SCENE ---
    const container = document.getElementById('canvas-container');
    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x050914, CONFIG.fogDensity); // Match bg-deep color

    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 2000);
    camera.position.z = 400; // Behind player

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    container.appendChild(renderer.domElement);

    // --- LIGHTING ---
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);
    
    const dirLight = new THREE.DirectionalLight(0x00a8ff, 1);
    dirLight.position.set(0, 10, 10);
    scene.add(dirLight);

    // --- GAME OBJECTS ---
    
    // 1. Starfield (Environment)
    const starGeo = new THREE.BufferGeometry();
    const starCount = 4000;
    const starPos = new Float32Array(starCount * 3);
    for(let i=0; i<starCount*3; i++) {
        starPos[i] = (Math.random() - 0.5) * 3000;
    }
    starGeo.setAttribute('position', new THREE.BufferAttribute(starPos, 3));
    const starMat = new THREE.PointsMaterial({ color: 0xffffff, size: 1.5, transparent: true, opacity: 0.8 });
    const starField = new THREE.Points(starGeo, starMat);
    scene.add(starField);

    // 2. Player (Ship)
    const playerGeo = new THREE.ConeGeometry(5, 20, 4); // Simple futuristic shape
    const playerMat = new THREE.MeshPhongMaterial({ 
        color: 0x00a8ff, 
        emissive: 0x0044aa,
        shininess: 100,
        flatShading: true
    });
    const player = new THREE.Mesh(playerGeo, playerMat);
    player.rotation.x = -Math.PI / 2; // Point forward
    player.position.set(0, 0, 300);
    scene.add(player);
    
    // Engine Trail
    const trailGeo = new THREE.BufferGeometry();
    const trailCount = 20;
    const trailPos = new Float32Array(trailCount * 3);
    trailGeo.setAttribute('position', new THREE.BufferAttribute(trailPos, 3));
    const trailMat = new THREE.PointsMaterial({ color: 0x00a8ff, size: 3, transparent: true, opacity: 0.6 });
    const engineTrail = new THREE.Points(trailGeo, trailMat);
    scene.add(engineTrail);

    // 3. Obstacles Manager
    let obstacles = [];
    const obstacleGeo = new THREE.BoxGeometry(20, 20, 20);
    const obstacleMat = new THREE.MeshPhongMaterial({ 
        color: 0xef4444, 
        wireframe: true,
        emissive: 0x550000 
    });

    // --- CONTROLS ---
    let mouse = { x: 0, y: 0 };
    let targetX = 0;
    let targetY = 0;

    document.addEventListener('mousemove', (e) => {
        // Normalize mouse pos -1 to 1
        mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
        mouse.y = -(e.clientY / window.innerHeight) * 2 + 1;
    });

    document.addEventListener('touchmove', (e) => {
        e.preventDefault(); // Prevent scrolling
        mouse.x = (e.touches[0].clientX / window.innerWidth) * 2 - 1;
        mouse.y = -(e.touches[0].clientY / window.innerHeight) * 2 + 1;
    }, { passive: false });

    // --- GAME LOGIC ---
    
    // UI Elements
    const menus = {
        main: document.getElementById('mainMenu'),
        hud: document.getElementById('gameUI'),
        gameOver: document.getElementById('gameOverScreen')
    };
    const scoreDisplay = document.getElementById('scoreDisplay');
    const finalScore = document.getElementById('finalScore');

    function startGame() {
        gameState.isPlaying = true;
        gameState.score = 0;
        gameState.speedMultiplier = 1;
        scoreDisplay.innerText = '0';
        
        // Reset player
        player.position.set(0, 0, 300);
        
        // Clear obstacles
        obstacles.forEach(obs => scene.remove(obs));
        obstacles = [];

        // UI Transition
        menus.main.classList.add('opacity-0', 'pointer-events-none');
        menus.gameOver.classList.add('hidden');
        menus.hud.classList.remove('hidden');
    }

    function endGame() {
        gameState.isPlaying = false;
        finalScore.innerText = Math.floor(gameState.score);
        
        menus.hud.classList.add('hidden');
        menus.gameOver.classList.remove('hidden');
        menus.gameOver.classList.remove('opacity-0');
    }

    // --- ANIMATION LOOP ---
    const clock = new THREE.Clock();
    let frameCount = 0;

    function animate() {
        requestAnimationFrame(animate);

        const delta = clock.getDelta();
        frameCount++;

        // 1. Environment Movement (Warp effect)
        starField.rotation.z += 0.0005 * gameState.speedMultiplier;
        // Move stars towards camera to simulate speed
        const positions = starField.geometry.attributes.position.array;
        for(let i=2; i<starCount*3; i+=3) {
            positions[i] += 2 * gameState.speedMultiplier; 
            if(positions[i] > 500) positions[i] = -2500; // Reset
        }
        starField.geometry.attributes.position.needsUpdate = true;

        if (!gameState.isPlaying) {
            // Idle animation
            player.rotation.z += 0.005;
            camera.position.x += (mouse.x * 50 - camera.position.x) * 0.05;
            camera.position.y += (mouse.y * 50 - camera.position.y) * 0.05;
            camera.lookAt(0,0,0);
            renderer.render(scene, camera);
            return;
        }

        // 2. Player Movement (Follow Mouse)
        targetX = mouse.x * 250; // Bounds
        targetY = mouse.y * 150; 
        
        // Smooth lerp
        player.position.x += (targetX - player.position.x) * 0.08;
        player.position.y += (targetY - player.position.y) * 0.08;

        // Bank rotation
        player.rotation.z = -player.position.x * 0.005;
        player.rotation.x = -Math.PI/2 - (player.position.y * 0.005);

        // Update trail
        const trailPositions = engineTrail.geometry.attributes.position.array;
        for(let i=(trailCount-1)*3; i>0; i-=3) {
            trailPositions[i] = trailPositions[i-3]; // Shift positions down chain
            trailPositions[i+1] = trailPositions[i-2];
            trailPositions[i+2] = trailPositions[i-1];
        }
        trailPositions[0] = player.position.x;
        trailPositions[1] = player.position.y;
        trailPositions[2] = player.position.z + 12; // Behind engine
        engineTrail.geometry.attributes.position.needsUpdate = true;

        // 3. Spawning Obstacles
        if (frameCount % Math.max(20, 60 - Math.floor(gameState.score/100)) === 0) {
            const obs = new THREE.Mesh(obstacleGeo, obstacleMat);
            
            // Random start position far away
            obs.position.z = -2000;
            obs.position.x = (Math.random() - 0.5) * 600;
            obs.position.y = (Math.random() - 0.5) * 400;
            
            // Random rotation
            obs.userData = {
                rotSpeed: { x: Math.random()*0.05, y: Math.random()*0.05 }
            };

            scene.add(obs);
            obstacles.push(obs);
        }

        // 4. Update Obstacles & Collision
        for (let i = obstacles.length - 1; i >= 0; i--) {
            let obs = obstacles[i];
            
            // Move forward
            obs.position.z += CONFIG.obstacleSpeed * 5 + (gameState.score * 0.01);
            
            // Rotate
            obs.rotation.x += obs.userData.rotSpeed.x;
            obs.rotation.y += obs.userData.rotSpeed.y;

            // Collision Detection
            // Simple distance check (Sphere collider approximation)
            if (obs.position.z > player.position.z - 50 && obs.position.z < player.position.z + 50) {
                const dist = Math.sqrt(
                    Math.pow(obs.position.x - player.position.x, 2) + 
                    Math.pow(obs.position.y - player.position.y, 2)
                );
                
                if (dist < 30) { // Hit radius
                    endGame();
                }
            }

            // Remove if passed camera
            if (obs.position.z > camera.position.z + 100) {
                scene.remove(obs);
                obstacles.splice(i, 1);
                
                // Score up
                gameState.score += 10;
                scoreDisplay.innerText = gameState.score;
            }
        }

        renderer.render(scene, camera);
    }

    animate();

    // Resize Handler
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    // Event Listeners
    document.getElementById('startGameBtn').addEventListener('click', startGame);
    document.getElementById('retryBtn').addEventListener('click', startGame);
});
</script>
@endsection
