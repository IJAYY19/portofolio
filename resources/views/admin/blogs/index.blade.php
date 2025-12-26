@extends('layouts.admin')

@section('title', 'Blog Console')
@section('header', 'Content Management System')

@section('content')
    <!-- Alpine.js & Custom Styles -->
    <!-- Pastikan Alpine.js sudah di-include di layout utama, jika belum, uncomment baris bawah: -->
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-sans {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Card Hover Glow Effect */
        .tech-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .tech-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px -10px rgba(59, 130, 246, 0.3);
            border-color: rgba(59, 130, 246, 0.5);
        }

        /* Modal Backdrop Blur */
        .glass-modal {
            background: rgba(17, 24, 39, 0.85);
            backdrop-filter: blur(12px);
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- MAIN APP CONTAINER (Alpine Data Scope) -->
    <div x-data="{
        showDeleteModal: false,
        deleteAction: '',
        articleTitle: ''
    }" class="animate-fade-in-up min-h-screen pb-20 font-sans">

        <!-- 1. HEADER SECTION (Command Center Style) -->
        <div
            class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4 border-b border-gray-200 dark:border-gray-800 pb-6">
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-xs font-mono text-blue-600 dark:text-blue-400">
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                    SYSTEM.LOGS / BLOG_DATA
                </div>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    Article Repository
                </h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 max-w-md">
                    Manage, edit, and publish your digital content to the network.
                </p>
            </div>

            <a href="{{ route('admin.blogs.create') }}"
                class="group relative inline-flex items-center justify-center px-6 py-3 overflow-hidden font-mono font-medium tracking-tighter text-white bg-gray-800 dark:bg-white dark:text-gray-900 rounded-lg group">
                <span
                    class="absolute w-0 h-0 transition-all duration-500 ease-out bg-blue-600 rounded-full group-hover:w-56 group-hover:h-56"></span>
                <span
                    class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-gray-700"></span>
                <span class="relative flex items-center gap-2 group-hover:text-white transition-colors">
                    <i class="fas fa-plus-square"></i> NEW ARTICLE()
                </span>
            </a>
        </div>

        <!-- 2. GRID LAYOUT -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($blogs as $blog)
                <!-- ARTICLE CARD -->
                <div
                    class="tech-card bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 overflow-hidden relative flex flex-col h-full group">

                    <!-- Image Area -->
                    <div class="relative h-52 overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <!-- Image -->
                        <img src="{{ asset('storage/' . $blog->thumbnail) }}" alt="Thumbnail"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 filter brightness-95 group-hover:brightness-100">

                        <!-- Overlay Gradient -->
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-transparent to-transparent opacity-80">
                        </div>

                        <!-- Category Badge (Top Left) -->
                        <div class="absolute top-4 left-4">
                            <span
                                class="px-3 py-1 bg-blue-600/90 backdrop-blur-md text-white text-[10px] font-mono font-bold uppercase tracking-widest rounded shadow-lg border border-blue-400/30">
                                {{ $blog->category->name }}
                            </span>
                        </div>

                        <!-- Date Badge (Top Right) -->
                        <div
                            class="absolute top-4 right-4 flex items-center gap-2 bg-black/50 backdrop-blur-sm px-2 py-1 rounded-full border border-white/10">
                            <i class="far fa-clock text-gray-300 text-xs"></i>
                            <span class="text-[10px] text-white font-mono">{{ $blog->created_at->format('d M') }}</span>
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div class="p-6 flex-1 flex flex-col relative">
                        <!-- Decorative Line -->
                        <div
                            class="absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-30">
                        </div>

                        <h3
                            class="text-xl font-bold text-gray-900 dark:text-white mb-3 leading-snug group-hover:text-blue-500 transition-colors">
                            {{ $blog->title }}
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-3 mb-6 font-sans leading-relaxed">
                            {{ Str::limit(strip_tags($blog->content), 120) }}
                        </p>

                        <!-- Footer Info -->
                        <div
                            class="mt-auto flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-800">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-6 h-6 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center text-[10px] text-white font-bold">
                                    {{ substr($blog->user->name ?? 'A', 0, 1) }}
                                </div>
                                <span
                                    class="text-xs font-mono text-gray-500 dark:text-gray-400">{{ $blog->user->name ?? 'Admin' }}</span>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                                    class="w-8 h-8 flex items-center justify-center rounded bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-yellow-500 hover:text-white transition-all"
                                    title="Edit Article">
                                    <i class="fas fa-pen text-xs"></i>
                                </a>

                                <!-- Delete Trigger -->
                                <button
                                    @click="
                                        showDeleteModal = true;
                                        deleteAction = '{{ route('admin.blogs.destroy', $blog->id) }}';
                                        articleTitle = '{{ addslashes($blog->title) }}';
                                    "
                                    class="w-8 h-8 flex items-center justify-center rounded bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-red-500 hover:text-white transition-all"
                                    title="Delete Article">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State (Data Not Found) -->
                <div class="col-span-full py-20 text-center">
                    <div class="relative w-24 h-24 mx-auto mb-6">
                        <div class="absolute inset-0 bg-blue-500/20 rounded-full animate-ping"></div>
                        <div
                            class="relative w-full h-full bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center border border-gray-200 dark:border-gray-700 z-10">
                            <i class="fas fa-search text-3xl text-gray-400"></i>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white font-mono">NO_DATA_FOUND</h3>
                    <p class="text-gray-500 dark:text-gray-400 mt-2 max-w-sm mx-auto">
                        Repository is currently empty. Initialize your first article sequence now.
                    </p>
                </div>
            @endforelse
        </div>


        <!-- ========================================== -->
        <!-- FUTURE TECH DELETE MODAL (Alpine Controlled) -->
        <!-- ========================================== -->
        <div x-show="showDeleteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Backdrop -->
            <div class="absolute inset-0 glass-modal" @click="showDeleteModal = false"></div>

            <!-- Modal Box -->
            <div class="relative w-full max-w-lg bg-white dark:bg-gray-900 rounded-2xl shadow-[0_0_50px_rgba(239,68,68,0.15)] border border-red-500/30 overflow-hidden transform transition-all"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-90 translate-y-4">

                <!-- Header Warning -->
                <div
                    class="bg-red-50 dark:bg-red-900/10 px-6 py-4 border-b border-red-100 dark:border-red-500/20 flex items-center gap-3">
                    <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                    <h3 class="font-mono text-sm font-bold text-red-600 dark:text-red-400 uppercase tracking-widest">System
                        Warning // Deletion</h3>
                </div>

                <div class="p-8">
                    <!-- Icon Animation -->
                    <div class="flex justify-center mb-6">
                        <div
                            class="w-20 h-20 rounded-full bg-red-50 dark:bg-red-900/20 flex items-center justify-center border-4 border-red-100 dark:border-red-900/40 relative">
                            <i class="fas fa-trash-alt text-3xl text-red-500 relative z-10"></i>
                            <div
                                class="absolute inset-0 rounded-full border border-dashed border-red-400 animate-[spin_10s_linear_infinite] opacity-50">
                            </div>
                        </div>
                    </div>

                    <div class="text-center space-y-2 mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Delete Article?</h2>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">
                            You are about to permanently remove <br>
                            "<span class="font-bold text-gray-800 dark:text-gray-200" x-text="articleTitle"></span>"
                        </p>
                        <p
                            class="text-xs font-mono text-red-500 bg-red-50 dark:bg-red-900/20 py-1 px-2 rounded inline-block mt-2">
                            ACTION_CANNOT_BE_UNDONE
                        </p>
                    </div>

                    <!-- Buttons -->
                    <div class="grid grid-cols-2 gap-4">
                        <button @click="showDeleteModal = false"
                            class="px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 font-bold hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                            Cancel
                        </button>

                        <form :action="deleteAction" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full px-4 py-3 rounded-xl bg-gradient-to-r from-red-600 to-rose-600 text-white font-bold shadow-lg shadow-red-500/30 hover:shadow-red-500/50 hover:-translate-y-1 transition-all flex justify-center items-center gap-2 group">
                                <span>Confirm</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
