<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts: Sci-Fi & Coding -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" href="{{ asset('logojay.png') }}" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;600&family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'hacker-green': '#0f0',
                        'hacker-dim': '#003b00',
                        'hacker-black': '#050505',
                        'cyber-blue': '#00f3ff',
                        'alert-red': '#ff2a2a'
                    },
                    fontFamily: {
                        'mono': ['"Fira Code"', '"Share Tech Mono"', 'monospace'],
                        'display': ['"Orbitron"', 'sans-serif'],
                    },
                    animation: {
                        'spin-slow': 'spin 10s linear infinite',
                        'pulse-fast': 'pulse 0.5s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>

    <style>
        /* 1. CRT & SCREEN EFFECTS */
        body {
            background-color: #000;
            margin: 0;
            overflow: hidden;
            cursor: crosshair;
        }

        /* Scanlines TV Effect */
        .scanlines {
            background: linear-gradient(to bottom,
                    rgba(255, 255, 255, 0),
                    rgba(255, 255, 255, 0) 50%,
                    rgba(0, 0, 0, 0.5) 50%,
                    rgba(0, 0, 0, 0.5));
            background-size: 100% 3px;
            position: fixed;
            inset: 0;
            z-index: 50;
            pointer-events: none;
        }

        /* Vignette & Flicker */
        .screen-overlay {
            position: fixed;
            inset: 0;
            z-index: 51;
            pointer-events: none;
            background: radial-gradient(circle, rgba(0, 0, 0, 0) 60%, rgba(0, 0, 0, 0.8) 100%);
            animation: flicker 0.1s infinite;
        }

        @keyframes flicker {
            0% {
                opacity: 0.95;
            }

            100% {
                opacity: 1;
            }
        }

        /* 2. GLOW TEXT EFFECTS */
        .text-neon {
            text-shadow: 0 0 5px #0f0, 0 0 10px #0f0, 0 0 20px #0f0;
        }

        .text-cyber {
            text-shadow: 0 0 5px #00f3ff, 0 0 10px #00f3ff;
        }

        .text-alert {
            text-shadow: 0 0 5px #ff2a2a, 0 0 10px #ff2a2a;
        }

        /* 3. 3D CARD TRANSFORMATION */
        .perspective-container {
            perspective: 1000px;
        }

        .tilt-card {
            transform-style: preserve-3d;
            transition: transform 0.1s;
        }

        /* 4. ANIMATIONS */
        @keyframes scan-vertical {
            0% {
                top: -5%;
                opacity: 0;
            }

            50% {
                opacity: 1;
            }

            100% {
                top: 105%;
                opacity: 0;
            }
        }

        .scanner-beam {
            position: absolute;
            left: 0;
            width: 100%;
            height: 20px;
            background: linear-gradient(to bottom, transparent, #0f0, transparent);
            opacity: 0.5;
            animation: scan-vertical 3s linear infinite;
            pointer-events: none;
        }

        /* Glitch Animation */
        .glitch-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            display: none;
            z-index: 999;
        }
    </style>
</head>

<body class="text-hacker-green font-mono">

    <!-- AUDIO: KEYBOARD SOUNDS (Optional, browser might block) -->
    <audio id="key-sound" src="https://assets.mixkit.co/active_storage/sfx/2361/2361-preview.mp3"></audio>
    <audio id="access-granted" src="https://assets.mixkit.co/active_storage/sfx/1169/1169-preview.mp3"></audio>

    <!-- LAYERS -->
    <div class="scanlines"></div>
    <div class="screen-overlay"></div>

    <!-- BOOT SEQUENCE (Intro) -->
    <div id="boot-screen"
        class="fixed inset-0 bg-black z-[100] flex items-end p-10 font-mono text-sm sm:text-lg leading-tight">
        <div id="boot-text" class="text-green-500"></div>
    </div>

    <!-- BACKGROUND MATRIX -->
    <canvas id="matrix" class="absolute inset-0 z-0 opacity-20"></canvas>

    <!-- MAIN UI -->
    <div class="relative z-10 w-full h-screen flex flex-col items-center justify-center p-4 perspective-container"
        id="main-container">

        <!-- DECORATIVE HUD CORNERS -->
        <div class="fixed top-6 left-6 w-32 h-32 border-l-2 border-t-2 border-hacker-green/50 rounded-tl-3xl"></div>
        <div class="fixed top-6 right-6 w-32 h-32 border-r-2 border-t-2 border-hacker-green/50 rounded-tr-3xl"></div>
        <div class="fixed bottom-6 left-6 w-32 h-32 border-l-2 border-b-2 border-hacker-green/50 rounded-bl-3xl"></div>
        <div class="fixed bottom-6 right-6 w-32 h-32 border-r-2 border-b-2 border-hacker-green/50 rounded-br-3xl"></div>

        <!-- TOP BAR -->
        <div class="fixed top-6 left-0 w-full text-center">
            <div
                class="inline-block bg-hacker-black border border-hacker-dim px-4 py-1 text-xs tracking-[0.3em] text-hacker-green/70">
                SECURE // ENCRYPTED // 256-BIT
            </div>
        </div>

        <!-- LOGIN CARD (3D TILT EFFECT) -->
        <div id="login-card"
            class="tilt-card relative w-full max-w-4xl bg-black/80 border border-hacker-green/30 p-1 backdrop-blur-sm shadow-[0_0_50px_rgba(0,255,0,0.1)]">

            <!-- Scanner Beam -->
            <div class="scanner-beam"></div>

            <div class="flex flex-col md:flex-row h-full">

                <!-- LEFT SIDE: LOGIN FORM -->
                <div class="w-full md:w-2/3 p-8 md:p-12 border-r border-hacker-green/20 relative overflow-hidden">

                    <!-- Header -->
                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-biohazard text-3xl animate-pulse text-alert-red"></i>
                            <h1 class="text-4xl font-display font-bold text-white tracking-wider">ROOT<span
                                    class="text-hacker-green"> ACCESS</span></h1>
                        </div>
                        <p class="text-xs text-hacker-green/60 tracking-widest border-b border-hacker-dim pb-4">
                            RESTRICTED AREA. UNAUTHORIZED ACCESS IS A FELONY.
                        </p>
                    </div>

                    <!-- Laravel Login Form -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-8 relative z-20">
                        @csrf

                        <!-- Username -->
                        <div class="group">
                            <label class="block text-[10px] uppercase tracking-[0.2em] text-cyber-blue mb-2">Identify
                                User</label>
                            <div
                                class="relative flex items-center border-b border-hacker-dim group-focus-within:border-hacker-green transition-colors">
                                <span class="text-hacker-green mr-3">></span>
                                <input type="text" name="username"
                                    class="w-full bg-transparent text-white font-mono py-2 focus:outline-none uppercase tracking-wider placeholder-gray-700"
                                    placeholder="ENTER_USERNAME" autocomplete="off" onkeydown="playKeySound()">
                                <div
                                    class="absolute right-0 w-2 h-2 bg-hacker-green animate-blink hidden group-focus-within:block">
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="group">
                            <label class="block text-[10px] uppercase tracking-[0.2em] text-cyber-blue mb-2">Security
                                Key</label>
                            <div
                                class="relative flex items-center border-b border-hacker-dim group-focus-within:border-hacker-green transition-colors">
                                <span class="text-hacker-green mr-3">></span>
                                <input type="password" name="password"
                                    class="w-full bg-transparent text-white font-mono py-2 focus:outline-none tracking-widest placeholder-gray-700"
                                    placeholder="••••••••••••" onkeydown="playKeySound()">
                                <i class="fas fa-lock text-xs text-hacker-dim group-focus-within:text-hacker-green"></i>
                            </div>
                        </div>

                        <!-- Buttons Container -->
                        <div class="flex items-center justify-between pt-6">
                            <!-- Tombol Login -->
                            <button type="submit"
                                class="relative overflow-hidden group px-8 py-3 bg-hacker-green/10 border border-hacker-green hover:bg-hacker-green hover:text-black transition-all duration-300">
                                <div
                                    class="absolute inset-0 w-full h-full bg-hacker-green/20 transform -translate-x-full group-hover:translate-x-0 transition-transform duration-300">
                                </div>
                                <span
                                    class="relative z-10 font-bold font-display tracking-widest text-sm flex items-center gap-2">
                                    [ EXECUTE ] <i class="fas fa-terminal"></i>
                                </span>
                            </button>

                            <!-- Forgot PW (Fake Link) -->
                            <a href="#"
                                class="text-[10px] text-gray-500 hover:text-cyber-blue decoration-none border-b border-transparent hover:border-cyber-blue transition-all">
                                LOST_CREDENTIALS?
                            </a>
                        </div>
                    </form>

                    <!-- Decorative Background Number -->
                    <div
                        class="absolute -bottom-10 -right-10 text-[10rem] font-black text-hacker-green/5 pointer-events-none select-none font-display">
                        01
                    </div>
                </div>

                <!-- RIGHT SIDE: BIOMETRIC & STATUS -->
                <div class="w-full md:w-1/3 bg-hacker-black/50 p-8 flex flex-col justify-between relative">

                    <!-- Network Status -->
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-[10px] text-gray-500">
                            <span>SERVER STATUS</span>
                            <span class="text-hacker-green animate-pulse">● ONLINE</span>
                        </div>
                        <div class="h-24 bg-black border border-hacker-dim p-1 relative overflow-hidden">
                            <!-- Fake Graph -->
                            <div class="absolute bottom-0 left-0 w-1 h-4 bg-hacker-green mx-1"></div>
                            <div class="absolute bottom-0 left-2 w-1 h-8 bg-hacker-green mx-1"></div>
                            <div class="absolute bottom-0 left-4 w-1 h-12 bg-hacker-green mx-1"></div>
                            <div class="absolute bottom-0 left-6 w-1 h-6 bg-hacker-green mx-1"></div>
                            <div class="absolute bottom-0 left-8 w-1 h-16 bg-hacker-green mx-1"></div>
                            <div class="absolute bottom-0 left-10 w-1 h-10 bg-hacker-green mx-1 animate-pulse"></div>
                            <div class="w-full border-b border-hacker-dim absolute top-1/2"></div>
                            <div class="text-[8px] text-hacker-green absolute top-1 right-1">TRAFFIC_IN</div>
                        </div>
                    </div>

                    <!-- Fingerprint Scanner Animation -->
                    <div class="flex flex-col items-center justify-center my-6">
                        <div
                            class="relative w-24 h-24 border-2 border-dashed border-hacker-dim rounded-full flex items-center justify-center animate-spin-slow">
                            <i class="fas fa-fingerprint text-4xl text-hacker-green/50 animate-pulse"></i>
                        </div>
                        <div class="mt-2 text-[10px] text-center text-cyber-blue tracking-widest">
                            WAITING FOR BIO-SCAN
                        </div>
                    </div>

                    <!-- HOME BUTTON (ABORT MISSION) -->
                    <div class="mt-auto">
                        <!-- Ini Button Home yang diminta -->
                        <a href="{{ route('home') }}"
                            class="block w-full py-3 border border-alert-red/50 bg-alert-red/5 text-alert-red text-center text-xs font-bold tracking-widest hover:bg-alert-red hover:text-black transition-all duration-300 group">
                            <i class="fas fa-times-circle mr-2"></i> ABORT_SEQUENCE
                        </a>
                        <div class="text-center mt-2 text-[9px] text-gray-600">
                            RETURN TO SURFACE WEB
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- BOTTOM STATUS BAR -->
        <div
            class="fixed bottom-0 left-0 w-full bg-black border-t border-hacker-dim p-2 flex justify-between items-center text-[10px] text-gray-500 font-mono z-40">
            <div class="flex gap-4">
                <span>MEM: 64TB</span>
                <span>CPU: 3%</span>
                <span>ENC: AES-256</span>
            </div>
            <div>
                IP: <span class="text-cyber-blue">192.168.0.X</span> [MASKED]
            </div>
        </div>

    </div>

    <script>
        /* =========================================
           SYSTEM CONFIG & AUDIO ENGINE
           (SFX Generator - No MP3 Files Needed)
           ========================================= */
        const audioCtx = new(window.AudioContext || window.webkitAudioContext)();

        function playSound(type = 'beep') {
            if (audioCtx.state === 'suspended') audioCtx.resume();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            const now = audioCtx.currentTime;

            if (type === 'beep') {
                // Suara ketik standar
                osc.type = 'square';
                osc.frequency.setValueAtTime(800, now);
                osc.frequency.exponentialRampToValueAtTime(100, now + 0.05);
                gain.gain.setValueAtTime(0.03, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 0.05);
                osc.start(now);
                osc.stop(now + 0.05);
            } else if (type === 'alert') {
                // Suara Warning/Error
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(200, now);
                osc.frequency.linearRampToValueAtTime(150, now + 0.3);
                gain.gain.setValueAtTime(0.1, now);
                gain.gain.linearRampToValueAtTime(0, now + 0.3);
                osc.start(now);
                osc.stop(now + 0.3);
            } else if (type === 'access') {
                // Suara Sukses Masuk
                osc.type = 'sine';
                osc.frequency.setValueAtTime(440, now);
                osc.frequency.exponentialRampToValueAtTime(880, now + 0.5);
                gain.gain.setValueAtTime(0.1, now);
                gain.gain.linearRampToValueAtTime(0, now + 1.0);
                osc.start(now);
                osc.stop(now + 1.0);
            } else if (type === 'data') {
                // Suara proses data (glitchy)
                const bufferSize = audioCtx.sampleRate * 0.1;
                const buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
                const data = buffer.getChannelData(0);
                for (let i = 0; i < bufferSize; i++) {
                    data[i] = Math.random() * 2 - 1;
                }
                const noise = audioCtx.createBufferSource();
                noise.buffer = buffer;
                const noiseGain = audioCtx.createGain();
                noiseGain.gain.value = 0.03;
                noise.connect(noiseGain);
                noiseGain.connect(audioCtx.destination);
                noise.start();
                return;
            }

            if (type !== 'data') {
                osc.connect(gain);
                gain.connect(audioCtx.destination);
            }
        }

        /* =========================================
           1. MATRIX RAIN: FULL SCREEN BACKGROUND
           ========================================= */
        const canvas = document.getElementById('matrix');
        if (canvas) {
            const ctx = canvas.getContext('2d');
            let width = canvas.width = window.innerWidth;
            let height = canvas.height = window.innerHeight;

            // Karakter Campuran: Katakana, Angka, Huruf Besar, Simbol
            const chars =
                'アァカサタナハマヤャラワガザダバパイィキシチニヒミリヰギジヂビピウゥクスツヌフムユュルグズブヅプエェケセテネヘメレヱゲゼデベペオォコソトノホモヨョロヲゴゾドボポABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%^&*';
            const charArray = chars.split('');

            const fontSize = 14;
            const columns = width / fontSize;
            const drops = [];

            for (let i = 0; i < columns; i++) {
                drops[i] = Math.random() * -100;
            }

            function drawMatrix() {
                ctx.fillStyle = 'rgba(0, 0, 0, 0.05)'; // Trail effect
                ctx.fillRect(0, 0, width, height);
                ctx.font = 'bold ' + fontSize + 'px monospace';

                for (let i = 0; i < drops.length; i++) {
                    const text = charArray[Math.floor(Math.random() * charArray.length)];

                    // Warna acak: Hijau Matrix atau Putih (kilat)
                    const isBright = Math.random() > 0.98;
                    ctx.fillStyle = isBright ? '#E0FFE0' : '#00FF41';

                    // Efek Glow
                    if (isBright) {
                        ctx.shadowBlur = 8;
                        ctx.shadowColor = "#FFF";
                    } else {
                        ctx.shadowBlur = 0;
                    }

                    ctx.fillText(text, i * fontSize, drops[i] * fontSize);

                    if (drops[i] * fontSize > height && Math.random() > 0.975) {
                        drops[i] = 0;
                    }
                    drops[i]++;
                }
            }

            setInterval(drawMatrix, 35);
            window.addEventListener('resize', () => {
                width = canvas.width = window.innerWidth;
                height = canvas.height = window.innerHeight;
            });
        }

        /* =========================================
           2. UTILS: TEXT & ANIMATION HELPERS
           ========================================= */
        const bootLog = document.getElementById('boot-content') || document.getElementById('boot-text'); // Fallback ID
        const bootScreen = document.getElementById('boot-screen');
        const mainContainer = document.getElementById('login-interface');

        const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

        // Fungsi Ngetik
        async function typeLine(text, color = "text-gray-400", speed = 10, sound = true) {
            if (!bootLog) return;
            const div = document.createElement('div');
            div.className = `${color} font-mono text-xs md:text-sm leading-snug break-words`;

            // Timestamp
            const time = new Date().toLocaleTimeString('en-GB', {
                hour12: false
            }) + "." + Math.floor(Math.random() * 99);
            div.innerHTML = `<span class="text-gray-600 select-none mr-2">[${time}]</span>`;

            const span = document.createElement('span');
            div.appendChild(span);
            bootLog.appendChild(div);

            // Auto scroll
            window.scrollTo(0, document.body.scrollHeight);
            if (bootScreen) bootScreen.scrollTop = bootScreen.scrollHeight;

            for (let i = 0; i < text.length; i++) {
                span.innerHTML += text.charAt(i);
                if (sound && i % 2 === 0) playSound('beep');
                if (bootScreen) bootScreen.scrollTop = bootScreen.scrollHeight;
                window.scrollTo(0, document.body.scrollHeight);
                await sleep(speed);
            }
        }

        // Fungsi Progress Bar
        async function progressBar(label, duration = 1000) {
            const div = document.createElement('div');
            div.className = "text-hacker-green font-bold my-1 text-xs md:text-sm";
            bootLog.appendChild(div);

            const steps = 30;
            const stepTime = duration / steps;

            for (let i = 0; i <= steps; i++) {
                const percent = Math.round((i / steps) * 100);
                const filled = "█".repeat(i);
                const empty = "░".repeat(steps - i);

                div.innerHTML = `${label} [${filled}${empty}] ${percent}%`;

                if (i % 5 === 0) playSound('data'); // Suara glitch data
                if (bootScreen) bootScreen.scrollTop = bootScreen.scrollHeight;
                window.scrollTo(0, document.body.scrollHeight);
                await sleep(stepTime);
            }
            div.innerHTML += " <span class='text-white'>[COMPLETED]</span>";
        }

        // Fungsi Hex Dump
        async function hexDump(lines = 5) {
            const div = document.createElement('div');
            div.className = "text-[10px] text-gray-500 font-mono my-2 opacity-70";
            bootLog.appendChild(div);

            for (let i = 0; i < lines; i++) {
                const addr = '0x' + Math.floor(Math.random() * 16777215).toString(16).toUpperCase().padStart(8, '0');
                let bytes = '';
                for (let j = 0; j < 8; j++) bytes += Math.floor(Math.random() * 255).toString(16).toUpperCase()
                    .padStart(2, '0') + ' ';

                div.innerHTML += `<div>${addr}  ${bytes}  | ...MEM_ALLOC...</div>`;
                playSound('data');
                if (bootScreen) bootScreen.scrollTop = bootScreen.scrollHeight;
                window.scrollTo(0, document.body.scrollHeight);
                await sleep(50);
            }
        }

        /* =========================================
           3. ULTIMATE RPL BOOT SEQUENCE
           ========================================= */
        async function runBootSequence() {
            if (!bootLog) return;

            // 1. BIOS & HARDWARE CHECK
            await sleep(500);
            await typeLine("RPL_BIOS_LEGACY V.10.2 INITIALIZING...", "text-white font-bold", 20);
            await sleep(200);
            await typeLine("CHECKING CPU INTEGRITY... 16 CORES DETECTED [OK]");
            await typeLine("CHECKING RAM... 32GB DDR5 ALLOCATED [OK]");
            await hexDump(4);

            // 2. NETWORK PENETRATION
            await typeLine("SCANNING NETWORK PORTS...", "text-cyan-400");
            await sleep(300);
            await typeLine("WARNING: FIREWALL DETECTED ON PORT 443", "text-red-500 font-bold", 5);
            playSound('alert');
            await sleep(400);
            await typeLine("INITIATING BRUTE-FORCE PROTOCOL...", "text-yellow-400");
            await progressBar("CRACKING_FIREWALL", 1500);
            await typeLine("SUCCESS: FIREWALL BYPASSED. ROOT ACCESS GRANTED.", "text-green-400");

            // 3. RPL SPESIFIC JARGON (The Cool Part)
            await sleep(300);
            await typeLine("> git clone https://github.com/IJAYY19", "text-white");
            await typeLine("CLONING REPOSITORY...", "text-gray-400", 5, false);
            await sleep(600);

            await typeLine("INSTALLING DEPENDENCIES (npm install)...", "text-yellow-400");
            await hexDump(3); // Efek loading data banyak

            await typeLine("Compiling Source Code...", "text-blue-400");
            const libraries = ["React_Core", "Vue_Runtime", "Tailwind_Config", "Node_Server", "Python_Script"];
            for (let lib of libraries) {
                await typeLine(`> Building module: ${lib}... [OK]`, "text-gray-500", 2, false);
                await sleep(100);
            }

            // 4. DATABASE & SECURITY
            await typeLine("CONNECTING TO SQL DATABASE...", "text-purple-400");
            await typeLine("INJECTING SQL QUERY: 'SELECT * FROM users WHERE role=admin'", "text-gray-300");
            await sleep(500);
            await typeLine("204 ROWS AFFECTED.", "text-green-400");

            // 5. FINALIZATION
            await progressBar("DECRYPTING_USER_INTERFACE", 1200);
            await typeLine("BYPASSING JWT TOKEN AUTHENTICATION...", "text-red-400");
            await sleep(400);
            await typeLine("ACCESS TOKEN VERIFIED.", "text-green-500 font-bold");

            // 6. ASCII ART & LAUNCH
            const ascii = document.createElement('pre');
            ascii.className =
                "text-green-500 font-bold text-[8px] md:text-[10px] leading-none mt-4 mb-6 select-none animate-pulse";
            ascii.innerText = `
  ██████╗ ██████╗ ██╗     
  ██╔══██╗██╔══██╗██║     
  ██████╔╝██████╔╝██║     
  ██╔══██╗██╔═══╝ ██║     
  ██║  ██║██║     ███████╗
  ╚═╝  ╚═╝╚═╝     ╚══════╝
   SOFTWARE ENGINEERING
        `;
            bootLog.appendChild(ascii);
            if (bootScreen) bootScreen.scrollTop = bootScreen.scrollHeight;
            window.scrollTo(0, document.body.scrollHeight);

            playSound('access');
            await typeLine("SYSTEM READY. LAUNCHING GUI...", "text-white blink");
            await sleep(1000);

            // 7. REMOVE BOOT SCREEN
            finishBoot();
        }

        function finishBoot() {
            if (bootScreen) {
                // Efek TV Mati (Gepeng Horizontal)
                bootScreen.style.transition = "transform 0.4s ease-in-out, opacity 0.4s";
                bootScreen.style.transform = "scaleY(0.005) scaleX(1)";

                setTimeout(() => {
                    bootScreen.style.width = "0%";
                    bootScreen.style.opacity = "0";

                    // Tampilkan Form Login
                    if (mainContainer) {
                        mainContainer.style.opacity = 1;
                        mainContainer.style.transform = "scale(1)";
                    }

                    setTimeout(() => {
                        bootScreen.style.display = 'none';
                    }, 200);
                }, 400);
            }
        }

        // START
        window.onload = runBootSequence;

        /* =========================================
           4. 3D CARD TILT EFFECT (MOUSE INTERACTION)
           ========================================= */
        const card = document.querySelector('.hud-border'); // Target border HUD
        if (card) {
            document.addEventListener('mousemove', (e) => {
                const xAxis = (window.innerWidth / 2 - e.pageX) / 30;
                const yAxis = (window.innerHeight / 2 - e.pageY) / 30;
                card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
                card.style.transition = 'none';
            });

            document.addEventListener('mouseleave', () => {
                card.style.transition = 'transform 0.5s ease';
                card.style.transform = `rotateY(0deg) rotateX(0deg)`;
            });
        }
    </script>
</body>

</html>
