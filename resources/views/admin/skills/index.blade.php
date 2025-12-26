@extends('layouts.admin')

@section('title', 'Skill Matrix')
@section('header', 'Tech Stack Modules')

@section('content')
    <!-- Script Alpine.js (Jika belum ada di layout utama) -->
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700;800&family=Rajdhani:wght@500;600;700&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-tech {
            font-family: 'Rajdhani', sans-serif;
        }

        /* Card Hover Effects */
        .skill-card {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .skill-card:hover {
            transform: translateY(-5px);
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.2);
        }

        .skill-card:hover .icon-glow {
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));
            transform: scale(1.1);
        }

        /* Progress Bar Animation */
        @keyframes loadProgress {
            from {
                width: 0;
            }
        }

        .animate-progress {
            animation: loadProgress 1.5s ease-out forwards;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- WRAPPER (Alpine Data) -->
    <div x-data="{
        deleteModalOpen: false,
        deleteUrl: '',
        skillName: ''
    }" class="animate-fade-in-up min-h-screen pb-20 font-tech">

        <!-- 1. HEADER SECTION -->
        <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-10 gap-6">
            <div class="flex items-center gap-4">
                <div
                    class="w-14 h-14 rounded-full bg-blue-500/10 border border-blue-500/30 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-blue-500/20 animate-pulse rounded-full"></div>
                    <i class="fas fa-microchip text-2xl text-blue-400 relative z-10"></i>
                </div>
                <div>
                    <h3 class="text-3xl font-bold text-gray-800 dark:text-white tracking-wide uppercase">System Skills</h3>
                    <p class="text-sm font-mono text-blue-500">>> Modules Loaded: {{ $skills->count() }}</p>
                </div>
            </div>

            <a href="{{ route('admin.skills.create') }}"
                class="group relative inline-flex items-center justify-center px-6 py-3 overflow-hidden font-mono font-medium tracking-tighter text-white bg-gray-800 dark:bg-white dark:text-gray-900 rounded-lg group">
                <span
                    class="absolute w-0 h-0 transition-all duration-500 ease-out bg-blue-600 rounded-full group-hover:w-56 group-hover:h-56"></span>
                <span
                    class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-gray-700"></span>
                <span class="relative flex items-center gap-2 group-hover:text-white transition-colors">
                    <i class="fas fa-plus-square"></i> NEW SKILL()
                </span>
            </a>
        </div>

        <!-- 2. SKILL GRID -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @forelse($skills as $skill)
                <div class="skill-card group relative rounded-2xl p-5 flex flex-col items-center justify-between h-[220px]">

                    <!-- Decorative Corner -->
                    <div class="absolute top-0 right-0 p-2 opacity-50">
                        <div class="flex gap-1">
                            <div class="w-1 h-1 bg-gray-500 rounded-full"></div>
                            <div class="w-1 h-1 bg-gray-500 rounded-full"></div>
                        </div>
                    </div>

                    <!-- Icon Section -->
                    <div class="flex-1 flex flex-col items-center justify-center w-full relative z-10">
                        <div
                            class="w-16 h-16 mb-4 relative flex items-center justify-center transition-transform duration-500">
                            <!-- Background Blob -->
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-blue-500/10 to-purple-500/10 rounded-full blur-xl group-hover:opacity-100 transition-opacity">
                            </div>
                            <img src="{{ asset('storage/' . $skill->icon) }}"
                                class="icon-glow w-12 h-12 object-contain transition-all duration-300 relative z-10"
                                alt="{{ $skill->name }}">
                        </div>
                        <h4 class="font-bold text-lg text-gray-800 dark:text-gray-100 tracking-wide">{{ $skill->name }}
                        </h4>
                    </div>

                    <!-- Progress Section -->
                    <div class="w-full mt-2">
                        <div class="flex justify-between items-end mb-1">
                            <span class="text-[10px] font-mono text-gray-400 uppercase">Sync_Rate</span>
                            <span class="text-xs font-mono font-bold text-cyan-500">{{ $skill->percentage }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 h-1.5 rounded-full overflow-hidden relative">
                            <div class="absolute inset-0 bg-gray-800/50 w-full h-full z-0"></div>
                            <div class="h-full bg-gradient-to-r from-blue-500 via-cyan-400 to-teal-400 animate-progress rounded-full relative z-10 shadow-[0_0_10px_rgba(34,211,238,0.5)]"
                                style="width: {{ $skill->percentage }}%"></div>
                        </div>
                    </div>

                    <!-- HOVER OVERLAY ACTIONS -->
                    <div
                        class="absolute inset-0 bg-gray-900/90 backdrop-blur-sm rounded-2xl flex items-center justify-center gap-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform scale-95 group-hover:scale-100 z-20 border border-gray-600">

                        <!-- Edit -->
                        <a href="{{ route('admin.skills.edit', $skill->id) }}"
                            class="w-10 h-10 rounded-lg bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 flex items-center justify-center hover:bg-yellow-500 hover:text-black hover:scale-110 transition-all"
                            title="Config">
                            <i class="fas fa-cog animate-[spin_4s_linear_infinite]"></i>
                        </a>

                        <!-- Delete Button Trigger -->
                        <button
                            @click="
                                deleteModalOpen = true; 
                                deleteUrl = '{{ route('admin.skills.destroy', $skill->id) }}';
                                skillName = '{{ $skill->name }}';
                            "
                            class="w-10 h-10 rounded-lg bg-red-500/20 text-red-500 border border-red-500/50 flex items-center justify-center hover:bg-red-500 hover:text-white hover:scale-110 transition-all"
                            title="Uninstall">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>

                </div>
            @empty
                <div
                    class="col-span-full py-20 text-center border-2 border-dashed border-gray-300 dark:border-gray-700 rounded-3xl opacity-60 hover:opacity-100 transition-opacity">
                    <i class="fas fa-plug text-4xl text-gray-400 mb-3"></i>
                    <p class="font-mono text-gray-500">NO_MODULES_DETECTED</p>
                </div>
            @endforelse
        </div>

        <!-- ========================================== -->
        <!-- CUSTOM UNINSTALL MODAL -->
        <!-- ========================================== -->
        <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="deleteModalOpen = false"></div>

            <!-- Modal Window -->
            <div class="relative w-full max-w-sm bg-gray-900 border-2 border-red-500/40 rounded-xl overflow-hidden shadow-[0_0_40px_rgba(239,68,68,0.4)] transform transition-all"
                x-transition:enter="transition cubic-bezier(0.175, 0.885, 0.32, 1.275) duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90">

                <!-- Header Warning -->
                <div class="bg-red-500/10 p-4 border-b border-red-500/30 flex items-center justify-between">
                    <span class="text-red-500 font-mono font-bold text-xs animate-pulse">SYSTEM WARNING</span>
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                </div>

                <div class="p-6 text-center">
                    <div class="w-16 h-16 mx-auto mb-4 relative">
                        <div
                            class="absolute inset-0 border-4 border-t-red-500 border-r-transparent border-b-red-500 border-l-transparent rounded-full animate-spin">
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center text-red-500 text-xl font-bold">!
                        </div>
                    </div>

                    <h3 class="text-xl font-bold text-white mb-2">Uninstall Module?</h3>
                    <p class="text-gray-400 text-sm mb-6 font-mono">
                        Are you sure you want to remove <br>
                        <span class="text-white bg-red-900/50 px-2 py-0.5 rounded border border-red-500/30"
                            x-text="skillName"></span> from the system?
                    </p>

                    <div class="grid grid-cols-2 gap-3">
                        <button @click="deleteModalOpen = false"
                            class="py-2 rounded-lg border border-gray-600 text-gray-400 hover:bg-gray-800 hover:text-white transition-colors font-mono text-sm">
                            CANCEL
                        </button>

                        <form :action="deleteUrl" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-mono text-sm font-bold shadow-lg shadow-red-600/20 transition-all hover:scale-105">
                                UNINSTALL
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Footer Decor -->
                <div class="h-1 bg-gradient-to-r from-red-900 via-red-500 to-red-900 w-full"></div>
            </div>
        </div>

    </div>
@endsection
