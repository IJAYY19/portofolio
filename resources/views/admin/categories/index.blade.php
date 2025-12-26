@extends('layouts.admin')

@section('title', 'System Categories')
@section('header', 'Tag Registry')

@section('content')
    <!-- Alpine.js is required for the modal interaction -->
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;600;800&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        /* Tech Background & Glass */
        .glass-registry {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
        }

        .dark .glass-registry {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        /* Glitch Text Effect on Hover */
        .glitch-hover:hover {
            text-shadow: 2px 0 rgba(255, 0, 0, 0.5), -2px 0 rgba(0, 255, 255, 0.5);
        }

        /* Custom Scrollbar */
        .registry-scroll::-webkit-scrollbar {
            height: 6px;
            width: 6px;
        }

        .registry-scroll::-webkit-scrollbar-thumb {
            background: #d97706;
            border-radius: 4px;
        }

        .registry-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- WRAPPER with Alpine Data -->
    <div x-data="{
        deleteModalOpen: false,
        targetUrl: '',
        targetName: ''
    }" class="animate-fade-in-up font-sans min-h-screen pb-20 relative">

        <!-- Background Grid Decoration -->
        <div class="fixed inset-0 z-[-1] opacity-20 pointer-events-none"
            style="background-image: radial-gradient(#fbbf24 1px, transparent 1px); background-size: 32px 32px;">
        </div>

        <!-- 1. TOP COMMAND BAR -->
        <div class="flex flex-col md:flex-row justify-between items-end md:items-center mb-8 gap-6">

            <!-- Breadcrumbs / Status -->
            <div class="flex items-center gap-4">
                <div class="relative group">
                    <div class="absolute inset-0 bg-amber-500 blur-lg opacity-20 group-hover:opacity-40 transition-opacity">
                    </div>
                    <div
                        class="relative w-14 h-14 rounded-xl bg-gradient-to-br from-amber-100 to-orange-100 dark:from-amber-900/20 dark:to-orange-900/20 flex items-center justify-center border border-amber-200 dark:border-amber-700/50">
                        <i class="fas fa-cubes text-2xl text-amber-600 dark:text-amber-400"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-3xl font-black text-gray-800 dark:text-white tracking-tight">
                        CATEGORIES <span class="text-gray-300 dark:text-gray-700">.DB</span>
                    </h3>
                </div>
            </div>

            <!-- Add Button (Cyber Button) -->
            <a href="{{ route('admin.categories.create') }}"
                class="group relative inline-flex items-center justify-center px-6 py-3 overflow-hidden font-mono font-medium tracking-tighter text-white bg-gray-800 dark:bg-white dark:text-gray-900 rounded-lg group">
                <span
                    class="absolute w-0 h-0 transition-all duration-500 ease-out bg-blue-600 rounded-full group-hover:w-56 group-hover:h-56"></span>
                <span
                    class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-gray-700"></span>
                <span class="relative flex items-center gap-2 group-hover:text-white transition-colors">
                    <i class="fas fa-plus-square"></i> NEW CATEGORI()
                </span>
            </a>
        </div>

        <!-- 2. MAIN REGISTRY TABLE -->
        <div class="glass-registry rounded-2xl overflow-hidden relative">
            <!-- Top Bar Decoration -->
            <div class="h-1 w-full bg-gradient-to-r from-amber-500 via-orange-500 to-yellow-500"></div>

            <div class="overflow-x-auto registry-scroll">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50/80 dark:bg-gray-800/80 text-xs font-mono text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                            <th class="py-4 px-6 w-20">#_ID</th>
                            <th class="py-4 px-6">IDENTIFIER_NAME</th>
                            <th class="py-4 px-6">LINKED_ASSETS</th>
                            <th class="py-4 px-6 text-right">EXECUTE</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @forelse($categories as $index => $category)
                            <tr
                                class="group hover:bg-amber-50/50 dark:hover:bg-amber-900/10 transition-colors duration-200">

                                <!-- ID -->
                                <td class="py-4 px-6 font-mono text-gray-400 text-xs">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </td>

                                <!-- Name -->
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <i
                                            class="fas fa-folder text-amber-300 dark:text-amber-700 group-hover:text-amber-500 transition-colors"></i>
                                        <span
                                            class="font-bold text-gray-700 dark:text-gray-200 text-sm font-mono bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded border border-gray-200 dark:border-gray-700 group-hover:border-amber-500/50 transition-colors">
                                            "{{ $category->name }}"
                                        </span>
                                    </div>
                                </td>

                                <!-- Stats / Linked Assets -->
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-4">
                                        <!-- Projects Count -->
                                        <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400"
                                            title="Projects">
                                            <div
                                                class="w-2 h-2 rounded-full {{ $category->portfolios->count() > 0 ? 'bg-blue-500 animate-pulse' : 'bg-gray-300' }}">
                                            </div>
                                            <span class="font-mono">PROJ:{{ $category->portfolios->count() }}</span>
                                        </div>

                                        <div class="h-3 w-px bg-gray-300 dark:bg-gray-700"></div>

                                        <!-- Blogs Count -->
                                        <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400"
                                            title="Articles">
                                            <div
                                                class="w-2 h-2 rounded-full {{ $category->blogs->count() > 0 ? 'bg-green-500 animate-pulse' : 'bg-gray-300' }}">
                                            </div>
                                            <span class="font-mono">BLOG:{{ $category->blogs->count() }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-6 text-right">
                                    <div
                                        class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="w-8 h-8 flex items-center justify-center rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-amber-500 hover:text-white transition-all hover:shadow-[0_0_10px_rgba(245,158,11,0.5)]">
                                            <i class="fas fa-terminal text-xs"></i>
                                        </a>

                                        <button
                                            @click="
                                                deleteModalOpen = true;
                                                targetUrl = '{{ route('admin.categories.destroy', $category->id) }}';
                                                targetName = '{{ addslashes($category->name) }}';
                                            "
                                            class="w-8 h-8 flex items-center justify-center rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-red-500 hover:text-white transition-all hover:shadow-[0_0_10px_rgba(239,68,68,0.5)]">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12">
                                    <div class="flex flex-col items-center justify-center text-gray-400 opacity-50">
                                        <i class="fas fa-search text-3xl mb-2"></i>
                                        <span class="font-mono text-xs">REGISTRY_EMPTY</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination Footer -->
            <div
                class="px-6 py-3 border-t border-gray-100 dark:border-gray-700 bg-gray-50/30 dark:bg-gray-800/30 flex justify-between items-center">
                <span class="text-[10px] font-mono text-gray-400">TOTAL_RECORDS: {{ $categories->count() }}</span>
                <!-- {{-- $categories->links() --}} -->
            </div>
        </div>

        <!-- ========================================== -->
        <!-- SYSTEM WARNING MODAL (Pop-up) -->
        <!-- ========================================== -->
        <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Dimmed Backdrop -->
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="deleteModalOpen = false"></div>

            <!-- Modal Panel -->
            <div class="relative w-full max-w-md bg-gray-900 border border-red-500/30 rounded-xl shadow-[0_0_50px_rgba(220,38,38,0.3)] overflow-hidden transform transition-all"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90 translate-y-4">

                <!-- Header Warning Scanline -->
                <div class="h-1 w-full bg-gradient-to-r from-red-600 via-orange-500 to-red-600 animate-pulse"></div>

                <div class="p-6 text-center relative z-10">
                    <!-- Icon -->
                    <div
                        class="mx-auto flex items-center justify-center w-16 h-16 rounded-full bg-red-900/30 mb-6 border border-red-500/30 relative">
                        <div
                            class="absolute inset-0 rounded-full border border-dashed border-red-500/40 animate-[spin_10s_linear_infinite]">
                        </div>
                        <i class="fas fa-biohazard text-3xl text-red-500"></i>
                    </div>

                    <h3 class="text-xl font-mono font-bold text-white mb-2 tracking-wide">
                        <span class="text-red-500">&lt;WARNING&gt;</span> DELETE ACTION
                    </h3>

                    <p class="text-gray-400 text-sm mb-6 font-sans">
                        Removing category <span class="text-white font-bold bg-gray-800 px-2 rounded"
                            x-text="targetName"></span> may detach linked portfolios and articles.
                        <br><span class="text-red-400 text-xs mt-2 block">This process is irreversible.</span>
                    </p>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 justify-center">
                        <button @click="deleteModalOpen = false"
                            class="px-6 py-2 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 border border-gray-700 font-mono text-xs transition-colors">
                            ABORT
                        </button>

                        <form :action="targetUrl" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-6 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white font-mono text-xs font-bold shadow-lg shadow-red-600/20 border border-red-500 flex items-center gap-2 transition-all hover:scale-105">
                                <i class="fas fa-trash"></i> CONFIRM_DELETE
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Background Noise (Optional Texture) -->
                <div
                    class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 pointer-events-none">
                </div>
            </div>
        </div>

    </div>
@endsection
