@extends('layouts.admin')

@section('title', 'Command Center')
@section('header', 'System Overview')

@section('content')
    <!-- FONT: JetBrains Mono untuk nuansa Coding/RPL -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700;800&family=Inter:wght@400;600;800&display=swap');

        :root {
            --primary-glow: 59, 130, 246;
            /* Blue */
            --accent-glow: 16, 185, 129;
            /* Green */
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Tech Background Pattern */
        .bg-tech-pattern {
            background-image: radial-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        /* Glass Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .dark .glass-card {
            background: rgba(17, 24, 39, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Neon Glow Hover */
        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(var(--primary-glow), 0.4);
            border-color: rgba(var(--primary-glow), 0.8);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #4B5563;
            border-radius: 10px;
        }

        /* Animations */
        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
    </style>

    <!-- MAIN WRAPPER -->
    <div class="animate-fade-in-up space-y-8 relative">

        <!-- Decorative Background Gradients -->
        <div class="fixed inset-0 z-[-1] pointer-events-none">
            <div
                class="absolute top-0 left-1/4 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl filter opacity-50 animate-pulse">
            </div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl filter opacity-50 animate-pulse"
                style="animation-delay: 2s"></div>
        </div>

        <!-- 0. WELCOME TERMINAL (RPL TOUCH) -->
        <div class="glass-card rounded-xl p-4 border-l-4 border-blue-500 flex items-center justify-between">
            <div class="font-mono text-xs md:text-sm text-gray-600 dark:text-gray-300">
                <span class="text-green-500">root@admin:~$</span> ./init_dashboard.sh <br>
                <span class="text-blue-500">> Loading modules...</span> <span class="text-green-500">[OK]</span><br>
                <span class="text-gray-400">> Welcome back, Master. Systems operational.</span>
            </div>
            <div class="hidden md:flex gap-2">
                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                <div class="w-3 h-3 rounded-full bg-green-500"></div>
            </div>
        </div>

        <!-- 1. STATISTIC CARDS (HUD Style) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Project Card -->
            <div
                class="glass-card rounded-2xl p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover-glow">
                <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-code text-8xl transform rotate-12"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="p-3 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-lg shadow-blue-500/30">
                            <i class="fas fa-laptop-code text-xl"></i>
                        </div>
                        <span
                            class="font-mono text-[10px] text-blue-500 bg-blue-100 dark:bg-blue-900/30 px-2 py-1 rounded border border-blue-200 dark:border-blue-800">
                            REPO.ACTIVE
                        </span>
                    </div>
                    <h3 class="text-4xl font-mono font-black text-gray-800 dark:text-white mb-1 tracking-tighter">
                        {{ str_pad($totalProjects, 2, '0', STR_PAD_LEFT) }}
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest font-semibold">Total
                        Projects</p>
                </div>
                <!-- Progress Line -->
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gray-100 dark:bg-gray-700">
                    <div class="h-full bg-blue-500 w-2/3 group-hover:w-full transition-all duration-500"></div>
                </div>
            </div>

            <!-- Blog Card -->
            <div class="glass-card rounded-2xl p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover-glow"
                style="--primary-glow: 16, 185, 129;">
                <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-file-alt text-8xl transform -rotate-12"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="p-3 rounded-lg bg-gradient-to-br from-emerald-400 to-green-600 text-white shadow-lg shadow-green-500/30">
                            <i class="fas fa-rss text-xl"></i>
                        </div>
                        <span
                            class="font-mono text-[10px] text-green-500 bg-green-100 dark:bg-green-900/30 px-2 py-1 rounded border border-green-200 dark:border-green-800">
                            LOGS.NEW
                        </span>
                    </div>
                    <h3 class="text-4xl font-mono font-black text-gray-800 dark:text-white mb-1 tracking-tighter">
                        {{ str_pad($totalBlogs, 2, '0', STR_PAD_LEFT) }}
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest font-semibold">Articles</p>
                </div>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gray-100 dark:bg-gray-700">
                    <div class="h-full bg-green-500 w-1/2 group-hover:w-full transition-all duration-500"></div>
                </div>
            </div>

            <!-- Categories Card -->
            <div class="glass-card rounded-2xl p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover-glow"
                style="--primary-glow: 245, 158, 11;">
                <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-folder-open text-8xl transform rotate-6"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="p-3 rounded-lg bg-gradient-to-br from-amber-400 to-orange-600 text-white shadow-lg shadow-orange-500/30">
                            <i class="fas fa-layer-group text-xl"></i>
                        </div>
                        <span
                            class="font-mono text-[10px] text-orange-500 bg-orange-100 dark:bg-orange-900/30 px-2 py-1 rounded border border-orange-200 dark:border-orange-800">
                            TAGS.DB
                        </span>
                    </div>
                    <h3 class="text-4xl font-mono font-black text-gray-800 dark:text-white mb-1 tracking-tighter">
                        {{ str_pad($totalCategories, 2, '0', STR_PAD_LEFT) }}
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest font-semibold">Categories
                    </p>
                </div>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gray-100 dark:bg-gray-700">
                    <div class="h-full bg-orange-500 w-3/4 group-hover:w-full transition-all duration-500"></div>
                </div>
            </div>

            <!-- Messages Card -->
            <div class="glass-card rounded-2xl p-6 relative overflow-hidden group hover:-translate-y-1 transition-all duration-300 hover-glow"
                style="--primary-glow: 239, 68, 68;">
                <div class="absolute top-0 right-0 p-3 opacity-5 group-hover:opacity-10 transition-opacity">
                    <i class="fas fa-comment-dots text-8xl transform -rotate-6"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="p-3 rounded-lg bg-gradient-to-br from-pink-500 to-red-600 text-white shadow-lg shadow-red-500/30">
                            <i class="fas fa-inbox text-xl"></i>
                        </div>
                        @if ($totalMessages > 0)
                            <span
                                class="animate-pulse font-mono text-[10px] text-red-500 bg-red-100 dark:bg-red-900/30 px-2 py-1 rounded border border-red-200 dark:border-red-800">
                                MSG.UNREAD
                            </span>
                        @else
                            <span
                                class="font-mono text-[10px] text-gray-400 bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">
                                NO.DATA
                            </span>
                        @endif
                    </div>
                    <h3 class="text-4xl font-mono font-black text-gray-800 dark:text-white mb-1 tracking-tighter">
                        {{ str_pad($totalMessages, 2, '0', STR_PAD_LEFT) }}
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest font-semibold">Inbox</p>
                </div>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-gray-100 dark:bg-gray-700">
                    <div class="h-full bg-red-500 w-1/3 group-hover:w-full transition-all duration-500"></div>
                </div>
            </div>
        </div>


        <!-- 2. MAIN SETTINGS GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- HERO EDITOR (Code Editor Style) -->
            <div class="lg:col-span-8">
                <div class="glass-card rounded-2xl overflow-hidden shadow-2xl">
                    <!-- Fake Window Header -->
                    <div
                        class="bg-gray-100 dark:bg-gray-900/80 px-4 py-2 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-terminal text-gray-400 text-xs"></i>
                            <span class="text-xs font-mono text-gray-500 font-bold">hero_config.blade.php</span>
                        </div>
                        <div class="text-[10px] text-gray-400 font-mono">EDIT MODE</div>
                    </div>

                    <div class="p-8 relative">
                        <!-- Decoration Grid -->
                        <div class="absolute inset-0 bg-tech-pattern opacity-30 pointer-events-none"></div>

                        <form action="{{ route('admin.settings.updateHero') }}" method="POST" enctype="multipart/form-data"
                            class="relative z-10">
                            @csrf
                            <div class="flex flex-col md:flex-row gap-8">

                                <!-- Avatar Uploader (Holographic feel) -->
                                <div class="w-full md:w-1/3 flex flex-col items-center justify-center">
                                    <div class="relative group cursor-pointer w-48 h-48">
                                        <!-- Spinning Border -->
                                        <div
                                            class="absolute inset-0 rounded-full border-2 border-dashed border-blue-400/30 animate-[spin_10s_linear_infinite]">
                                        </div>

                                        <div
                                            class="absolute inset-2 rounded-full overflow-hidden border-2 border-white dark:border-gray-600 shadow-2xl group-hover:border-blue-500 transition-colors duration-300 bg-gray-800">
                                            @if ($heroImage)
                                                <img src="{{ asset('storage/' . $heroImage) }}"
                                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 opacity-90 group-hover:opacity-100">
                                            @else
                                                <div
                                                    class="w-full h-full flex flex-col items-center justify-center text-gray-500">
                                                    <i class="fas fa-user-astronaut text-4xl mb-2"></i>
                                                    <span class="text-xs font-mono">NO_IMG</span>
                                                </div>
                                            @endif

                                            <!-- Upload Overlay -->
                                            <div
                                                class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 backdrop-blur-sm">
                                                <i
                                                    class="fas fa-cloud-upload-alt text-white text-3xl mb-1 animate-bounce"></i>
                                                <span class="text-[10px] text-white font-mono">UPLOAD.JPG</span>
                                            </div>
                                        </div>
                                        <input type="file" name="hero_image"
                                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20">
                                    </div>
                                    <p
                                        class="text-[10px] font-mono text-gray-400 mt-4 bg-gray-100 dark:bg-gray-800 px-3 py-1 rounded-full border border-gray-200 dark:border-gray-700">
                                        MAX_SIZE: 2MB | RATIO: 1:1
                                    </p>
                                </div>

                                <!-- Inputs (Terminal Style) -->
                                <div class="w-full md:w-2/3 space-y-5">
                                    <div class="group">
                                        <label class="block text-xs font-mono text-blue-500 mb-1">var <span
                                                class="text-purple-500">heroTitle</span> =</label>
                                        <div class="relative">
                                            <input type="text" name="hero_title" value="{{ $heroTitle }}"
                                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-green-400 font-bold font-mono transition-all"
                                                placeholder="'YOUR NAME'">
                                        </div>
                                    </div>

                                    <div class="group">
                                        <label class="block text-xs font-mono text-blue-500 mb-1">var <span
                                                class="text-purple-500">heroSubtitle</span> =</label>
                                        <div class="relative">
                                            <input type="text" name="hero_subtitle" value="{{ $heroSubtitle }}"
                                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-yellow-400 font-mono transition-all"
                                                placeholder="'Web Developer'">
                                        </div>
                                    </div>

                                    <div class="group">
                                        <label class="block text-xs font-mono text-blue-500 mb-1">const <span
                                                class="text-purple-500">description</span> =</label>
                                        <textarea name="hero_desc" rows="3"
                                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:text-gray-300 font-mono text-sm leading-relaxed resize-none">{{ $heroDesc }}</textarea>
                                    </div>

                                    <div class="flex justify-end pt-2">
                                        <button type="submit"
                                            class="group relative overflow-hidden bg-gray-900 dark:bg-white text-white dark:text-gray-900 px-6 py-2 rounded-lg font-bold font-mono text-sm hover:shadow-[0_0_20px_rgba(59,130,246,0.5)] transition-all">
                                            <span class="relative z-10 flex items-center">
                                                <i class="fas fa-save mr-2 group-hover:rotate-12 transition-transform"></i>
                                                SAVE_CHANGES();
                                            </span>
                                            <div
                                                class="absolute inset-0 h-full w-full scale-0 rounded-lg transition-all duration-300 group-hover:scale-100 group-hover:bg-blue-500/10">
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR SETTINGS -->
            <div class="lg:col-span-4 space-y-6">

                <!-- A. STATUS SYSTEM (Server Rack Style) -->
                <div class="glass-card rounded-2xl p-6 relative overflow-hidden">
                    <div class="flex justify-between items-center mb-6 border-b border-gray-100 dark:border-gray-700 pb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                <i class="fas fa-server text-gray-500"></i>
                            </div>
                            <h4 class="font-mono text-sm font-bold text-gray-700 dark:text-white">WORK_STATUS</h4>
                        </div>
                        <div class="animate-pulse w-2 h-2 rounded-full {{ $isAvailable ? 'bg-green-500' : 'bg-red-500' }}">
                        </div>
                    </div>

                    <div
                        class="text-center py-6 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-dashed border-gray-300 dark:border-gray-700 relative">
                        <!-- Scanline animation -->
                        <div
                            class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-white/20 to-transparent animate-[scan_2s_linear_infinite]">
                        </div>

                        <p class="text-[10px] font-mono text-gray-500 mb-2">CURRENT_STATE:</p>
                        <h2
                            class="text-2xl font-black font-mono {{ $isAvailable ? 'text-green-500' : 'text-red-500' }} tracking-tighter">
                            {{ $isAvailable ? 'AVAILABLE' : 'UNAVAILABLE' }}
                        </h2>

                        <form action="{{ route('admin.settings.updateStatus') }}" method="POST"
                            class="mt-4 flex justify-center">
                            @csrf
                            <label class="relative inline-flex items-center cursor-pointer group">
                                <input type="checkbox" name="is_available" value="1" class="sr-only peer"
                                    onchange="this.form.submit()" {{ $isAvailable ? 'checked' : '' }}>
                                <div
                                    class="w-14 h-8 bg-gray-200 dark:bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-green-600 shadow-inner">
                                </div>
                                <span
                                    class="absolute text-[8px] font-bold text-gray-400 mt-10 opacity-0 group-hover:opacity-100 transition-opacity">TOGGLE</span>
                            </label>
                        </form>
                    </div>
                </div>

                <!-- B. WA WIDGET (Communicator Style) -->
                <div class="glass-card rounded-2xl p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-full bg-green-500/20 flex items-center justify-center text-green-500">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h3 class="font-mono text-sm font-bold text-gray-800 dark:text-white">COMM_LINK</h3>
                    </div>

                    <form action="{{ route('admin.settings.updateWhatsApp') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400 group-focus-within:text-green-500 transition-colors">
                                <i class="fas fa-hashtag text-xs"></i>
                            </span>
                            <input type="text" name="wa_number" value="{{ $waNumber }}"
                                class="w-full pl-8 pr-4 py-2 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-600 rounded-md focus:ring-1 focus:ring-green-500 dark:text-white font-mono text-sm"
                                placeholder="628...">
                        </div>
                        <div class="relative group">
                            <span
                                class="absolute top-2.5 left-3 text-gray-400 group-focus-within:text-green-500 transition-colors">
                                <i class="fas fa-quote-left text-xs"></i>
                            </span>
                            <textarea name="wa_message" rows="2"
                                class="w-full pl-8 pr-4 py-2 bg-gray-50 dark:bg-gray-900/50 border border-gray-200 dark:border-gray-600 rounded-md focus:ring-1 focus:ring-green-500 dark:text-white font-mono text-sm resize-none">{{ $waMessage }}</textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-2 rounded-md font-mono text-xs font-bold hover:shadow-lg hover:shadow-green-500/20 transition-all flex justify-center items-center gap-2">
                            UPDATE_CONFIG <i class="fas fa-sync-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>


        <!-- 3. ANALYTICS & LEADERBOARD (Dashboard Monitor) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pb-10">

            <!-- Chart -->
            <div class="lg:col-span-2 glass-card rounded-2xl p-6 border-t-4 border-blue-500">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                            <i class="fas fa-chart-line text-blue-500"></i> TRAFFIC_ANALYSIS
                        </h3>
                        <p class="text-[10px] text-gray-400 font-mono">Realtime packet monitoring</p>
                    </div>
                    <!-- Fake Live Indicator -->
                    <div class="flex items-center gap-2 bg-black/5 dark:bg-white/5 px-2 py-1 rounded">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        <span class="text-[10px] font-mono font-bold text-blue-600 dark:text-blue-400">LIVE</span>
                    </div>
                </div>
                <div class="relative h-72 w-full">
                    <canvas id="visitorChart"></canvas>
                </div>
            </div>

            <!-- Top Projects -->
            <div class="lg:col-span-1 glass-card rounded-2xl overflow-hidden flex flex-col">
                <div class="p-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                    <h3 class="font-bold text-gray-800 dark:text-white flex items-center gap-2">
                        <i class="fas fa-crown text-yellow-500 animate-float"></i> TOP_REPOSITORIES
                    </h3>
                </div>

                <div class="flex-1 overflow-y-auto max-h-[300px] p-2 space-y-2 custom-scrollbar">
                    @forelse($popularProjects as $index => $project)
                        <div
                            class="flex items-center justify-between p-3 rounded-xl bg-white dark:bg-gray-900 border border-transparent hover:border-blue-500/30 transition-all group">
                            <div class="flex items-center gap-3">
                                <!-- Rank Badge tech style -->
                                <div
                                    class="w-6 h-6 flex items-center justify-center rounded font-mono text-xs font-bold
                                    {{ $index == 0
                                        ? 'bg-yellow-500 text-black shadow-[0_0_10px_rgba(234,179,8,0.5)]'
                                        : ($index == 1
                                            ? 'bg-gray-300 text-black'
                                            : ($index == 2
                                                ? 'bg-orange-400 text-black'
                                                : 'bg-gray-800 text-gray-400 border border-gray-700')) }}">
                                    #{{ $index + 1 }}
                                </div>
                                <div class="overflow-hidden">
                                    <p
                                        class="font-bold text-gray-700 dark:text-gray-200 text-sm truncate w-32 group-hover:text-blue-500 font-mono">
                                        {{ $project->title }}
                                    </p>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-wide">
                                        <span class="text-blue-400">&lt;</span>{{ $project->category->name }}<span
                                            class="text-blue-400">/&gt;</span>
                                    </p>
                                </div>
                            </div>
                            <div class="text-right bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded">
                                <span
                                    class="text-xs font-bold text-gray-700 dark:text-gray-300 block font-mono">{{ $project->likes_count }}</span>
                                <i class="fas fa-heart text-[10px] text-red-500"></i>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center text-gray-400 opacity-50">
                            <i class="fas fa-database text-3xl mb-2"></i>
                            <span class="font-mono text-xs">NO_DATA_FOUND</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- SCRIPT CHART (Configured for Dark Mode/Tech Theme) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Check for Dark Mode Preference
        const isDarkMode = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        const gridColor = isDarkMode ? 'rgba(255, 255, 255, 0.1)' : 'rgba(0, 0, 0, 0.05)';
        const textColor = isDarkMode ? '#9CA3AF' : '#6B7280';

        const ctx = document.getElementById('visitorChart').getContext('2d');

        // Gradient Fill
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // Blue start
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)'); // Transparent end

        const visitorChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Traffic',
                    data: {!! json_encode($chartValues) !!},
                    borderColor: '#3B82F6', // Blue Neon
                    backgroundColor: gradient,
                    borderWidth: 2,
                    pointBackgroundColor: '#111827',
                    pointBorderColor: '#3B82F6',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: '#60A5FA',
                    fill: true,
                    tension: 0.4 // Smooth curves
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        titleFont: {
                            family: 'JetBrains Mono'
                        },
                        bodyFont: {
                            family: 'JetBrains Mono'
                        },
                        padding: 10,
                        cornerRadius: 4,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return '> Visitors: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: gridColor,
                            borderDash: [4, 4]
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                family: 'JetBrains Mono',
                                size: 10
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: textColor,
                            font: {
                                family: 'JetBrains Mono',
                                size: 10
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
