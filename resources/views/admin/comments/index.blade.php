@extends('layouts.admin')

@section('title', 'Moderation Console')
@section('header', 'Discussion Logs')

@section('content')
    <!-- Alpine.js Required -->
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Inter:wght@400;600&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        /* Tech Card Style */
        .comment-card {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        /* Status Borders */
        .status-pending {
            border-left: 4px solid #f59e0b;
        }

        .status-approved {
            border-left: 4px solid #10b981;
        }

        .comment-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            background: rgba(31, 41, 55, 0.8);
        }

        /* Glitch Text on Hover for IDs */
        .tech-id:hover {
            color: #3b82f6;
            text-shadow: 0 0 5px rgba(59, 130, 246, 0.5);
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- WRAPPER with Alpine Data -->
    <div x-data="{
        deleteModalOpen: false,
        deleteUrl: '',
        commenterName: ''
    }" class="animate-fade-in-up font-sans min-h-screen pb-20">

        <!-- 1. HEADS UP DISPLAY (HUD) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Stats: Total -->
            <div
                class="bg-gray-800/50 border border-gray-700 p-4 rounded-xl flex items-center justify-between relative overflow-hidden group">
                <div class="absolute inset-0 bg-blue-500/5 group-hover:bg-blue-500/10 transition-colors"></div>
                <div>
                    <p class="text-[10px] font-mono text-gray-400 uppercase tracking-widest">Total Logs</p>
                    <h3 class="text-2xl font-bold text-white">{{ $comments->count() }}</h3>
                </div>
                <i class="fas fa-database text-gray-600 group-hover:text-blue-500 transition-colors text-2xl"></i>
            </div>

            <!-- Stats: Pending -->
            <div
                class="bg-gray-800/50 border border-yellow-500/30 p-4 rounded-xl flex items-center justify-between relative overflow-hidden group">
                <div class="absolute inset-0 bg-yellow-500/5 group-hover:bg-yellow-500/10 transition-colors"></div>
                <div>
                    <p class="text-[10px] font-mono text-yellow-500 uppercase tracking-widest flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-yellow-500 animate-pulse"></span> Action Required
                    </p>
                    <h3 class="text-2xl font-bold text-white">{{ $comments->where('status', 'pending')->count() }}</h3>
                </div>
                <i class="fas fa-clock text-yellow-900 group-hover:text-yellow-500 transition-colors text-2xl"></i>
            </div>

            <!-- Stats: Approved -->
            <div
                class="bg-gray-800/50 border border-green-500/30 p-4 rounded-xl flex items-center justify-between relative overflow-hidden group">
                <div class="absolute inset-0 bg-green-500/5 group-hover:bg-green-500/10 transition-colors"></div>
                <div>
                    <p class="text-[10px] font-mono text-green-500 uppercase tracking-widest">Verified</p>
                    <h3 class="text-2xl font-bold text-white">{{ $comments->where('status', 'approved')->count() }}</h3>
                </div>
                <i class="fas fa-check-circle text-green-900 group-hover:text-green-500 transition-colors text-2xl"></i>
            </div>
        </div>

        <!-- 2. COMMENTS FEED -->
        <div class="space-y-4">
            @forelse($comments as $comment)
                <div
                    class="comment-card rounded-r-xl p-5 {{ $comment->status == 'pending' ? 'status-pending' : 'status-approved' }} group">
                    <div class="flex flex-col lg:flex-row gap-6">

                        <!-- USER IDENTITY -->
                        <div
                            class="flex-shrink-0 flex lg:flex-col items-center lg:items-start gap-3 w-full lg:w-48 border-b lg:border-b-0 lg:border-r border-gray-700/50 pb-4 lg:pb-0 pr-0 lg:pr-4">
                            <div class="relative">
                                <div
                                    class="w-12 h-12 rounded bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center text-white font-bold text-lg border border-gray-600 shadow-inner">
                                    {{ substr($comment->name, 0, 1) }}
                                </div>
                                @if ($comment->status == 'pending')
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-yellow-500 rounded-full border-2 border-gray-900 animate-bounce"
                                        title="Pending Review"></div>
                                @else
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-gray-900"
                                        title="Verified"></div>
                                @endif
                            </div>

                            <div class="text-center lg:text-left">
                                <h4 class="font-bold text-gray-200 text-sm truncate w-32">{{ $comment->name }}</h4>
                                <p class="text-[10px] font-mono text-gray-500">
                                    {{ $comment->created_at->format('M d, H:i') }}</p>
                                <div
                                    class="mt-2 text-[10px] font-mono text-gray-600 bg-gray-900 px-2 py-0.5 rounded inline-block">
                                    IP: 192.168.x.x
                                </div>
                            </div>
                        </div>

                        <!-- CONTENT DATA -->
                        <div class="flex-1">
                            <!-- Target Header -->
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-2 text-xs font-mono text-gray-400">
                                    <span>TARGET:</span>
                                    <a href="{{ route('blog.show', $comment->blog_id) }}" target="_blank"
                                        class="text-blue-400 hover:text-blue-300 hover:underline flex items-center gap-1">
                                        <i class="fas fa-link text-[10px]"></i> {{ Str::limit($comment->blog->title, 40) }}
                                    </a>
                                </div>
                                <span
                                    class="tech-id font-mono text-[10px] text-gray-600 cursor-default">#LOG_{{ $comment->id }}</span>
                            </div>

                            <!-- Comment Body -->
                            <div
                                class="relative bg-black/20 rounded p-4 text-sm text-gray-300 font-sans leading-relaxed border border-gray-700/30">
                                <i
                                    class="fas fa-quote-right absolute bottom-2 right-2 text-gray-700/50 text-2xl pointer-events-none"></i>
                                {{ $comment->content }}
                            </div>
                        </div>

                        <!-- CONTROL PANEL (Vertical on Desktop) -->
                        <div
                            class="flex lg:flex-col items-center justify-center gap-3 lg:w-24 lg:border-l border-gray-700/50 lg:pl-4">

                            <!-- Approve Action -->
                            @if ($comment->status == 'pending')
                                <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST"
                                    class="w-full">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="w-full h-10 rounded bg-green-500/10 border border-green-500/30 text-green-500 hover:bg-green-500 hover:text-white transition-all flex items-center justify-center gap-2 group/btn"
                                        title="Approve Packet">
                                        <i class="fas fa-check"></i>
                                        <span class="lg:hidden text-xs font-bold">APPROVE</span>
                                    </button>
                                </form>
                            @else
                                <div
                                    class="w-full h-10 rounded bg-gray-800 border border-gray-700 text-gray-500 flex items-center justify-center cursor-default opacity-50">
                                    <i class="fas fa-check-double"></i>
                                </div>
                            @endif

                            <!-- Delete Trigger -->
                            <button
                                @click="
                                    deleteModalOpen = true;
                                    deleteUrl = '{{ route('admin.comments.destroy', $comment->id) }}';
                                    commenterName = '{{ addslashes($comment->name) }}';
                                "
                                class="w-full h-10 rounded bg-red-500/10 border border-red-500/30 text-red-500 hover:bg-red-500 hover:text-white transition-all flex items-center justify-center gap-2 group/btn"
                                title="Purge Log">
                                <i class="fas fa-trash-alt group-hover/btn:rotate-12 transition-transform"></i>
                                <span class="lg:hidden text-xs font-bold">DELETE</span>
                            </button>
                        </div>

                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div
                    class="py-20 flex flex-col items-center justify-center border-2 border-dashed border-gray-700 rounded-xl opacity-50">
                    <div class="relative mb-4">
                        <div class="absolute inset-0 bg-blue-500/20 blur-xl rounded-full"></div>
                        <i class="fas fa-wind text-5xl text-gray-500 relative z-10"></i>
                    </div>
                    <h3 class="text-xl font-mono font-bold text-gray-400">SILENCE DETECTED</h3>
                    <p class="text-sm text-gray-600">No discussion logs found in the database.</p>
                </div>
            @endforelse
        </div>

        <!-- ========================================== -->
        <!-- PURGE PROTOCOL MODAL (Alpine.js) -->
        <!-- ========================================== -->
        <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Backdrop -->
            <div class="absolute inset-0 bg-gray-950/90 backdrop-blur-md" @click="deleteModalOpen = false"></div>

            <!-- Modal Panel -->
            <div class="relative w-full max-w-sm bg-gray-900 border border-red-600 rounded-xl overflow-hidden shadow-[0_0_60px_rgba(220,38,38,0.4)] transform transition-all"
                x-transition:enter="transition cubic-bezier(0.175, 0.885, 0.32, 1.275) duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90">

                <!-- Danger Header -->
                <div class="bg-red-600 p-4 flex items-center justify-between">
                    <span class="text-white font-mono font-black text-lg tracking-tighter">
                        <i class="fas fa-shield-alt mr-2"></i>PURGE PROTOCOL
                    </span>
                    <div class="flex gap-1">
                        <div class="w-3 h-3 bg-red-800 rounded-full"></div>
                        <div class="w-3 h-3 bg-red-400 rounded-full animate-pulse"></div>
                    </div>
                </div>

                <div class="p-6 text-center relative z-10">
                    <!-- Warning Animation -->
                    <div
                        class="w-20 h-20 mx-auto mb-4 bg-red-900/20 rounded-full flex items-center justify-center border-2 border-red-500/50 relative">
                        <div class="absolute inset-0 border-t-2 border-red-500 rounded-full animate-spin"></div>
                        <i class="fas fa-eraser text-3xl text-red-500"></i>
                    </div>

                    <p class="text-gray-300 text-sm mb-6 font-sans">
                        You are about to permanently remove a comment from user <br>
                        <span class="text-red-400 font-bold font-mono text-base" x-text="commenterName"></span>.
                        <br><span class="text-xs text-gray-500 mt-2 block">This action cannot be undone.</span>
                    </p>

                    <div class="flex gap-3">
                        <button @click="deleteModalOpen = false"
                            class="flex-1 py-3 rounded-lg bg-gray-800 text-gray-400 hover:bg-gray-700 font-mono text-xs font-bold transition-colors">
                            ABORT
                        </button>

                        <form :action="deleteUrl" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full py-3 rounded-lg bg-red-600 hover:bg-red-700 text-white font-mono text-xs font-bold shadow-lg shadow-red-900/50 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-trash"></i> EXECUTE
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Grid Background Texture -->
                <div
                    class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:20px_20px] pointer-events-none z-0">
                </div>
            </div>
        </div>

    </div>
@endsection
