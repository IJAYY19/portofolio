<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $heroTitle ?? 'My Portfolio' }}</title>
    <link rel="icon" href="{{ asset('logojay.png') }}" type="image/x-icon">

    @vite('resources/css/app.css')

    <!-- 1. FONT MODERN (Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Background Pattern (Dot Grid) */
        .bg-dots {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .dark .bg-dots {
            background-image: radial-gradient(#334155 1px, transparent 1px);
        }

        /* Custom Animations */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 7s infinite;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* SCROLLBAR HIDDEN (TAPI TETAP BISA SCROLL) */
        /* Untuk Firefox */
        html,
        body,
        div {
            scrollbar-width: none;
        }

        /* Untuk Chrome, Edge, Safari */
        ::-webkit-scrollbar {
            display: none;
            width: 0;
            background: transparent;
        }

        /* Memastikan container scroll tetap jalan */
        .overflow-y-auto,
        .overflow-x-auto {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        /* 3D CSS Setup */
        .perspective-1000 {
            perspective: 1000px;
        }

        .transform-style-3d {
            transform-style: preserve-3d;
        }

        .translate-z-20 {
            transform: translateZ(20px);
        }

        .translate-z-50 {
            transform: translateZ(50px);
        }
    </style>
</head>

<body
    class="bg-gray-50 text-gray-800 antialiased dark:bg-[#0b1120] dark:text-gray-200 transition-colors duration-500 overflow-x-hidden relative">

    <!-- BACKGROUND DECORATION (Dynamic Living Background) -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <!-- 1. Dot Pattern Overlay -->
        <div
            class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 dark:opacity-10 mix-blend-soft-light">
        </div>

        <!-- 2. Animated Blobs (Orbs) -->
        <div
            class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-blue-400/20 dark:bg-blue-600/10 rounded-full blur-[100px] animate-blob mix-blend-multiply dark:mix-blend-screen">
        </div>
        <div
            class="absolute top-[20%] right-[-10%] w-[400px] h-[400px] bg-purple-400/20 dark:bg-purple-600/10 rounded-full blur-[100px] animate-blob animation-delay-2000 mix-blend-multiply dark:mix-blend-screen">
        </div>
        <div
            class="absolute bottom-[-10%] left-[20%] w-[600px] h-[600px] bg-indigo-400/20 dark:bg-indigo-600/10 rounded-full blur-[100px] animate-blob animation-delay-4000 mix-blend-multiply dark:mix-blend-screen">
        </div>

        <!-- 3. Gradient Fade -->
        <div
            class="absolute inset-0 bg-gradient-to-b from-transparent via-white/50 to-white dark:via-[#0b1120]/50 dark:to-[#0b1120]">
        </div>
    </div>

    <!-- NAVBAR (GOD MODE: AEROSPACE HUD) -->
<nav class="fixed w-full z-50 top-0 transition-all duration-500 ease-in-out font-sans" id="navbar">

    <!-- 1. READING PROGRESS BAR (Top Edge) -->
    <div class="absolute top-0 left-0 h-[2px] w-0 bg-gradient-to-r from-blue-500 via-purple-500 to-cyan-500 z-50 transition-all duration-100 ease-out" id="progress-bar"></div>

    <!-- 2. GLASS LAYER BACKGROUND -->
    <div class="absolute inset-0 bg-white/80 dark:bg-[#050505]/80 backdrop-blur-2xl border-b border-gray-200/50 dark:border-white/5 shadow-sm transition-colors duration-500 supports-[backdrop-filter]:bg-opacity-60"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex justify-between h-20 items-center">

            <!-- A. LOGO BRANDING (Cyber Style) -->
            <a href="#" class="group flex items-center gap-3 relative z-10">
                <div class="relative w-10 h-10 flex items-center justify-center overflow-hidden rounded-xl bg-gray-900 dark:bg-white shadow-lg transition-transform duration-300 group-hover:scale-105 group-hover:rotate-3">
                    <!-- Rotating Gradient Border -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-blue-600 to-purple-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <span class="relative z-10 text-white dark:text-black font-black text-xl">J</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold tracking-tight text-gray-900 dark:text-white leading-none">
                        Jaycblee<span class="text-blue-500">.</span>
                    </span>
                    <span class="text-[9px] font-mono text-gray-500 uppercase tracking-widest group-hover:text-blue-500 transition-colors">
                        Portfolio V.2
                    </span>
                </div>
            </a>

            <!-- B. COMMAND PALETTE SEARCH (Center) -->
            <div class="hidden md:flex flex-1 max-w-sm mx-auto relative group z-10 px-6">
                <div class="relative w-full">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 group-focus-within:text-blue-500 transition-colors text-xs"></i>
                    </div>
                    <input type="text" id="searchInput"
                        class="block w-full pl-9 pr-12 py-2 bg-gray-100/50 dark:bg-white/5 border border-gray-200 dark:border-white/10 rounded-lg text-sm text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-transparent transition-all shadow-inner font-mono"
                        placeholder="Search...">
                    
                    <!-- Shortcut Badge (Cmd+K Style) -->
                    <div class="absolute inset-y-0 right-2 flex items-center pointer-events-none">
                        <kbd class="inline-flex items-center border border-gray-200 dark:border-gray-700 rounded px-1.5 text-[10px] font-sans font-medium text-gray-400 bg-gray-50 dark:bg-gray-800">
                            /
                        </kbd>
                    </div>

                    <!-- Loading Spinner (Hidden by default) -->
                    <div id="searchLoading" class="absolute inset-y-0 right-10 flex items-center hidden">
                        <i class="fas fa-circle-notch fa-spin text-blue-500 text-xs"></i>
                    </div>
                </div>

                <!-- Dropdown Results -->
                <div id="searchResults" class="absolute top-full left-0 right-0 mt-2 mx-6 w-full bg-white dark:bg-[#0f172a] rounded-xl shadow-2xl border border-gray-100 dark:border-white/10 overflow-hidden hidden animate-fade-in-up z-50">
                    <!-- Results populated by JS -->
                </div>
            </div>

            <!-- C. RIGHT MENU (HUD CONTROLS) -->
            <div class="hidden md:flex items-center gap-5 z-10">

                <!-- 1. System Status (Clock & Net) -->
                <div class="hidden xl:flex flex-col items-end mr-2">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse shadow-[0_0_8px_#22c55e]"></span>
                        <span id="public-clock" class="text-xs font-mono font-bold text-gray-700 dark:text-white">00:00:00</span>
                    </div>
                    <span class="text-[9px] font-mono text-gray-400">SYS_ONLINE</span>
                </div>

                <!-- 2. Divider -->
                <div class="h-8 w-px bg-gray-200 dark:bg-white/10"></div>

                <!-- 3. Navigation Links -->
                <div class="flex items-center gap-1">
                    <a href="#projects" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 rounded-lg transition-all">
                        Works
                    </a>
                    <a href="#blog" class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 rounded-lg transition-all">
                        Journal
                    </a>
                </div>

                <!-- 4. Theme Toggle (Futuristic Switch) -->
                <button id="theme-toggle" type="button" class="group relative w-10 h-10 flex items-center justify-center rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 hover:border-blue-500/50 transition-all overflow-hidden">
                    <div class="absolute inset-0 bg-blue-500/10 scale-0 group-hover:scale-100 transition-transform rounded-xl"></div>
                    <i id="sun-icon" class="fas fa-sun text-yellow-500 text-sm absolute transition-all duration-500 rotate-0 opacity-100 dark:-rotate-90 dark:opacity-0"></i>
                    <i id="moon-icon" class="fas fa-moon text-blue-300 text-sm absolute transition-all duration-500 rotate-90 opacity-0 dark:rotate-0 dark:opacity-100"></i>
                </button>

                <!-- 5. ACTION BUTTON (Dynamic Auth) -->
                @auth
                    <!-- LOGGED IN: Dashboard Pill -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 pl-1 pr-4 py-1 bg-gray-100 dark:bg-white/10 rounded-full border border-gray-200 dark:border-white/10 hover:border-blue-500 transition-all group">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center text-white shadow-lg text-xs font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span class="text-xs font-bold text-gray-700 dark:text-gray-200 group-hover:text-blue-500 transition-colors">
                            Dashboard
                        </span>
                    </a>
                @else
                    <!-- GUEST: Hire Me / Login -->
                    @if (isset($isAvailable) && $isAvailable)
                        <a href="#contact" class="relative inline-flex items-center justify-center px-6 py-2 overflow-hidden font-mono font-medium text-white transition-all duration-300 bg-black dark:bg-white dark:text-black rounded-lg group hover:shadow-[0_0_20px_rgba(59,130,246,0.5)]">
                            <span class="absolute w-0 h-0 transition-all duration-500 ease-out bg-blue-600 rounded-full group-hover:w-56 group-hover:h-56 opacity-20"></span>
                            <span class="relative flex items-center gap-2 text-xs uppercase tracking-wider">
                                Hire Me <i class="fas fa-bolt text-yellow-400"></i>
                            </span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 dark:border-white/10 text-gray-400 hover:text-white hover:border-white/30 transition-all" title="Admin Access">
                            <i class="fas fa-fingerprint"></i>
                        </a>
                    @endif
                @endauth

            </div>
        </div>
    </div>
</nav>

    <!-- HERO SECTION (Final Upgrade: Holographic Code Reactor) -->
    <section id="home"
        class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-gray-50 dark:bg-[#09090b] transition-colors duration-500">

        <!-- 1. Technical Background (Grid & Glows) -->
        <div class="absolute inset-0 pointer-events-none">
            <!-- Grid Pattern -->
            <div
                class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]">
            </div>

            <!-- Ambient Blobs -->
            <div
                class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-96 h-96 bg-blue-500/20 rounded-full blur-[100px]">
            </div>
            <div
                class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-96 h-96 bg-purple-500/20 rounded-full blur-[100px]">
            </div>
        </div>

        <!-- 2. Custom Advanced Animations -->
        <style>
            /* Base Scanning Animation */
            @keyframes scan {

                0%,
                100% {
                    top: 0%;
                    opacity: 0;
                }

                50% {
                    opacity: 1;
                }

                100% {
                    top: 100%;
                    opacity: 0;
                }
            }

            /* HUD Rotation */
            @keyframes spin-slow {
                100% {
                    transform: rotate(360deg);
                }
            }

            @keyframes spin-reverse {
                100% {
                    transform: rotate(-360deg);
                }
            }

            /* Floating Effect */
            @keyframes float-slow {

                0%,
                100% {
                    transform: translateY(0px);
                }

                50% {
                    transform: translateY(-20px);
                }
            }

            /* Utility Classes */
            .scan-line {
                animation: scan 3s cubic-bezier(0.4, 0, 0.2, 1) infinite;
                background: linear-gradient(to bottom, transparent, #3b82f6, transparent);
            }

            .tech-float {
                animation: float-slow 6s ease-in-out infinite;
            }

            .spin-60 {
                animation: spin-slow 60s linear infinite;
            }

            .spin-40-rev {
                animation: spin-reverse 40s linear infinite;
            }

            /* Agar icon tetap tegak saat orbit berputar */
            .icon-fix {
                animation: spin-reverse 60s linear infinite;
            }

            .icon-fix-inner {
                animation: spin-slow 40s linear infinite;
            }
        </style>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-col-reverse lg:flex-row items-center gap-16 lg:gap-24">

                <!-- =======================
                 KOLOM KIRI (DATA USER)
                 ======================= -->
                <div class="lg:w-1/2 text-center lg:text-left relative z-20">

                    <!-- Status Badge (Terminal Style) -->
                    <div
                        class="reveal inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 backdrop-blur-md shadow-sm mb-8 hover:border-blue-500/50 transition-colors group cursor-default">
                        <div class="relative flex h-2.5 w-2.5">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                        </div>
                        <span
                            class="text-xs font-mono font-bold text-gray-600 dark:text-gray-300 uppercase tracking-widest group-hover:text-blue-500 transition-colors">
                            System Online & Ready
                        </span>
                    </div>

                    <!-- Hero Title -->
                    <h1
                        class="reveal delay-100 text-5xl md:text-7xl lg:text-8xl font-black text-gray-900 dark:text-white leading-[1.1] mb-6 tracking-tight">
                        {{ explode(' ', $heroTitle ?? "I'M SARITA")[0] }} <br>
                        <span class="relative inline-block">
                            <span
                                class="absolute -inset-2 bg-gradient-to-r from-blue-600 to-purple-600 blur-2xl opacity-20"></span>
                            <span
                                class="relative text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-400 dark:to-purple-500">
                                {{ substr(strstr($heroTitle ?? "I'M SARITA", ' '), 1) }}
                            </span>
                        </span>
                    </h1>

                    <!-- Typewriter -->
                    <div class="reveal delay-200 flex flex-col items-center lg:items-start gap-4 mb-8">
                        <div
                            class="inline-block px-4 py-1.5 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 font-mono text-sm font-bold border border-blue-200 dark:border-blue-500/20">
                            &lt;Role&gt; <span id="typewriter" class="text-gray-900 dark:text-white"></span>
                            &lt;/Role&gt;
                        </div>
                    </div>

                    <p
                        class="reveal delay-300 text-lg text-gray-600 dark:text-gray-400 mb-10 leading-relaxed max-w-lg mx-auto lg:mx-0 font-light">
                        {{ $heroDesc ?? 'Menciptakan pengalaman digital yang unik, fungsional, dan estetik.' }}
                    </p>

                    <!-- Action Buttons -->
                    <div
                        class="reveal delay-300 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="#projects"
                            class="relative group w-full sm:w-auto px-8 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-2xl font-bold shadow-lg shadow-blue-500/20 overflow-hidden transition-all hover:scale-105 hover:shadow-blue-500/40">
                            <div
                                class="absolute inset-0 w-full h-full bg-gradient-to-r from-blue-600 via-purple-600 to-blue-600 bg-[length:200%_auto] animate-[gradient_3s_linear_infinite] opacity-0 group-hover:opacity-10 transition-opacity">
                            </div>
                            <span class="relative flex items-center justify-center gap-2">
                                Explore Works <i
                                    class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </span>
                        </a>

                        <a href="{{ asset('cvjay.pdf') }}" download
                            class="w-full sm:w-auto px-8 py-4 bg-transparent border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-2xl font-bold hover:bg-gray-50 dark:hover:bg-white/5 transition-all flex items-center justify-center gap-2 group">
                            <i class="fas fa-download group-hover:-translate-y-1 transition-transform"></i>
                            <span>Download CV</span>
                        </a>
                    </div>
                </div>

                <!-- =======================
                 KOLOM KANAN (MAXIMAL ORBIT SYSTEM)
                 ======================= -->
                <div class="lg:w-1/2 relative reveal delay-200 flex justify-center items-center perspective-1000">

                    <!-- Container Utama Floating -->
                    <div
                        class="relative w-[350px] h-[350px] md:w-[550px] md:h-[550px] flex items-center justify-center tech-float">

                        <!-- LAYER 0: Background Energy Field -->
                        <div
                            class="absolute inset-0 bg-blue-600/5 dark:bg-blue-500/5 rounded-full blur-[80px] animate-pulse">
                        </div>
                        <div
                            class="absolute inset-20 bg-purple-600/5 dark:bg-purple-500/5 rounded-full blur-[60px] animate-pulse delay-700">
                        </div>

                        <!-- LAYER 1: DECORATIVE SYNTAX (Floating Cards) -->
                        <!-- Code Card: PHP -->
                        <div
                            class="absolute top-0 right-8 p-3 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md rounded-xl border border-gray-200 dark:border-gray-700 shadow-2xl z-0 transform rotate-12 opacity-80 hidden md:block transition-transform hover:scale-110 hover:rotate-0 duration-300">
                            <div class="flex gap-1 mb-2">
                                <div class="w-2 h-2 rounded-full bg-red-400"></div>
                                <div class="w-2 h-2 rounded-full bg-yellow-400"></div>
                                <div class="w-2 h-2 rounded-full bg-green-400"></div>
                            </div>
                            <code class="text-[10px] font-mono text-gray-600 dark:text-blue-300">
                                <span class="text-purple-500 dark:text-purple-400">&lt;?php</span><br>
                                <span class="text-blue-600 dark:text-blue-400">echo</span> <span
                                    class="text-green-600 dark:text-green-400">"Hello World"</span>;
                            </code>
                        </div>
                        <!-- Code Card: JS Object -->
                        <div
                            class="absolute bottom-10 left-0 p-3 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md rounded-xl border border-gray-200 dark:border-gray-700 shadow-2xl z-0 transform -rotate-6 opacity-80 hidden md:block transition-transform hover:scale-110 hover:rotate-0 duration-300">
                            <code class="text-[10px] font-mono text-gray-600 dark:text-yellow-100">
                                <span class="text-purple-600 dark:text-purple-400">const</span> <span
                                    class="text-blue-600 dark:text-blue-400">skill</span> = {<br>
                                &nbsp;&nbsp;type: <span
                                    class="text-green-600 dark:text-green-400">"Fullstack"</span><br>
                                };
                            </code>
                        </div>

                        <!-- LAYER 2: ORBIT LUAR (Infrastructure) -->
                        <div
                            class="absolute w-full h-full border border-dashed border-gray-300 dark:border-gray-700/50 rounded-full spin-60">
                            <!-- Node 1: Laravel -->
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 icon-fix">
                                <div
                                    class="w-14 h-14 bg-white dark:bg-[#18181b] rounded-2xl border border-red-500/20 shadow-[0_4px_20px_rgba(239,68,68,0.2)] flex items-center justify-center group hover:scale-110 transition-transform cursor-pointer">
                                    <i class="fab fa-laravel text-red-600 text-2xl group-hover:animate-bounce"></i>
                                </div>
                            </div>
                            <!-- Node 2: Database -->
                            <div class="absolute bottom-[20%] right-[6%] icon-fix">
                                <div
                                    class="w-12 h-12 bg-white dark:bg-[#18181b] rounded-2xl border border-yellow-500/20 shadow-[0_4px_20px_rgba(234,179,8,0.2)] flex items-center justify-center hover:scale-110 transition-transform">
                                    <i class="fas fa-database text-yellow-600 dark:text-yellow-500 text-xl"></i>
                                </div>
                            </div>
                            <!-- Node 3: GitHub -->
                            <div class="absolute bottom-[20%] left-[6%] icon-fix">
                                <div
                                    class="w-12 h-12 bg-white dark:bg-[#18181b] rounded-2xl border border-gray-500/20 shadow-[0_4px_20px_rgba(100,100,100,0.2)] flex items-center justify-center hover:scale-110 transition-transform">
                                    <i class="fab fa-github text-gray-800 dark:text-white text-2xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- LAYER 3: ORBIT DALAM (Tools & Frontend) -->
                        <div
                            class="absolute w-[65%] h-[65%] border border-gray-200 dark:border-gray-700/30 rounded-full spin-40-rev">
                            <!-- Node 4: React -->
                            <div class="absolute top-1/2 -right-5 -translate-y-1/2 icon-fix-inner">
                                <div
                                    class="w-12 h-12 bg-white dark:bg-[#18181b] rounded-full border border-cyan-400/30 shadow-[0_0_15px_rgba(34,211,238,0.2)] flex items-center justify-center hover:scale-110 transition-transform">
                                    <i
                                        class="fab fa-react text-cyan-500 dark:text-cyan-400 text-2xl animate-[spin_10s_linear_infinite]"></i>
                                </div>
                            </div>
                            <!-- Node 5: VS Code -->
                            <div class="absolute top-1/2 -left-5 -translate-y-1/2 icon-fix-inner">
                                <div
                                    class="w-10 h-10 bg-white dark:bg-[#18181b] rounded-full border border-blue-500/30 shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                    <i class="fas fa-code text-blue-600 dark:text-blue-400 text-sm"></i>
                                </div>
                            </div>
                            <!-- Node 6: Figma -->
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 icon-fix-inner">
                                <div
                                    class="w-10 h-10 bg-white dark:bg-[#18181b] rounded-full border border-purple-500/30 shadow-lg flex items-center justify-center hover:scale-110 transition-transform">
                                    <i class="fab fa-figma text-purple-500 text-sm"></i>
                                </div>
                            </div>
                        </div>

                        <!-- LAYER 4: CENTER HUD & PROFILE (The Core) -->
                        <div class="relative w-[48%] h-[48%] z-10">

                            <!-- HUD: Rotating Brackets (Efek Bidikan Kamera) -->
                            <div
                                class="absolute inset-0 border-2 border-transparent border-t-blue-500/50 border-b-blue-500/50 rounded-full animate-[spin_10s_linear_infinite]">
                            </div>
                            <div
                                class="absolute -inset-2 border border-transparent border-l-purple-500/30 border-r-purple-500/30 rounded-full animate-[spin_15s_linear_infinite_reverse]">
                            </div>

                            <!-- Wadah Foto -->
                            <div
                                class="relative w-full h-full rounded-full overflow-hidden border-4 border-white dark:border-[#0b1120] shadow-2xl group bg-gray-100 dark:bg-gray-800">
                                @if (isset($heroImage) && $heroImage)
                                    <img src="{{ asset('storage/' . $heroImage) }}" alt="Hero Profile"
                                        class="w-full h-full object-cover transform scale-100 group-hover:scale-110 transition-transform duration-700 ease-out">
                                @else
                                    <img src="https://via.placeholder.com/500" alt="Placeholder"
                                        class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500">
                                @endif

                                <!-- Efek: Radar Scan (Garis Biru Turun Naik) -->
                                <div
                                    class="absolute inset-0 w-full h-1 bg-blue-400/50 blur-[4px] scan-line pointer-events-none">
                                </div>

                                <!-- Efek: Overlay Data saat Hover -->
                                <div
                                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center text-center backdrop-blur-[2px]">
                                    <span class="text-blue-400 text-3xl mb-2"><i
                                            class="fas fa-fingerprint"></i></span>
                                    <p class="text-white font-mono text-xs tracking-[0.2em] font-bold">ACCESS GRANTED
                                    </p>
                                    <p class="text-gray-400 text-[10px] mt-1 font-mono">ID: ADMIN-01</p>
                                </div>
                            </div>

                            <!-- Floating Status Badge (Bawah Foto) -->
                            <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-max z-20">
                                <div
                                    class="flex items-center gap-2 px-3 py-1.5 bg-white/90 dark:bg-gray-900/90 backdrop-blur-xl border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl">
                                    <span class="relative flex h-2 w-2">
                                        <span
                                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                    </span>
                                    <span
                                        class="text-[10px] font-mono font-bold text-gray-700 dark:text-gray-200 uppercase tracking-widest">
                                        Compiling...
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION: SKILLS (GOD MODE: HOLOGRAPHIC DATA CRYSTALS) -->
    <section id="skills" class="py-32 relative z-10 overflow-hidden bg-[#050505]">

        <!-- 1. BACKGROUND ENVIRONMENT (DEEP SPACE SERVER) -->
        <div class="absolute inset-0 pointer-events-none">
            <!-- Floor Grid (Perspective) -->
            <div
                class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:40px_40px] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)]">
            </div>

            <!-- Ambient Energy Sources -->
            <div
                class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[120px] animate-pulse">
            </div>
            <div
                class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[120px] animate-pulse delay-1000">
            </div>
        </div>

        <!-- 2. CUSTOM CSS UTILITIES -->
        <style>
            .glass-crystal {
                background: linear-gradient(135deg, rgba(255, 255, 255, 0.03) 0%, rgba(255, 255, 255, 0.01) 100%);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.05);
                box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            }

            /* Efek Kilatan Cahaya saat Hover (Sheen) */
            .sheen-effect {
                position: absolute;
                top: 0;
                left: -100%;
                width: 50%;
                height: 100%;
                background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.1), transparent);
                transform: skewX(-25deg);
                transition: left 0.5s;
            }

            .group:hover .sheen-effect {
                left: 150%;
                transition: left 0.7s ease-in-out;
            }

            /* Floating Animation */
            @keyframes float-card {

                0%,
                100% {
                    transform: translateY(0);
                }

                50% {
                    transform: translateY(-10px);
                }
            }

            .animate-float-card {
                animation: float-card 6s ease-in-out infinite;
            }
        </style>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-20">

            <!-- HEADER (TERMINAL STYLE) -->
            <div class="text-center mb-24 reveal">
                <div
                    class="inline-flex items-center gap-3 mb-6 px-4 py-2 rounded-full border border-gray-800 bg-gray-900/50 backdrop-blur-md">
                    <span class="flex h-2 w-2 relative">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-500"></span>
                    </span>
                    <span
                        class="text-xs font-mono text-cyan-400 uppercase tracking-[0.3em]">System_Modules_Loaded</span>
                </div>

                <h2 class="text-5xl md:text-6xl font-black text-white mb-6 tracking-tight">
                    Tools/ <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-cyan-400 to-purple-500 drop-shadow-[0_0_10px_rgba(34,211,238,0.5)]">
                        System Skills</span>
                </h2>
            </div>

            <!-- GRID SKILLS (CRYSTAL CARDS) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($skills as $index => $skill)
                    <!-- ITEM CARD -->
                    <!-- Animation Delay staggered based on index for wave effect -->
                    <div class="group relative reveal animate-float-card"
                        style="animation-delay: {{ $index * 0.2 }}s">

                        <!-- 1. BACK GLOW (NEON AURA) - Muncul saat hover -->
                        <div
                            class="absolute -inset-0.5 bg-gradient-to-br from-cyan-500 to-purple-600 rounded-2xl blur opacity-0 group-hover:opacity-70 transition duration-500 group-hover:duration-200">
                        </div>

                        <!-- 2. MAIN CRYSTAL BODY -->
                        <div
                            class="relative h-full glass-crystal rounded-2xl p-6 overflow-hidden transition-all duration-300 group-hover:transform group-hover:-translate-y-2 group-hover:shadow-[0_0_30px_rgba(6,182,212,0.3)]">

                            <!-- Sheen Animation Layer -->
                            <div class="sheen-effect pointer-events-none"></div>

                            <!-- DECORATION: Top Bar HUD -->
                            <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-3">
                                <div class="flex gap-1">
                                    <div
                                        class="w-1.5 h-1.5 rounded-full bg-red-500/50 group-hover:bg-red-500 transition-colors">
                                    </div>
                                    <div
                                        class="w-1.5 h-1.5 rounded-full bg-yellow-500/50 group-hover:bg-yellow-500 transition-colors">
                                    </div>
                                    <div
                                        class="w-1.5 h-1.5 rounded-full bg-green-500/50 group-hover:bg-green-500 transition-colors">
                                    </div>
                                </div>
                                <div
                                    class="text-[9px] font-mono text-gray-500 group-hover:text-cyan-400 transition-colors">
                                    v.{{ rand(1, 9) }}.{{ rand(0, 9) }}.{{ rand(0, 9) }}
                                </div>
                            </div>

                            <!-- CONTENT: Icon & Info -->
                            <div class="flex flex-col items-center relative z-10">

                                <!-- Icon Wrapper with Spinning Reactor Ring -->
                                <div class="relative w-24 h-24 mb-6 flex items-center justify-center">
                                    <!-- Ring Background -->
                                    <div
                                        class="absolute inset-0 border border-dashed border-gray-700 rounded-full animate-[spin_10s_linear_infinite] group-hover:border-cyan-500/50 transition-colors">
                                    </div>
                                    <div class="absolute inset-2 border border-gray-800 rounded-full"></div>

                                    <!-- Main Icon -->
                                    <div
                                        class="relative z-10 p-4 bg-[#0a0a0a] rounded-full border border-gray-800 shadow-xl group-hover:scale-110 transition-transform duration-500">
                                        <img src="{{ asset('storage/' . $skill->icon) }}"
                                            class="w-10 h-10 object-contain drop-shadow-[0_0_15px_rgba(255,255,255,0.2)]"
                                            alt="{{ $skill->name }}">
                                    </div>

                                    <!-- Floating Code Particle Effect (Decoration) -->
                                    <div
                                        class="absolute -right-4 -top-2 text-[8px] font-mono text-purple-400 opacity-0 group-hover:opacity-100 transform translate-y-2 group-hover:translate-y-0 transition-all duration-500">
                                        &lt;/&gt;
                                    </div>
                                </div>

                                <!-- Skill Name -->
                                <h4
                                    class="text-xl font-bold text-white mb-1 tracking-wide group-hover:text-cyan-400 transition-colors">
                                    {{ $skill->name }}
                                </h4>

                                <!-- Hidden Code Snippet (Reveals on Hover) -->
                                <div
                                    class="h-0 group-hover:h-6 overflow-hidden transition-all duration-300 ease-out mb-4">
                                    <p class="text-[10px] font-mono text-gray-400 text-center">
                                        <span class="text-purple-400">import</span> {
                                        {{ str_replace(' ', '', $skill->name) }} } <span
                                            class="text-purple-400">from</span> 'lib';
                                    </p>
                                </div>

                                <!-- Advanced Progress Bar -->
                                <div class="w-full mt-2">
                                    <div
                                        class="flex justify-between text-[10px] font-mono text-gray-400 mb-1.5 uppercase tracking-wider">
                                        <span>Proficiency</span>
                                        <span
                                            class="text-cyan-400 group-hover:animate-pulse">{{ $skill->percentage }}%</span>
                                    </div>
                                    <div class="relative w-full h-2 bg-gray-800 rounded-full overflow-hidden">
                                        <!-- Grid Background inside bar -->
                                        <div
                                            class="absolute inset-0 bg-[linear-gradient(90deg,transparent_2px,#000_2px)] bg-[size:4px_100%] opacity-30 z-10">
                                        </div>

                                        <!-- Fill Bar -->
                                        <div class="h-full bg-gradient-to-r from-blue-600 via-cyan-500 to-purple-600 relative group-hover:shadow-[0_0_15px_rgba(6,182,212,0.8)] transition-all duration-1000 ease-out transform -translate-x-full group-hover:translate-x-0"
                                            style="width: {{ $skill->percentage }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- DECORATION: Holographic Corner -->
                            <div
                                class="absolute bottom-0 right-0 p-4 opacity-50 group-hover:opacity-100 transition-opacity">
                                <i
                                    class="fas fa-cube text-white/10 group-hover:text-cyan-500/50 text-4xl transform rotate-12"></i>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION: PORTFOLIO (GOD MODE: QUANTUM PROJECT ARCHIVES) -->
    <section id="projects" class="py-32 relative z-10 overflow-hidden bg-[#050505]">

        <!-- 1. BACKGROUND ENVIRONMENT (CYBERSPACE) -->
        <div class="absolute inset-0 pointer-events-none">
            <!-- Deep Grid -->
            <div
                class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:40px_40px] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_0%,#000_70%,transparent_100%)]">
            </div>

            <!-- Ambient Nebulas -->
            <div
                class="absolute top-0 right-0 w-[600px] h-[600px] bg-cyan-600/5 rounded-full blur-[120px] animate-pulse">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-purple-600/5 rounded-full blur-[120px] animate-pulse delay-1000">
            </div>
        </div>

        <!-- 2. CUSTOM CSS UTILITIES -->
        <style>
            .glass-panel {
                background: rgba(15, 23, 42, 0.6);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.05);
                box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.5), 0 10px 30px -10px rgba(0, 0, 0, 0.5);
            }

            /* Scanline Effect pada Gambar */
            .scanlines {
                background: linear-gradient(to bottom,
                        rgba(255, 255, 255, 0),
                        rgba(255, 255, 255, 0) 50%,
                        rgba(0, 0, 0, 0.2) 50%,
                        rgba(0, 0, 0, 0.2));
                background-size: 100% 4px;
                animation: scanline-scroll 1s linear infinite;
            }

            /* Moving Scanner Bar */
            @keyframes scan-vertical {
                0% {
                    top: -100%;
                }

                100% {
                    top: 200%;
                }
            }

            .scanner-beam {
                background: linear-gradient(to bottom, transparent, #22d3ee, transparent);
                animation: scan-vertical 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            }

            /* Hover Glitch Effect */
            .group:hover .glitch-img {
                filter: contrast(120%) brightness(110%);
                transform: scale(1.05);
            }
        </style>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-20">

            <!-- HEADER (SYSTEM TERMINAL) -->
            <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-8 reveal">
                <div class="max-w-3xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 mb-6 rounded bg-gray-900 border border-gray-800 text-xs font-mono text-cyan-500">
                        <span class="animate-pulse">●</span> DIRECTORY: /VAR/WWW/PORTFOLIO
                    </div>

                    <h2 class="text-5xl md:text-7xl font-black text-white leading-none tracking-tight mb-4">
                        PORTOFOLIO <br>
                        <span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-600 drop-shadow-[0_0_20px_rgba(6,182,212,0.5)]">
                            ARCHIVES_
                        </span>
                    </h2>
                </div>

                <!-- Total Projects Counter -->
                <div class="hidden md:block text-right">
                    <div class="text-xs font-mono text-gray-500 mb-1">TOTAL PROJECTS</div>
                    <div class="text-4xl font-black text-gray-800 dark:text-gray-200">
                        {{ str_pad($portfolios->count(), 2, '0', STR_PAD_LEFT) }}
                    </div>
                </div>
            </div>

            <!-- GRID PROJECTS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($portfolios as $index => $project)
                    <!-- PROJECT CARD UNIT -->
                    <a href="{{ route('project.show', $project->id) }}" class="group relative block reveal"
                        style="transition-delay: {{ $index * 100 }}ms">

                        <!-- 1. HOVER GLOW BORDER -->
                        <div
                            class="absolute -inset-[1px] bg-gradient-to-r from-cyan-500 via-blue-500 to-purple-600 rounded-2xl opacity-0 group-hover:opacity-100 blur-sm transition-opacity duration-500">
                        </div>

                        <!-- 2. MAIN CONTAINER -->
                        <div
                            class="relative glass-panel rounded-2xl overflow-hidden h-full flex flex-col group-hover:transform group-hover:-translate-y-2 transition-transform duration-500">

                            <!-- A. TOP BAR (File Path) -->
                            <div
                                class="px-4 py-3 border-b border-white/5 bg-black/40 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="flex gap-1.5">
                                        <div class="w-2 h-2 rounded-full bg-red-500/50"></div>
                                        <div class="w-2 h-2 rounded-full bg-yellow-500/50"></div>
                                        <div class="w-2 h-2 rounded-full bg-green-500/50"></div>
                                    </div>
                                    <span
                                        class="text-[10px] font-mono text-gray-500 ml-2 group-hover:text-cyan-400 transition-colors">
                                        ~/projects/{{ \Illuminate\Support\Str::slug($project->title) }}
                                    </span>
                                </div>
                                <i
                                    class="fas fa-external-link-alt text-gray-600 text-xs group-hover:text-white transition-colors"></i>
                            </div>

                            <!-- B. IMAGE VIEWPORT -->
                            <div class="relative h-64 overflow-hidden border-b border-white/5 bg-gray-900">
                                <!-- Image -->
                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}"
                                    class="w-full h-full object-cover transition-transform duration-700 ease-in-out glitch-img opacity-80 group-hover:opacity-100">

                                <!-- Overlay Effects -->
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors">
                                </div>
                                <div class="absolute inset-0 scanlines opacity-10 pointer-events-none"></div>
                                <div
                                    class="absolute inset-0 w-full h-[50%] scanner-beam opacity-0 group-hover:opacity-100 pointer-events-none">
                                </div>

                                <!-- Category Badge (Floating) -->
                                <div class="absolute bottom-3 left-3">
                                    <span
                                        class="px-2 py-1 bg-black/60 backdrop-blur border border-white/10 text-[10px] font-bold text-white uppercase tracking-wider rounded">
                                        {{ $project->category->name }}
                                    </span>
                                </div>
                            </div>

                            <!-- C. CONTENT INFO -->
                            <div class="p-6 flex-1 flex flex-col relative bg-[#0B0F19]">
                                <!-- Decorative Corner -->
                                <div class="absolute top-0 right-0 w-4 h-4 border-l border-b border-white/5"></div>

                                <h3
                                    class="text-2xl font-bold text-white mb-2 leading-tight group-hover:text-cyan-400 transition-colors">
                                    {{ $project->title }}
                                </h3>

                                <p class="text-sm text-gray-400 line-clamp-2 mb-6 font-light leading-relaxed">
                                    {{ $project->description }}
                                </p>

                                <!-- Tech Stack & Stats (Footer) -->
                                <div class="mt-auto pt-4 border-t border-white/5 flex items-center justify-between">
                                    <!-- Tech Stack Simulation -->
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="px-2 py-0.5 rounded bg-blue-500/10 border border-blue-500/20 text-[10px] font-mono text-blue-400">
                                            DEV
                                        </div>
                                        <div
                                            class="px-2 py-0.5 rounded bg-purple-500/10 border border-purple-500/20 text-[10px] font-mono text-purple-400">
                                            PROD
                                        </div>
                                    </div>

                                    <!-- Likes / Stats -->
                                    <div class="flex items-center gap-3 text-xs font-mono text-gray-500">
                                        <span
                                            class="flex items-center gap-1 group-hover:text-red-400 transition-colors">
                                            <i class="fas fa-heart"></i> {{ $project->likes_count ?? 0 }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                @empty
                    <!-- EMPTY STATE (SYSTEM ERROR STYLE) -->
                    <div class="col-span-full py-32 flex flex-col items-center justify-center text-center opacity-50">
                        <div class="relative w-20 h-20 mb-6">
                            <div
                                class="absolute inset-0 border-2 border-dashed border-gray-700 rounded-full animate-spin">
                            </div>
                            <div class="absolute inset-0 flex items-center justify-center text-gray-600 text-2xl">
                                <i class="fas fa-database"></i>
                            </div>
                        </div>
                        <h3 class="text-xl font-mono font-bold text-gray-400">NO_DATA_FOUND</h3>
                        <p class="text-gray-600 mt-2 text-sm font-mono">Query returned 0 results. Please insert data.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- SECTION: BLOG (GOD MODE: NEURAL DATA CRYSTALS) -->
    <section id="blog" class="py-32 relative z-10 overflow-hidden bg-[#050505]">

        <!-- 1. BACKGROUND ENVIRONMENT (NEURAL NETWORK) -->
        <div class="absolute inset-0 pointer-events-none">
            <!-- Digital Grid Floor -->
            <div
                class="absolute inset-0 bg-[linear-gradient(to_right,#8080800a_1px,transparent_1px),linear-gradient(to_bottom,#8080800a_1px,transparent_1px)] bg-[size:30px_30px] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_0%,#000_70%,transparent_100%)]">
            </div>

            <!-- Floating Data Particles -->
            <div class="absolute top-0 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px] animate-pulse">
            </div>
            <div
                class="absolute bottom-0 right-1/3 w-96 h-96 bg-purple-600/10 rounded-full blur-[100px] animate-pulse delay-1000">
            </div>
        </div>

        <!-- 2. CUSTOM CSS UTILITIES -->
        <style>
            .crystal-card {
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.03) 0%, rgba(255, 255, 255, 0.01) 100%);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.05);
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            }

            /* Image Scanner Effect */
            @keyframes scan-down {
                0% {
                    top: -100%;
                }

                100% {
                    top: 200%;
                }
            }

            .img-scanner {
                background: linear-gradient(to bottom, transparent, #3b82f6, transparent);
                animation: scan-down 3s linear infinite;
            }

            /* Glitch Hover Text */
            .group:hover .glitch-text {
                text-shadow: 2px 0 #0ff, -2px 0 #f0f;
            }
        </style>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-20">

            <!-- HEADER (SYSTEM LOGS STYLE) -->
            <div class="flex flex-col items-center text-center mb-24 reveal">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 mb-6 rounded border border-gray-800 bg-black/50 text-[10px] font-mono text-gray-400 uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                    System_Logs // Reading...
                </div>

                <h2 class="text-5xl md:text-7xl font-black text-white tracking-tight mb-4">
                    My Blogs <br>
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 drop-shadow-[0_0_15px_rgba(168,85,247,0.5)]">
                        Archived
                    </span>
                </h2>

                <p class="text-gray-400 max-w-xl text-sm font-mono leading-relaxed opacity-70">
                    > Accessing encrypted thoughts on Technology, Coding, and Future Systems.
                </p>
            </div>

            <!-- BLOG GRID -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($blogs as $blog)
                    <!-- CRYSTAL CARD UNIT -->
                    <article
                        class="group relative flex flex-col h-full reveal hover:-translate-y-2 transition-transform duration-500">

                        <!-- 1. HOVER AURA -->
                        <div
                            class="absolute -inset-0.5 bg-gradient-to-b from-cyan-500 to-purple-600 rounded-[24px] blur opacity-0 group-hover:opacity-75 transition duration-500">
                        </div>

                        <!-- 2. MAIN CARD -->
                        <div class="relative flex flex-col h-full crystal-card rounded-[22px] overflow-hidden p-2">

                            <!-- Decorative: Cyber Corners -->
                            <div
                                class="absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-white/10 rounded-tl-2xl group-hover:border-cyan-500/50 transition-colors">
                            </div>
                            <div
                                class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-white/10 rounded-tr-2xl group-hover:border-purple-500/50 transition-colors">
                            </div>
                            <div
                                class="absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-white/10 rounded-bl-2xl group-hover:border-cyan-500/50 transition-colors">
                            </div>
                            <div
                                class="absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-white/10 rounded-br-2xl group-hover:border-purple-500/50 transition-colors">
                            </div>

                            <!-- A. IMAGE WINDOW -->
                            <div class="relative h-60 rounded-2xl overflow-hidden bg-gray-900 border border-white/5">
                                <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 group-hover:contrast-125"
                                    alt="{{ $blog->title }}">

                                <!-- Effects: Overlay & Scanner -->
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors">
                                </div>
                                <div
                                    class="absolute inset-0 w-full h-[50%] img-scanner opacity-0 group-hover:opacity-100 pointer-events-none">
                                </div>

                                <!-- Floating Date (Holographic Badge) -->
                                <div
                                    class="absolute top-3 right-3 flex flex-col items-center justify-center w-12 h-12 rounded-xl bg-black/40 backdrop-blur-md border border-white/10 group-hover:border-white/30 transition-colors">
                                    <span
                                        class="text-[10px] font-bold text-gray-400 uppercase">{{ $blog->created_at->format('M') }}</span>
                                    <span
                                        class="text-lg font-black text-white leading-none">{{ $blog->created_at->format('d') }}</span>
                                </div>

                                <!-- Category Badge -->
                                <div class="absolute top-3 left-3">
                                    <span
                                        class="px-2 py-1 bg-blue-600/20 border border-blue-500/30 text-blue-400 text-[10px] font-bold uppercase tracking-wider rounded-md backdrop-blur-sm">
                                        {{ $blog->category->name }}
                                    </span>
                                </div>
                            </div>

                            <!-- B. CONTENT DATA -->
                            <div class="p-5 flex-1 flex flex-col relative">

                                <!-- Header Info -->
                                <div class="flex items-center gap-2 mb-3 text-[10px] font-mono text-gray-500">
                                    <i class="fas fa-fingerprint"></i> ID:
                                    LOG_{{ $blog->id }}{{ rand(100, 999) }}
                                    <span class="mx-1 text-gray-700">|</span>
                                    <span class="text-cyan-600">AUTHOR:
                                        {{ strtoupper($blog->user->name ?? 'ADMIN') }}</span>
                                </div>

                                <!-- Title -->
                                <h3
                                    class="text-xl font-bold text-white mb-3 leading-snug group-hover:text-cyan-400 transition-colors duration-300 glitch-text">
                                    <a href="{{ route('blog.show', $blog->id) }}" class="focus:outline-none">
                                        {{ $blog->title }}
                                    </a>
                                </h3>

                                <!-- Excerpt -->
                                <p
                                    class="text-sm text-gray-400 mb-6 line-clamp-2 leading-relaxed font-light border-l-2 border-gray-800 pl-3 group-hover:border-purple-500 transition-colors">
                                    {{ Str::limit(strip_tags($blog->content), 100) }}
                                </p>

                                <!-- C. FOOTER (ACTION BUTTON) -->
                                <div class="mt-auto pt-4 border-t border-white/5 flex items-center justify-between">
                                    <div class="flex gap-1">
                                        <div
                                            class="w-1 h-1 rounded-full bg-gray-600 group-hover:bg-cyan-500 transition-colors delay-100">
                                        </div>
                                        <div
                                            class="w-1 h-1 rounded-full bg-gray-600 group-hover:bg-cyan-500 transition-colors delay-200">
                                        </div>
                                        <div
                                            class="w-1 h-1 rounded-full bg-gray-600 group-hover:bg-cyan-500 transition-colors delay-300">
                                        </div>
                                    </div>

                                    <a href="{{ route('blog.show', $blog->id) }}"
                                        class="relative inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-white hover:text-cyan-400 transition-colors group/btn">
                                        <span>Decrypt Data</span>
                                        <span
                                            class="w-6 h-6 rounded flex items-center justify-center bg-white/5 border border-white/10 group-hover/btn:bg-cyan-500/20 group-hover/btn:border-cyan-500/50 transition-all">
                                            <i
                                                class="fas fa-arrow-right transform -rotate-45 group-hover/btn:rotate-0 transition-transform text-[10px]"></i>
                                        </span>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </article>

                @empty
                    <!-- EMPTY STATE (NO DATA) -->
                    <div
                        class="col-span-full py-24 text-center border border-dashed border-gray-800 rounded-3xl bg-white/5 backdrop-blur-sm">
                        <div class="inline-flex p-4 rounded-full bg-gray-900 mb-4 text-gray-600">
                            <i class="fas fa-satellite-dish text-3xl animate-pulse"></i>
                        </div>
                        <h3 class="text-xl font-mono font-bold text-gray-300">SIGNAL_LOST</h3>
                        <p class="text-gray-500 mt-2 text-sm font-mono">No neural logs found in the database.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- SECTION: CONTACT (Holographic Glass Design) -->
    <!-- SECTION: CONTACT (Modern Glass & Neon Aesthetic) -->
    <section id="contact" class="py-32 relative overflow-hidden bg-[#030712]">

        <!-- CSS Custom -->
        <style>
            @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&family=JetBrains+Mono:wght@400&display=swap');

            .font-sans {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }

            .font-mono {
                font-family: 'JetBrains Mono', monospace;
            }

            /* Animated Gradient Background */
            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(80px);
                z-index: 0;
                animation: float-orb 10s infinite ease-in-out;
            }

            @keyframes float-orb {

                0%,
                100% {
                    transform: translate(0, 0);
                }

                50% {
                    transform: translate(20px, -20px);
                }
            }

            /* Input Focus Glow */
            .input-group:focus-within label {
                color: #60A5FA;
                /* Blue-400 */
                transform: translateY(-1.5rem) scale(0.85);
            }

            .input-group:focus-within {
                border-color: #60A5FA;
                box-shadow: 0 4px 20px -5px rgba(96, 165, 250, 0.3);
            }

            /* Glass Card Styling */
            .glass-panel {
                background: rgba(17, 24, 39, 0.6);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }
        </style>

        <!-- 1. Background Atmosphere -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <!-- Blue Orb -->
            <div class="orb w-96 h-96 bg-blue-600/20 top-0 left-1/4 animate-pulse"></div>
            <!-- Purple Orb -->
            <div class="orb w-[500px] h-[500px] bg-purple-600/10 bottom-0 right-1/4 animation-delay-2000"></div>
            <!-- Grid Pattern (Subtle Tech Feel) -->
            <div
                class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 mix-blend-overlay">
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 font-sans">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-24 items-center">

                <!-- KOLOM KIRI: TEKS & INFO (Span 5) -->
                <div class="lg:col-span-5 flex flex-col justify-center space-y-8">

                    <!-- Status Indicator (Modern Pill) -->
                    <div
                        class="inline-flex items-center gap-3 px-4 py-2 rounded-full border bg-white/5 backdrop-blur-md w-fit
                        {{ isset($isAvailable) && $isAvailable ? 'border-green-500/30 text-green-400' : 'border-red-500/30 text-red-400' }}">
                        <span class="relative flex h-2.5 w-2.5">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75 {{ isset($isAvailable) && $isAvailable ? 'bg-green-500' : 'bg-red-500' }}"></span>
                            <span
                                class="relative inline-flex rounded-full h-2.5 w-2.5 {{ isset($isAvailable) && $isAvailable ? 'bg-green-500' : 'bg-red-500' }}"></span>
                        </span>
                        <span class="text-xs font-bold tracking-widest uppercase font-mono">
                            {{ isset($isAvailable) && $isAvailable ? 'Available for Work' : 'Currently Booked' }}
                        </span>
                    </div>

                    <!-- Headline -->
                    <div>
                        <h2 class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
                            Let’s Build <br>
                            <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400">Something
                                Great.</span>
                        </h2>
                        <p class="text-gray-400 text-lg leading-relaxed">
                            Punya visi digital? Saya siap menerjemahkannya menjadi kode yang bersih, performa tinggi,
                            dan desain yang memukau.
                        </p>
                    </div>

                    <!-- Social Cards (Horizontal Layout) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Email Card -->
                        <a href="mailto:hello@example.com"
                            class="group glass-panel p-4 rounded-2xl hover:bg-white/5 transition-all duration-300">
                            <div
                                class="w-10 h-10 rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 mb-3 group-hover:scale-110 transition-transform">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-mono uppercase tracking-wider">Email Me</p>
                                <p class="text-white font-medium group-hover:text-blue-400 transition-colors">Contact
                                    via Email</p>
                            </div>
                        </a>

                        <!-- WhatsApp Card -->
                        <a href="https://wa.me/{{ $waNumber ?? '' }}" target="_blank"
                            class="group glass-panel p-4 rounded-2xl hover:bg-white/5 transition-all duration-300">
                            <div
                                class="w-10 h-10 rounded-full bg-green-500/10 flex items-center justify-center text-green-400 mb-3 group-hover:scale-110 transition-transform">
                                <i class="fab fa-whatsapp text-xl"></i>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-mono uppercase tracking-wider">Chat Now</p>
                                <p class="text-white font-medium group-hover:text-green-400 transition-colors">Start
                                    Discussion</p>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORMULIR (Span 7) -->
                <div class="lg:col-span-7 relative">

                    <!-- Decorative Background Glow Behind Form -->
                    <div
                        class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-[2.5rem] blur opacity-20 animate-pulse">
                    </div>

                    <!-- Main Form Container -->
                    <div class="glass-panel rounded-[2rem] p-8 md:p-10 relative overflow-hidden">

                        <!-- 🔒 BUSY OVERLAY (Professional Look) -->
                        @if (!isset($isAvailable) || !$isAvailable)
                            <div
                                class="absolute inset-0 z-50 bg-[#030712]/80 backdrop-blur-md flex flex-col items-center justify-center text-center px-8">
                                <div
                                    class="w-20 h-20 bg-gray-800 rounded-full flex items-center justify-center mb-6 border border-gray-700">
                                    <i class="fas fa-calendar-times text-3xl text-gray-400"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-white mb-2">Schedule is Full</h3>
                                <p class="text-gray-400 max-w-sm mb-6">
                                    Saat ini saya sedang fokus pada project berjalan. Harap Ditunggu agar dibuka.
                                </p>
                            </div>
                        @endif

                        <!-- Success Message -->
                        @if (session('success'))
                            <div
                                class="mb-8 p-4 bg-green-500/10 border border-green-500/20 rounded-xl flex items-center gap-3 text-green-400">
                                <i class="fas fa-check-circle text-lg"></i>
                                <span class="text-sm font-medium">{{ session('success') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                            @csrf

                            <div class="flex items-center justify-between mb-8">
                                <h3 class="text-xl font-bold text-white">Project Inquiry</h3>
                                <!-- Tech Decoration Dots -->
                                <div class="flex gap-1">
                                    <div class="w-1.5 h-1.5 rounded-full bg-gray-600"></div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-gray-600"></div>
                                    <div class="w-1.5 h-1.5 rounded-full bg-gray-600"></div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Name Input -->
                                <div
                                    class="input-group relative border border-gray-700 rounded-xl bg-gray-900/50 transition-all duration-300">
                                    <input type="text" id="name" name="sender_name" required
                                        class="peer w-full bg-transparent text-white px-5 pt-6 pb-2 focus:outline-none placeholder-transparent rounded-xl"
                                        placeholder="Name">
                                    <label for="name"
                                        class="absolute left-5 top-4 text-gray-500 text-xs uppercase font-bold tracking-wide transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3.5 peer-placeholder-shown:font-normal peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-blue-400 peer-focus:font-bold">
                                        Your Name
                                    </label>
                                </div>

                                <!-- Email Input -->
                                <div
                                    class="input-group relative border border-gray-700 rounded-xl bg-gray-900/50 transition-all duration-300">
                                    <input type="email" id="email" name="sender_email" required
                                        class="peer w-full bg-transparent text-white px-5 pt-6 pb-2 focus:outline-none placeholder-transparent rounded-xl"
                                        placeholder="Email">
                                    <label for="email"
                                        class="absolute left-5 top-4 text-gray-500 text-xs uppercase font-bold tracking-wide transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3.5 peer-placeholder-shown:font-normal peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-blue-400 peer-focus:font-bold">
                                        Email Address
                                    </label>
                                </div>
                            </div>

                            <!-- Message Input -->
                            <div
                                class="input-group relative border border-gray-700 rounded-xl bg-gray-900/50 transition-all duration-300">
                                <textarea id="message" name="message_body" rows="4" required
                                    class="peer w-full bg-transparent text-white px-5 pt-6 pb-2 focus:outline-none placeholder-transparent resize-none rounded-xl"
                                    placeholder="Message"></textarea>
                                <label for="message"
                                    class="absolute left-5 top-4 text-gray-500 text-xs uppercase font-bold tracking-wide transition-all peer-placeholder-shown:text-sm peer-placeholder-shown:text-gray-400 peer-placeholder-shown:top-3.5 peer-placeholder-shown:font-normal peer-focus:top-1.5 peer-focus:text-xs peer-focus:text-blue-400 peer-focus:font-bold">
                                    Project Details
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full relative group overflow-hidden rounded-xl bg-white text-gray-900 font-bold text-sm py-4 hover:shadow-[0_0_20px_rgba(255,255,255,0.3)] transition-all duration-300">
                                <span class="relative z-10 flex items-center justify-center gap-2">
                                    Send Message <i
                                        class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </span>
                                <!-- Gradient Hover Effect -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-r from-blue-100 to-indigo-100 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-500">
                                </div>
                            </button>

                            <!-- Footer Info -->
                            <div class="text-center">
                                <p class="text-[10px] text-gray-500 font-mono">
                                    <i class="fas fa-shield-alt mr-1"></i> Secured with SSL Encryption
                                </p>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER (GOD MODE: INFINITE HORIZON) -->
    <footer class="relative bg-[#050505] pt-0 pb-10 overflow-hidden font-sans border-t border-white/5">

        <!-- 1. INFINITE MARQUEE (SCROLLING TEXT) -->
        <div class="relative py-10 bg-[#0A0A0A] border-b border-white/5 overflow-hidden flex select-none group">
            <!-- Gradient Fade di Kiri & Kanan -->
            <div class="absolute left-0 top-0 bottom-0 w-32 bg-gradient-to-r from-[#050505] to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-32 bg-gradient-to-l from-[#050505] to-transparent z-10">
            </div>

            <!-- The Track -->
            <div class="flex animate-marquee whitespace-nowrap group-hover:[animation-play-state:paused]">
                <!-- Content Repeated (Agar looping mulus) -->
                @for ($i = 0; $i < 4; $i++)
                    <div class="flex items-center gap-8 mx-4">
                        <span
                            class="text-6xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-b from-white/20 to-white/5 stroke-text">
                            LET'S WORK TOGETHER
                        </span>
                        <span class="w-4 h-4 rounded-full bg-blue-600 animate-pulse"></span>
                        <span
                            class="text-6xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-b from-white/20 to-white/5 stroke-text">
                            MAKE IT HAPPEN
                        </span>
                        <span class="w-4 h-4 rounded-full bg-purple-600 animate-pulse"></span>
                    </div>
                @endfor
            </div>
        </div>

        <!-- 2. BACKGROUND AMBIENCE -->
        <div class="absolute inset-0 pointer-events-none">
            <div
                class="absolute top-[20%] left-[20%] w-[600px] h-[600px] bg-blue-900/10 rounded-full blur-[120px] opacity-50">
            </div>
            <div
                class="absolute bottom-[10%] right-[10%] w-[500px] h-[500px] bg-purple-900/10 rounded-full blur-[120px] opacity-50">
            </div>
            <div
                class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 mix-blend-overlay">
            </div>
        </div>

        <!-- 3. MAIN CONTENT -->
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 pt-20">

            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-8 mb-20">

                <!-- BRANDING & BIO (Span 5) -->
                <div class="md:col-span-5 flex flex-col justify-between h-full">
                    <div>
                        <!-- Logo -->
                        <a href="#"
                            class="inline-flex items-center gap-3 text-3xl font-black text-white tracking-tighter mb-6 group">
                            <div
                                class="relative w-10 h-10 flex items-center justify-center bg-gradient-to-br from-blue-600 to-purple-600 rounded-xl text-white overflow-hidden shadow-lg shadow-blue-900/20 group-hover:scale-110 transition-transform duration-300">
                                <span class="relative z-10">J</span>
                                <div
                                    class="absolute inset-0 bg-white/20 blur-md opacity-0 group-hover:opacity-100 transition-opacity">
                                </div>
                            </div>
                            <span
                                class="group-hover:text-transparent group-hover:bg-clip-text group-hover:bg-gradient-to-r group-hover:from-white group-hover:to-gray-400 transition-all">
                                Jaycblee.
                            </span>
                        </a>

                        <p class="text-gray-400 text-lg leading-relaxed max-w-sm mb-8 font-light">
                            Fullstack Developer yang berfokus pada performa, estetika, dan skalabilitas. Mari ubah ide
                            kompleks menjadi realitas digital.
                        </p>

                        <!-- CTA Button Mini -->
                        <a href="mailto:email@example.com"
                            class="inline-flex items-center gap-3 px-6 py-3 rounded-full bg-white/5 border border-white/10 hover:bg-white/10 hover:border-white/20 transition-all group w-fit">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            <span class="text-sm font-medium text-white">Open for Opportunities</span>
                        </a>
                    </div>
                </div>

                <!-- NAVIGATION LINKS (Span 3) -->
                <div class="md:col-span-3">
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-8">Navigation</h4>
                    <ul class="space-y-4">
                        @foreach (['Home' => '#home', 'Portfolio' => '#projects', 'About Me' => '#about', 'Contact' => '#contact'] as $label => $link)
                            <li>
                                <a href="{{ $link }}"
                                    class="group flex items-center gap-3 text-gray-300 hover:text-white transition-colors text-lg">
                                    <span
                                        class="w-8 h-[1px] bg-gray-700 group-hover:w-12 group-hover:bg-blue-500 transition-all duration-300"></span>
                                    {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- SERVICES / TECH (Span 4) -->
                <div class="md:col-span-4">
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-8">Specialized In</h4>
                    <div class="flex flex-wrap gap-2 mb-10">
                        @foreach (['Web Development', 'UI/UX Design', 'System Analysis', 'Laravel', 'React.js', 'DevOps'] as $tag)
                            <span
                                class="px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 text-gray-400 text-sm hover:text-white hover:border-white/20 transition-colors cursor-default">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>

                    <!-- SOCIALS (Big Magnetic Buttons) -->
                    <div class="flex gap-4">
                        <!-- Github -->
                        <a href="https://github.com/IJAYY19" target="_blank"
                            class="group relative w-14 h-14 flex items-center justify-center rounded-2xl bg-[#161b22] border border-white/5 hover:border-white/20 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                            <i
                                class="fab fa-github text-xl text-gray-400 group-hover:text-white z-10 transition-colors"></i>
                            <div
                                class="absolute inset-0 bg-white/10 scale-0 group-hover:scale-100 rounded-full transition-transform duration-300 origin-center">
                            </div>
                        </a>

                        <!-- Instagram -->
                        <a href="https://www.instagram.com/jaycblee_?igsh=MzFpYjRkZTN5dXN3"
                            class="group relative w-14 h-14 flex items-center justify-center rounded-2xl bg-pink-600/10 border border-pink-500/20 hover:border-pink-500/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                            <i class="fab fa-instagram text-xl text-pink-500 z-10 transition-colors"></i>
                            <div
                                class="absolute inset-0 bg-pink-500/20 scale-0 group-hover:scale-100 rounded-full transition-transform duration-300 origin-center">
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        <!-- CUSTOM ANIMATIONS STYLE -->
        <style>
            @keyframes marquee {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            .animate-marquee {
                animation: marquee 30s linear infinite;
            }

            /* Stroke Text Effect */
            .stroke-text {
                -webkit-text-stroke: 1px rgba(255, 255, 255, 0.1);
                color: transparent;
                transition: all 0.5s ease;
            }

            .group:hover .stroke-text {
                -webkit-text-stroke: 1px rgba(255, 255, 255, 0.5);
                text-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            }
        </style>
    </footer>
    <!-- STICKY SIDE NAV (Neural Dock Style) -->
    <div class="hidden lg:flex fixed right-6 top-1/2 -translate-y-1/2 z-40">

        <!-- Glass Container -->
        <div
            class="flex flex-col gap-3 p-2 bg-white/70 dark:bg-black/40 backdrop-blur-xl border border-white/20 dark:border-white/10 rounded-full shadow-2xl">

            @foreach (['home' => 'home', 'skills' => 'code', 'projects' => 'briefcase', 'blog' => 'newspaper', 'contact' => 'envelope'] as $id => $icon)
                <a href="#{{ $id }}"
                    class="side-nav-link group relative w-10 h-10 flex items-center justify-center rounded-full text-gray-400 dark:text-gray-500 transition-all duration-300 hover:text-blue-600 dark:hover:text-white"
                    data-target="{{ $id }}">

                    <!-- Hover/Active Background (Pill) -->
                    <span
                        class="absolute inset-0 bg-gray-100 dark:bg-white/10 rounded-full scale-0 group-hover:scale-100 transition-transform duration-300 origin-center"></span>

                    <!-- Icon -->
                    <i
                        class="fas fa-{{ $icon }} text-xs relative z-10 transition-transform duration-300 group-hover:scale-110"></i>

                    <!-- Active Dot Indicator (Hanya muncul via JS saat aktif) -->
                    <span
                        class="active-dot absolute -left-1 top-1/2 -translate-y-1/2 w-1 h-4 bg-blue-500 rounded-full shadow-[0_0_10px_#3b82f6] opacity-0 transition-opacity duration-300"></span>

                    <!-- Tooltip (Left Side) -->
                    <span
                        class="absolute right-14 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 bg-gray-900 dark:bg-white text-white dark:text-gray-900 text-[10px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-lg shadow-xl pointer-events-none">
                        {{ $id }}
                    </span>
                </a>
            @endforeach

        </div>
    </div>

    <!-- FLOATING WHATSAPP (Beacon Radar) -->
    @if (isset($waNumber) && isset($waMessage))
        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMessage) }}" target="_blank"
            class="fixed bottom-8 right-8 z-50 group flex items-center gap-3">

            <!-- Text Label (Slide In) -->
            <div
                class="hidden md:block bg-white dark:bg-gray-800 text-gray-800 dark:text-white px-4 py-2 rounded-full shadow-xl border border-gray-100 dark:border-gray-700 opacity-0 translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 text-sm font-bold">
                Chat with me 👋
            </div>

            <!-- Button Wrapper -->
            <div class="relative">
                <!-- Radar Ripple Effect -->
                <span
                    class="absolute inset-0 rounded-full border border-green-500 opacity-0 group-hover:opacity-100 animate-ping"></span>
                <span
                    class="absolute inset-[-4px] rounded-full border border-green-500/50 opacity-0 group-hover:opacity-100 animate-ping animation-delay-200"></span>

                <!-- Main Button -->
                <div
                    class="relative w-14 h-14 bg-[#25D366] rounded-full flex items-center justify-center text-white shadow-2xl hover:scale-110 transition-transform duration-300 z-10">
                    <i class="fab fa-whatsapp text-3xl"></i>

                    <!-- Online Dot -->
                    <span
                        class="absolute top-0 right-0 w-4 h-4 bg-white rounded-full flex items-center justify-center">
                        <span class="w-2.5 h-2.5 bg-green-600 rounded-full"></span>
                    </span>
                </div>
            </div>
        </a>
    @endif

    <!-- SCRIPTS LENGKAP -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // 1. SCROLL REVEAL ANIMATION (Muncul saat discroll)
            // ==========================================
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));


            // ==========================================
            // 2. NAVBAR SCROLL EFFECT (Bayangan saat scroll)
            // ==========================================
            const nav = document.getElementById('navbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    nav.classList.add('shadow-md');
                } else {
                    nav.classList.remove('shadow-md');
                }
            });


            // ==========================================
            // 3. DARK MODE TOGGLE
            // ==========================================
            const themeBtn = document.getElementById('theme-toggle');
            if (themeBtn) {
                themeBtn.addEventListener('click', () => {
                    document.documentElement.classList.toggle('dark');
                    localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' :
                        'light';
                });
            }


            // ==========================================
            // 4. JAM DIGITAL (Realtime)
            // ==========================================
            function updateClock() {
                const now = new Date();
                const el = document.getElementById('public-clock');
                if (el) {
                    const dateStr = now.toLocaleDateString('id-ID', {
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    });
                    const timeStr = now.toLocaleTimeString('id-ID');
                    el.innerText = `${dateStr} • ${timeStr} WIB`;
                }
            }
            setInterval(updateClock, 1000);
            updateClock();


            // ==========================================
            // 5. SIDE NAV SCROLLSPY (Dengan Active Dot)
            // ==========================================
            const sections = document.querySelectorAll("section");
            const navLinks = document.querySelectorAll(".side-nav-link");

            window.addEventListener("scroll", () => {
                let current = "";
                sections.forEach((section) => {
                    const sectionTop = section.offsetTop;
                    // Deteksi agak lebih awal (kurangi 300px)
                    if (window.scrollY >= (sectionTop - 300)) {
                        current = section.getAttribute("id");
                    }
                });

                navLinks.forEach((link) => {
                    // Reset Style (Glassmorphism Default)
                    link.classList.remove("bg-blue-600", "text-white", "border-blue-600",
                        "dark:bg-blue-600", "dark:border-blue-600");
                    link.classList.add("bg-white/80", "dark:bg-gray-800/80", "text-gray-400",
                        "dark:text-gray-500");

                    // Sembunyikan Dot
                    const dot = link.querySelector('.active-dot');
                    if (dot) dot.classList.add('opacity-0');

                    // Active State
                    if (link.getAttribute("data-target") === current) {
                        // Ubah tombol jadi Biru Solid
                        link.classList.remove("bg-white/80", "dark:bg-gray-800/80", "text-gray-400",
                            "dark:text-gray-500");
                        link.classList.add("bg-blue-600", "text-white", "border-blue-600",
                            "dark:bg-blue-600", "dark:border-blue-600");

                        // Munculkan Dot Ping
                        if (dot) dot.classList.remove('opacity-0');
                    }
                });
            });


            // ==========================================
            // 6. LIVE SEARCH (AJAX)
            // ==========================================
            const searchInput = document.getElementById('searchInput');
            const searchResults = document.getElementById('searchResults');
            const searchLoading = document.getElementById('searchLoading');
            let debounceTimer;

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(debounceTimer);
                    const query = this.value;

                    if (query.length < 1) {
                        searchResults.classList.add('hidden');
                        return;
                    }
                    searchLoading.classList.remove('hidden');

                    debounceTimer = setTimeout(() => {
                        fetch(`/search?query=${query}`)
                            .then(res => res.json())
                            .then(data => {
                                let html = '';

                                // Render Projects
                                if (data.projects.length > 0) {
                                    html +=
                                        '<div class="p-3 text-xs font-bold text-gray-500 bg-gray-50 dark:bg-gray-700/50 uppercase tracking-wider">Projects</div>';
                                    data.projects.forEach(p => {
                                        html += `
                                            <a href="/project/${p.id}" class="flex items-center gap-3 p-3 hover:bg-blue-50 dark:hover:bg-gray-700/50 transition border-b border-gray-100 dark:border-gray-700 last:border-0">
                                                <img src="/storage/${p.image}" class="w-10 h-10 rounded-lg object-cover">
                                                <div>
                                                    <p class="text-sm font-bold text-gray-800 dark:text-white">${p.title}</p>
                                                    <p class="text-xs text-blue-500">${p.category.name}</p>
                                                </div>
                                            </a>`;
                                    });
                                }

                                // Render Blogs
                                if (data.blogs.length > 0) {
                                    html +=
                                        '<div class="p-3 text-xs font-bold text-gray-500 bg-gray-50 dark:bg-gray-700/50 uppercase tracking-wider">Articles</div>';
                                    data.blogs.forEach(b => {
                                        html += `
                                            <a href="/blog/${b.id}" class="block p-3 hover:bg-blue-50 dark:hover:bg-gray-700/50 transition border-b border-gray-100 dark:border-gray-700 last:border-0">
                                                <p class="text-sm font-bold text-gray-800 dark:text-white">${b.title}</p>
                                                <p class="text-xs text-gray-500 truncate">Category: ${b.category.name}</p>
                                            </a>`;
                                    });
                                }

                                if (!html) html =
                                    '<div class="p-6 text-center text-sm text-gray-500">No results found.</div>';

                                searchResults.innerHTML = html;
                                searchResults.classList.remove('hidden');
                                searchLoading.classList.add('hidden');
                            })
                            .catch(err => {
                                console.error(err);
                                searchLoading.classList.add('hidden');
                            });
                    }, 300);
                });

                // Tutup search jika klik di luar
                document.addEventListener('click', (e) => {
                    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                        searchResults.classList.add('hidden');
                    }
                });
            }


            // ==========================================
            // 7. HERO TYPEWRITER EFFECT
            // ==========================================
            const typeWriterElement = document.getElementById("typewriter");
            if (typeWriterElement) {
                @php
                    $rawSubtitle = $heroSubtitle ?? 'Web Developer';
                    // Memecah string menjadi array berdasarkan "/" atau ","
                    $dynamicWords = preg_split('/[\/,]+/', $rawSubtitle);
                    // Menghapus spasi berlebih di awal/akhir setiap kata
                    $dynamicWords = array_map('trim', $dynamicWords);
                @endphp

                // Mengirim array PHP ke JavaScript
                const words = @json($dynamicWords);

                let i = 0;
                let timer;

                function typeWriter() {
                    const heading = typeWriterElement;
                    const word = words[i];
                    const current = heading.textContent;

                    if (!heading.classList.contains("deleting")) {
                        // Mengetik
                        heading.textContent = word.substring(0, current.length + 1);
                        if (current.length === word.length) {
                            heading.classList.add("deleting");
                            setTimeout(typeWriter, 2000); // Tunggu sebelum hapus
                        } else {
                            setTimeout(typeWriter, 100);
                        }
                    } else {
                        // Menghapus
                        heading.textContent = word.substring(0, current.length - 1);
                        if (current.length === 0) {
                            heading.classList.remove("deleting");
                            i = (i + 1) % words.length;
                            setTimeout(typeWriter, 500);
                        } else {
                            setTimeout(typeWriter, 50);
                        }
                    }
                }
                typeWriter();
            }


            // ==========================================
            // 8. HERO 3D TILT EFFECT (Mouse Move)
            // ==========================================
            const tiltCard = document.getElementById('tiltCard');
            const homeSection = document.querySelector('#home');

            if (tiltCard && homeSection) {
                homeSection.addEventListener('mousemove', (e) => {
                    if (window.innerWidth < 1024) return; // Disable di HP

                    // Hitung posisi mouse dari tengah layar
                    const xAxis = (window.innerWidth / 2 - e.pageX) / 30;
                    const yAxis = (window.innerHeight / 2 - e.pageY) / 30;

                    // Rotasi Card
                    tiltCard.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
                });

                // Reset posisi saat mouse keluar
                homeSection.addEventListener('mouseleave', () => {
                    tiltCard.style.transform = `rotateY(0deg) rotateX(0deg)`;
                });
            }


            // ==========================================
            // 9. HERO PARALLAX BACKGROUND
            // ==========================================
            if (homeSection) {
                homeSection.addEventListener('mousemove', (e) => {
                    if (window.innerWidth < 1024) return;

                    document.querySelectorAll('.parallax-layer').forEach(layer => {
                        const speed = layer.getAttribute('data-speed');
                        const x = (window.innerWidth - e.pageX * speed) / 100;
                        const y = (window.innerHeight - e.pageY * speed) / 100;
                        layer.style.transform = `translateX(${x}px) translateY(${y}px)`;
                    });
                });
            }

        });
    </script>

</body>

</html>
