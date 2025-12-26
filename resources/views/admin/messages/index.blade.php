@extends('layouts.admin')

@section('title', 'Transmission Log')
@section('header', 'Inbox Decryption')

@section('content')
    <!-- Pastikan Alpine.js dimuat -->
    <!-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script> -->

    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;700&family=Inter:wght@400;600&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        /* Card Tech Style */
        .msg-card {
            background: rgba(17, 24, 39, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .msg-card:hover {
            transform: translateY(-4px);
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }

        .msg-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #3b82f6;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .msg-card:hover::before {
            opacity: 1;
        }

        /* Scifi Text Selection */
        ::selection {
            background: #3b82f6;
            color: #fff;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- MAIN WRAPPER with Alpine Data -->
    <div x-data="{
        deleteModalOpen: false,
        deleteUrl: '',
        senderName: ''
    }" class="animate-fade-in-up font-sans min-h-screen pb-20">

        <!-- 1. HEADER CONTROL BAR -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-8 gap-4 border-b border-gray-800 pb-4">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <div class="absolute inset-0 bg-blue-500 blur-lg opacity-20 animate-pulse"></div>
                    <div
                        class="relative w-12 h-12 bg-gray-900 border border-gray-700 rounded-lg flex items-center justify-center text-blue-500">
                        <i class="fas fa-satellite-dish text-xl"></i>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white tracking-tight">INCOMING SIGNALS</h3>
                    <div class="flex items-center gap-2 text-xs font-mono text-gray-500">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <span>ONLINE // {{ $messages->count() }} PACKETS RECEIVED</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stat -->
            <div class="hidden md:block text-right">
                <p class="text-[10px] font-mono text-gray-500 uppercase">System Time</p>
                <!-- Tambahkan ID 'live-clock' disini -->
                <p id="live-clock" class="text-sm font-mono text-blue-400 w-24">Loading...</p>
            </div>
        </div>

        <!-- 2. MESSAGE GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @forelse($messages as $msg)
                <div class="msg-card group relative rounded-r-xl overflow-hidden p-6 flex flex-col justify-between">

                    <!-- Tech Header -->
                    <div class="flex justify-between items-start mb-4 border-b border-gray-700/50 pb-3">
                        <div class="flex items-center gap-3">
                            <!-- Avatar Identifier -->
                            <div
                                class="w-10 h-10 rounded bg-gradient-to-br from-gray-800 to-gray-900 border border-gray-600 flex items-center justify-center font-mono font-bold text-blue-400 shadow-inner">
                                {{ substr($msg->sender_name, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-200 text-sm flex items-center gap-2">
                                    {{ $msg->sender_name }}
                                    <i class="fas fa-check-circle text-[10px] text-green-500" title="Verified Sender"></i>
                                </h4>
                                <a href="mailto:{{ $msg->sender_email }}"
                                    class="text-xs text-blue-500 hover:text-blue-400 font-mono transition-colors">
                                    &lt;{{ $msg->sender_email }}&gt;
                                </a>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-[10px] font-mono text-gray-500">TIMESTAMP</div>
                            <div class="text-xs text-gray-300 font-mono">{{ $msg->created_at->format('d/m/y H:i') }}</div>
                        </div>
                    </div>

                    <!-- Message Body (Decrypted Look) -->
                    <div
                        class="relative bg-black/20 rounded-lg p-4 mb-4 border border-white/5 font-mono text-sm text-gray-300 leading-relaxed group-hover:bg-black/40 transition-colors">
                        <i class="fas fa-quote-left absolute -top-2 -left-1 text-gray-700 text-xl"></i>
                        <p class="relative z-10 opacity-90">
                            {{ $msg->message_body }}
                        </p>
                    </div>

                    <!-- Footer Actions -->
                    <div class="flex items-center justify-between pt-2">
                        <span class="text-[10px] font-mono text-gray-600 group-hover:text-gray-400 transition-colors">
                            ID: #MSG_{{ str_pad($msg->id, 4, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="flex gap-2">

                            <!-- Delete Trigger -->
                            <button
                                @click="
                                    deleteModalOpen = true;
                                    deleteUrl = '{{ route('admin.messages.destroy', $msg->id) }}';
                                    senderName = '{{ addslashes($msg->sender_name) }}';
                                "
                                class="flex items-center gap-2 px-3 py-1.5 rounded bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500 hover:text-white transition-all text-xs font-mono uppercase font-bold">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <!-- Empty State -->
                <div class="col-span-full py-24 flex flex-col items-center justify-center text-center opacity-50">
                    <div
                        class="w-24 h-24 rounded-full border-2 border-dashed border-gray-600 flex items-center justify-center mb-4 animate-[spin_10s_linear_infinite]">
                        <i class="fas fa-satellite text-4xl text-gray-500"></i>
                    </div>
                    <h3 class="text-xl font-mono font-bold text-gray-400">NO_TRANSMISSIONS</h3>
                    <p class="text-sm text-gray-600 font-mono">Waiting for incoming data packets...</p>
                </div>
            @endforelse
        </div>

        <!-- ========================================== -->
        <!-- DELETE PROTOCOL MODAL (Alpine.js) -->
        <!-- ========================================== -->
        <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center px-4"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

            <!-- Backdrop with noise -->
            <div class="absolute inset-0 bg-gray-900/90 backdrop-blur-md" @click="deleteModalOpen = false"></div>

            <!-- Modal Panel -->
            <div class="relative w-full max-w-sm bg-black border border-red-500/50 rounded-lg shadow-[0_0_50px_rgba(239,68,68,0.3)] p-1 transform transition-all"
                x-transition:enter="transition cubic-bezier(0.34, 1.56, 0.64, 1) duration-300"
                x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-90">

                <!-- Inner Content -->
                <div class="bg-gray-900 rounded border border-gray-800 p-6 relative overflow-hidden">

                    <!-- Animated Background Strip -->
                    <div
                        class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-red-500 to-transparent animate-[scan_2s_linear_infinite]">
                    </div>

                    <div class="text-center">
                        <div
                            class="w-14 h-14 mx-auto mb-4 bg-red-900/20 rounded-full flex items-center justify-center border border-red-500/30">
                            <i class="fas fa-trash-restore text-2xl text-red-500 animate-pulse"></i>
                        </div>

                        <h3 class="text-lg font-mono font-bold text-red-500 mb-1">DELETE PROTOCOL</h3>
                        <p class="text-gray-400 text-xs font-mono mb-6">
                            Permanently erase transmission from <br>
                            <span class="text-white font-bold" x-text="senderName"></span>?
                        </p>

                        <div class="grid grid-cols-2 gap-3">
                            <button @click="deleteModalOpen = false"
                                class="py-2.5 rounded border border-gray-700 text-gray-400 font-mono text-xs hover:bg-gray-800 transition-colors">
                                [CANCEL]
                            </button>

                            <form :action="deleteUrl" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full py-2.5 rounded bg-red-600 text-white font-mono text-xs font-bold hover:bg-red-700 shadow-lg shadow-red-600/20 transition-all flex items-center justify-center gap-2 group">
                                    <span>CONFIRM</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

<!-- Script buat bikin jam jalan -->
<script>
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-GB', {
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        const ms = String(now.getMilliseconds()).padStart(3, '0');

        document.getElementById('live-clock').innerText = `${timeString} . ${ms}`;
    }

    // Update setiap 50 milidetik biar angka belakangnya ngebut
    setInterval(updateClock, 50);
    updateClock();
</script>
