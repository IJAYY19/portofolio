<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="{{ asset('logojay.png') }}" type="image/x-icon">


    <!-- Fonts: Inter & JetBrains Mono -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap"
        rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --primary: #3b82f6;
            --bg-dark: #020617;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* LOADING ANIMATION */
        #loader-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: #020617;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease-out;
        }

        .loader-bar-bg {
            width: 200px;
            height: 3px;
            background: #1e293b;
            border-radius: 99px;
            overflow: hidden;
            position: relative;
        }

        .loader-bar {
            height: 100%;
            background: #3b82f6;
            width: 0%;
            box-shadow: 0 0 10px #3b82f6;
            transition: width 0.5s ease;
        }

        .blink {
            animation: blinker 1s linear infinite;
        }

        @keyframes blinker {
            50% {
                opacity: 0;
            }
        }

        /* SCROLLBAR HIDDEN (TAPI TETAP BISA SCROLL) */
        /* Untuk Firefox */
        html, body, div {
            scrollbar-width: none;
        }

        /* Untuk Chrome, Edge, Safari */
        ::-webkit-scrollbar {
            display: none;
            width: 0;
            background: transparent;
        }

        /* Memastikan container scroll tetap jalan */
        .overflow-y-auto, .overflow-x-auto {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }

        /* Nav Active */
        .nav-item.active {
            background: rgba(59, 130, 246, 0.15);
            border-left: 2px solid #3b82f6;
            color: #fff !important;
        }

        .nav-item.active i {
            color: #60a5fa;
            text-shadow: 0 0 10px rgba(59, 130, 246, 0.8);
        }
    </style>

    <script>
        document.documentElement.classList.add('dark');
    </script>
</head>

