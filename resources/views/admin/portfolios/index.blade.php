@extends('layouts.admin')

@section('title', 'Manage Portfolios')
@section('header', 'Portfolio Repository')

@section('content')
    <!-- Pastikan Alpine.js dimuat (biasanya sudah ada di layout default Laravel/Tailwind) -->
    <!-- Jika belum ada, uncomment baris di bawah ini: -->
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;600&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        /* Glass & Tech Styles */
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .dark .glass-panel {
            background: rgba(17, 24, 39, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        .tech-border-bottom {
            background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.5), transparent);
            height: 1px;
            width: 100%;
        }

        /* Modal Animation */
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- WRAPPER UTAMA (Menggunakan Alpine Data untuk Modal) -->
    <div x-data="{
        showDeleteModal: false,
        deleteUrl: '',
        itemTitle: ''
    }" class="animate-fade-in-up font-sans min-h-screen pb-10">

        <!-- 1. HEADER SECTION (Command Line Style) -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div class="flex items-center gap-3">
                <div class="p-3 bg-blue-500/10 rounded-lg border border-blue-500/20 text-blue-500">
                    <i class="fas fa-folder-tree text-xl"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2 text-xs font-mono text-gray-400 mb-1">
                        <span>root@admin</span>
                        <span class="text-blue-500">/</span>
                        <span>src</span>
                        <span class="text-blue-500">/</span>
                        <span class="text-white">portfolios</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white tracking-tight">Project Management</h3>
                </div>
            </div>

            <a href="{{ route('admin.portfolios.create') }}"
                class="group relative inline-flex items-center justify-center px-6 py-3 overflow-hidden font-mono font-medium tracking-tighter text-white bg-gray-800 dark:bg-white dark:text-gray-900 rounded-lg group">
                <span
                    class="absolute w-0 h-0 transition-all duration-500 ease-out bg-blue-600 rounded-full group-hover:w-56 group-hover:h-56"></span>
                <span
                    class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-gray-700"></span>
                <span class="relative flex items-center gap-2 group-hover:text-white transition-colors">
                    <i class="fas fa-plus-square"></i> NEW PORTOFOLIO()
                </span>
            </a>
        </div>

        <!-- 2. TABLE CARD (Glassmorphism) -->
        <div class="glass-panel rounded-2xl overflow-hidden shadow-xl relative">
            <!-- Decorative Top Border -->
            <div
                class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-blue-500 opacity-50">
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50/50 dark:bg-gray-800/50 text-xs uppercase font-mono tracking-wider text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                            <th class="py-4 px-6">Preview</th>
                            <th class="py-4 px-6">Project Info</th>
                            <th class="py-4 px-6">Description</th>
                            <th class="py-4 px-6 text-center">Controls</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @forelse($portfolios as $portfolio)
                            <tr class="group hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-colors duration-300">
                                <!-- Image Column -->
                                <td class="py-4 px-6">
                                    <div
                                        class="relative w-24 h-16 rounded-lg overflow-hidden border border-gray-200 dark:border-gray-600 group-hover:border-blue-400 transition-all shadow-sm group-hover:shadow-blue-500/20">
                                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="Img"
                                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                        <!-- Overlay Tech Effect -->
                                        <div
                                            class="absolute inset-0 bg-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                        </div>
                                    </div>
                                </td>

                                <!-- Info Column -->
                                <td class="py-4 px-6">
                                    <h4
                                        class="font-bold text-gray-800 dark:text-white text-base mb-1 font-sans group-hover:text-blue-500 transition-colors">
                                        {{ $portfolio->title }}
                                    </h4>
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded text-[10px] font-mono font-bold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-600 group-hover:border-blue-500/50 group-hover:text-blue-500 transition-all">
                                        &lt;{{ $portfolio->category->name ?? 'null' }} /&gt;
                                    </span>
                                </td>

                                <!-- Description Column -->
                                <td class="py-4 px-6 max-w-xs">
                                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate font-mono opacity-80">
                                        // {{ Str::limit($portfolio->description, 50) }}
                                    </p>
                                </td>

                                <!-- Actions Column -->
                                <td class="py-4 px-6">
                                    <div class="flex items-center justify-center gap-3">
                                        <!-- Edit Button -->
                                        <a href="{{ route('admin.portfolios.edit', $portfolio->id) }}"
                                            class="w-10 h-10 rounded-full flex items-center justify-center bg-yellow-500/10 text-yellow-600 dark:text-yellow-400 hover:bg-yellow-500 hover:text-white hover:scale-110 transition-all duration-300 border border-yellow-500/20"
                                            title="Edit Source">
                                            <i class="fas fa-pen-nib"></i>
                                        </a>

                                        <!-- Delete Button (Trigger Modal) -->
                                        <button
                                            @click="
                                                showDeleteModal = true;
                                                deleteUrl = '{{ route('admin.portfolios.destroy', $portfolio->id) }}';
                                                itemTitle = '{{ addslashes($portfolio->title) }}';
                                            "
                                            class="w-10 h-10 rounded-full flex items-center justify-center bg-red-500/10 text-red-600 dark:text-red-400 hover:bg-red-500 hover:text-white hover:scale-110 transition-all duration-300 border border-red-500/20 shadow-lg hover:shadow-red-500/40"
                                            title="Delete Project">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-16 text-center">
                                    <div class="flex flex-col items-center justify-center opacity-50">
                                        <div
                                            class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 animate-pulse">
                                            <i class="fas fa-box-open text-3xl text-gray-400"></i>
                                        </div>
                                        <p class="text-lg font-bold text-gray-500 dark:text-gray-400 font-mono">
                                            DATABASE_EMPTY</p>
                                        <p class="text-sm text-gray-400">No project data found in repository.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Pagination area if needed -->
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 bg-gray-50/30 dark:bg-gray-800/30">
                <!-- {{-- $portfolios->links() --}} -->
            </div>
        </div>


        <!-- ========================================== -->
        <!-- CUSTOM DELETE MODAL (Alpine.js Controlled) -->
        <!-- ========================================== -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Backdrop Blur -->
            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" @click="showDeleteModal = false"></div>

            <!-- Modal Content -->
            <div class="relative w-full max-w-md bg-white dark:bg-gray-900 rounded-2xl shadow-[0_0_50px_rgba(239,68,68,0.25)] border border-red-500/20 overflow-hidden transform transition-all"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 scale-95">

                <!-- Danger Header -->
                <div
                    class="bg-red-50 dark:bg-red-900/20 p-6 flex justify-center border-b border-red-100 dark:border-red-900/30 relative overflow-hidden">
                    <div class="absolute inset-0 bg-red-500/5 pattern-grid-lg animate-pulse"></div>
                    <div
                        class="relative z-10 w-20 h-20 rounded-full bg-red-100 dark:bg-red-900/40 flex items-center justify-center mb-2 shadow-inner">
                        <i class="fas fa-exclamation-triangle text-4xl text-red-500 animate-bounce"></i>
                    </div>
                </div>

                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">System Warning</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-6">
                        Are you sure you want to delete project <br>
                        <span class="font-mono font-bold text-red-500 bg-red-50 dark:bg-red-900/20 px-2 py-0.5 rounded"
                            x-text="itemTitle"></span>?
                        <br>This action cannot be undone.
                    </p>

                    <div class="flex gap-3 justify-center">
                        <!-- Cancel Button -->
                        <button @click="showDeleteModal = false"
                            class="px-5 py-2.5 rounded-xl border border-gray-200 dark:border-gray-600 text-gray-600 dark:text-gray-300 font-medium hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                            Cancel
                        </button>

                        <!-- Confirm Button -->
                        <form :action="deleteUrl" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-700 text-white font-bold shadow-lg shadow-red-500/30 hover:shadow-red-500/50 hover:-translate-y-0.5 transition-all flex items-center gap-2">
                                <i class="fas fa-trash"></i> Yes, Delete It
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Progress Bar Style Bottom -->
                <div class="h-1 w-full bg-gray-100 dark:bg-gray-800">
                    <div class="h-full bg-red-500 w-full animate-[shrink_3s_linear_forwards]"></div>
                </div>
            </div>
        </div>

    </div>
@endsection