<body
    class="bg-[#020617] text-slate-300 antialiased h-screen overflow-hidden selection:bg-blue-500 selection:text-white"
    x-data="{ sidebarOpen: true }">

    <!-- === SYSTEM BOOT LOADER === -->
    <div id="loader-overlay">
        <div class="font-mono text-xs text-blue-500 mb-2"><span id="loader-text">INITIALIZING SYSTEM...</span><span
                class="blink">_</span></div>
        <div class="loader-bar-bg">
            <div id="loader-bar" class="loader-bar"></div>
        </div>
        <div class="mt-4 text-[10px] text-slate-600 font-mono">RPL_SECURE_V3.0</div>
    </div>

    <!-- === BACKGROUND LAYER (MATRIX) === -->
    <!-- Opacity dinaikkan jadi 0.4 supaya lebih jelas -->
    <!-- Z-index -1 supaya selalu di belakang -->
    <canvas id="matrix-rain" class="fixed inset-0 pointer-events-none z-0 opacity-40"></canvas>

    <!-- Noise Overlay (Biar ada tekstur film) -->
    <div class="fixed inset-0 opacity-[0.03] pointer-events-none z-0 mix-blend-overlay"
        style="background-image: url('https://grainy-gradients.vercel.app/noise.svg');"></div>

    <div class="relative flex h-full z-10">

        <!-- SIDEBAR -->
        <aside :class="sidebarOpen ? 'w-72' : 'w-20'"
            class="hidden md:flex flex-col h-full border-r border-white/10 bg-[#0b1121]/80 backdrop-blur-xl transition-all duration-300 z-50 shadow-2xl">
            <!-- Header -->
            <div class="h-16 flex items-center border-b border-white/5 transition-all duration-300"
                :class="sidebarOpen ? 'justify-between px-5' : 'justify-center px-0'">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 overflow-hidden whitespace-nowrap internal-link">
                    <div
                        class="w-8 h-8 flex-shrink-0 rounded bg-blue-600/20 text-blue-400 border border-blue-500/30 flex items-center justify-center font-mono font-bold text-lg shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                        &lt;/&gt;</div>
                    <div x-show="sidebarOpen" class="transition-opacity duration-300">
                        <h1 class="font-bold text-white tracking-tight text-sm">Dev<span
                                class="text-blue-500">Admin</span></h1>
                        <span class="text-[10px] font-mono text-slate-500">ROOT ACCESS</span>
                    </div>
                </a>
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-500 hover:text-white transition-colors"
                    :class="sidebarOpen ? 'block' : 'hidden'"><i class="fas fa-columns"></i></button>
            </div>
            <!-- Buka Sidebar Button (Saat Tutup) -->
            <div x-show="!sidebarOpen" class="flex justify-center py-2 border-b border-white/5">
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-600 hover:text-blue-400 text-xs"><i
                        class="fas fa-angles-right"></i></button>
            </div>

            <!-- Menu -->
            <nav class="flex-1 overflow-y-auto py-6 space-y-4 scrollbar-hide">
                <!-- Overview -->
                <div>
                    <p x-show="sidebarOpen"
                        class="px-4 text-[10px] font-bold font-mono text-slate-600 uppercase tracking-widest mb-2 transition-opacity">
                        ./Overview</p>
                    <a href="{{ route('admin.dashboard') }}"
                        class="internal-link nav-item flex items-center py-3 rounded-lg transition-all duration-200 group mx-2 {{ request()->routeIs('admin.dashboard') ? 'active' : 'hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                        <i class="fas fa-chart-line w-6 text-center text-sm transition-colors"></i><span
                            x-show="sidebarOpen"
                            class="ml-3 font-medium text-sm font-mono whitespace-nowrap">Dashboard</span>
                    </a>
                </div>
                <!-- Modules -->
                <div>
                    <p x-show="sidebarOpen"
                        class="px-4 text-[10px] font-bold font-mono text-slate-600 uppercase tracking-widest mb-2 mt-2 transition-opacity">
                        ./Src</p>
                    <ul class="space-y-1">
                        @foreach ([['route' => 'admin.portfolios.index', 'icon' => 'fa-folder-open', 'label' => 'Portfolios.vue'], ['route' => 'admin.blogs.index', 'icon' => 'fa-file-code', 'label' => 'Articles.md'], ['route' => 'admin.categories.index', 'icon' => 'fa-tags', 'label' => 'Categories.json'], ['route' => 'admin.skills.index', 'icon' => 'fa-layer-group', 'label' => 'Skills.js']] as $item)
                            <li>
                                <a href="{{ route($item['route']) }}"
                                    class="internal-link nav-item flex items-center py-3 rounded-lg transition-all duration-200 group mx-2 {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'active' : 'hover:bg-white/5 hover:text-white' }}"
                                    :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                                    <i
                                        class="fas {{ $item['icon'] }} w-6 text-center text-sm transition-colors"></i><span
                                        x-show="sidebarOpen"
                                        class="ml-3 font-medium text-sm font-mono whitespace-nowrap">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <!-- Inbox -->
                <div>
                    <p x-show="sidebarOpen"
                        class="px-4 text-[10px] font-bold font-mono text-slate-600 uppercase tracking-widest mb-2 mt-2 transition-opacity">
                        ./Inbox</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('admin.messages.index') }}"
                                class="internal-link nav-item flex items-center py-3 rounded-lg transition-all duration-200 group mx-2 {{ request()->routeIs('admin.messages.*') ? 'active' : 'hover:bg-white/5 hover:text-white' }}"
                                :class="sidebarOpen ? 'px-3 justify-between' : 'px-0 justify-center relative'">
                                <div class="flex items-center"><i
                                        class="fas fa-envelope w-6 text-center text-sm transition-colors"></i><span
                                        x-show="sidebarOpen"
                                        class="ml-3 font-medium text-sm font-mono whitespace-nowrap">Messages</span>
                                </div>
                                @php $unreadCount = \App\Models\Message::where('is_read', false)->count(); @endphp
                                @if ($unreadCount > 0)
                                    <span :class="sidebarOpen ? 'relative' : 'absolute top-0 right-0 -mt-1 -mr-1'"
                                        class="bg-blue-600 text-white text-[10px] font-bold px-1.5 rounded-sm border border-[#0b1121]">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.comments.index') }}"
                                class="internal-link nav-item flex items-center py-3 rounded-lg transition-all duration-200 group mx-2 {{ request()->routeIs('admin.comments.*') ? 'active' : 'hover:bg-white/5 hover:text-white' }}"
                                :class="sidebarOpen ? 'px-3 justify-between' : 'px-0 justify-center relative'">
                                <div class="flex items-center"><i
                                        class="fas fa-comments w-6 text-center text-sm transition-colors"></i><span
                                        x-show="sidebarOpen"
                                        class="ml-3 font-medium text-sm font-mono whitespace-nowrap">Comments</span>
                                </div>
                                @php $pendingCount = \App\Models\Comment::where('status', 'pending')->count(); @endphp
                                @if ($pendingCount > 0)
                                    <span :class="sidebarOpen ? 'relative' : 'absolute top-0 right-0 -mt-1 -mr-1'"
                                        class="bg-yellow-500 text-black text-[10px] font-bold px-1.5 rounded-sm border border-[#0b1121]">{{ $pendingCount }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- System -->
                <div>
                    <p x-show="sidebarOpen"
                        class="px-4 text-[10px] font-bold font-mono text-slate-600 uppercase tracking-widest mb-2 mt-2 transition-opacity">
                        ./System</p>
                    <a href="{{ route('admin.activity-logs.index') }}"
                        class="internal-link nav-item flex items-center py-3 rounded-lg transition-all duration-200 group mx-2 {{ request()->routeIs('admin.activity-logs.*') ? 'active' : 'hover:bg-white/5 hover:text-white' }}"
                        :class="sidebarOpen ? 'px-3 justify-start' : 'px-0 justify-center'">
                        <i class="fas fa-shield-alt w-6 text-center text-sm transition-colors"></i><span
                            x-show="sidebarOpen"
                            class="ml-3 font-medium text-sm font-mono whitespace-nowrap">Security.log</span>
                    </a>
                </div>
            </nav>
            <!-- User Footer -->
            <div class="p-4 border-t border-white/5 bg-[#050a15] flex flex-col gap-4"
                :class="sidebarOpen ? 'items-stretch' : 'items-center'">
                <div class="flex items-center gap-3 overflow-hidden"
                    :class="sidebarOpen ? 'justify-start' : 'justify-center'">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=3b82f6&color=fff"
                        class="h-8 w-8 flex-shrink-0 rounded-md border border-white/10">
                    <div x-show="sidebarOpen" class="transition-opacity duration-300">
                        <p class="text-xs font-bold text-white truncate font-mono">
                            {{ Str::limit(Auth::user()->name, 12) }}</p>
                        <p class="text-[9px] text-green-400 font-mono">● Root Access</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit"
                        class="group flex items-center gap-2 bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white border border-red-500/20 transition-all duration-300"
                        :class="sidebarOpen ? 'w-full px-3 py-2 rounded justify-center' :
                            'w-10 h-10 rounded-full justify-center mx-auto'"><i
                            class="fas fa-power-off text-xs group-hover:scale-110 transition-transform"></i><span
                            x-show="sidebarOpen" class="text-xs font-mono font-bold">LOGOUT</span></button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <!-- BACKGROUND DI SINI DITIPISKAN (bg-[#030712]/50) supaya Matrix di belakang kelihatan -->
        <div class="flex-1 flex flex-col h-full relative overflow-hidden bg-[#030712]/50 backdrop-blur-sm">

            <!-- Topbar -->
            <header
                class="h-16 flex items-center justify-between px-8 border-b border-white/5 z-20 bg-[#030712]/40 backdrop-blur-md">
                <div class="flex items-center gap-2 text-sm font-mono text-slate-500">
                    <span class="text-blue-500">root@admin</span><span>:</span><span>~</span><span>/</span><span
                        class="text-white">@yield('header')</span><span class="animate-pulse">_</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" target="_blank"
                        class="group flex items-center gap-2 px-3 py-1.5 bg-green-500/10 border border-green-500/30 rounded text-green-400 hover:bg-green-500 hover:text-black transition-all duration-300">
                        <i class="fas fa-play text-xs"></i><span
                            class="text-xs font-mono font-bold hidden sm:inline">Run Build</span>
                    </a>
                    <div
                        class="hidden lg:block px-3 py-1 bg-white/5 rounded border border-white/5 text-xs font-mono text-slate-400">
                        <i class="far fa-clock mr-1"></i> <span id="digital-clock">...</span>
                    </div>
                </div>
            </header>

            <!-- Scrollable Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto px-6 md:px-10 py-8 scroll-smooth relative z-10">
                <div class="max-w-7xl mx-auto min-h-[85vh]">
                    @if (session('success'))
                        <div
                            class="mb-6 p-4 bg-green-900/20 border-l-4 border-green-500 text-green-400 font-mono text-sm shadow-lg flex items-center gap-3">
                            <i class="fas fa-check-circle"></i>
                            <div><span class="font-bold block text-xs opacity-70">SYSTEM
                                    NOTIFICATION</span><span>{{ session('success') }}</span></div>
                        </div>
                    @endif
                    @yield('content')
                </div>

                <!-- Footer -->
                <div
                    class="mt-8 pt-4 border-t border-white/5 flex justify-between items-center text-[10px] text-slate-600 font-mono uppercase">
                    <div><span>Branch: </span><span class="text-blue-400">main</span><span
                            class="mx-2">|</span><span>PHP: {{ phpversion() }}</span></div>
                    <div><span>UTF-8</span><span class="mx-2">|</span><i
                            class="fas fa-check-double text-blue-500"></i> Prettier</div>
                </div>
            </main>
        </div>
    </div>

    <!-- SCRIPTS -->
    <script>
        // 1. Clock
        function updateClock() {
            document.getElementById('digital-clock').innerText = new Date().toLocaleTimeString('id-ID', {
                hour12: false
            });
        }
        setInterval(updateClock, 1000);
        updateClock();

        // 2. Loading & Click Animation
        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.getElementById('loader-overlay');
            const bar = document.getElementById('loader-bar');
            setTimeout(() => {
                bar.style.width = '100%';
            }, 100);
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }, 800);

            document.querySelectorAll('.internal-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    if (this.href === window.location.href) return;
                    loader.style.display = 'flex';
                    void loader.offsetWidth;
                    loader.style.opacity = '1';
                    bar.style.width = '30%';
                    document.getElementById('loader-text').innerText = "EXECUTING MODULE...";
                    setTimeout(() => {
                        bar.style.width = '70%';
                    }, 200);
                });
            });

            // 3. MATRIX RAIN EFFECT (FIXED)
            const canvas = document.getElementById('matrix-rain');
            const ctx = canvas.getContext('2d');

            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            const chars = 'ABCDEF0123456789アイウエオカキクケコサシスセソタチツテトナニヌネノハヒフヘホマミムメモヤユヨラリルレロワヲン';
            const fontSize = 14;
            const columns = canvas.width / fontSize;
            const drops = Array(Math.floor(columns)).fill(1);

            function drawMatrix() {
                // Background fade effect (hitam transparan)
                ctx.fillStyle = 'rgba(2, 6, 23, 0.05)';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                // Warna Teks Matrix (Cyan Neon)
                ctx.fillStyle = '#06b6d4'; // Cyan-500 biar kontras dengan background gelap
                ctx.font = fontSize + 'px monospace';

                for (let i = 0; i < drops.length; i++) {
                    const text = chars.charAt(Math.floor(Math.random() * chars.length));
                    ctx.fillText(text, i * fontSize, drops[i] * fontSize);

                    if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) drops[i] = 0;
                    drops[i]++;
                }
            }
            setInterval(drawMatrix, 40);
        });
    </script>
</body>

</html>
