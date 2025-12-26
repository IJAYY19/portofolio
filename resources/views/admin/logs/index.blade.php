@extends('layouts.admin')

@section('title', 'Security Audit')
@section('header', 'System Logs')

@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Inter:wght@400;600&display=swap');

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .font-sans {
            font-family: 'Inter', sans-serif;
        }

        /* Console Screen Effect */
        .console-screen {
            background: rgba(10, 10, 15, 0.95);
            border: 1px solid rgba(59, 130, 246, 0.2);
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.5);
            position: relative;
            overflow: hidden;
        }

        /* Scanline Animation */
        .scanline {
            width: 100%;
            height: 2px;
            background: rgba(59, 130, 246, 0.3);
            position: absolute;
            z-index: 10;
            left: 0;
            top: 0;
            animation: scan 3s linear infinite;
            box-shadow: 0 0 4px rgba(59, 130, 246, 0.5);
            opacity: 0.5;
            pointer-events: none;
        }

        @keyframes scan {
            0% {
                top: 0%;
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                top: 100%;
                opacity: 0;
            }
        }

        /* Row Hover Glitch Effect */
        .log-row:hover {
            background: rgba(255, 255, 255, 0.03);
            border-left-width: 4px;
        }

        /* Custom Scrollbar */
        .console-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .console-scroll::-webkit-scrollbar-track {
            background: #0f172a;
        }

        .console-scroll::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
            border: 1px solid #334155;
        }
    </style>

    <div class="animate-fade-in-up min-h-screen font-sans pb-20">

        <!-- 1. DASHBOARD HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-6 gap-4">
            <div class="flex items-center gap-4">
                <div
                    class="w-14 h-14 bg-gray-900 rounded-xl border border-gray-700 flex items-center justify-center relative overflow-hidden group">
                    <div class="absolute inset-0 bg-blue-500/10 group-hover:bg-blue-500/20 transition-colors"></div>
                    <i class="fas fa-shield-virus text-2xl text-blue-500 relative z-10"></i>

                    <!-- Corner Accents -->
                    <div class="absolute top-0 left-0 w-2 h-2 border-t border-l border-blue-500"></div>
                    <div class="absolute bottom-0 right-0 w-2 h-2 border-b border-r border-blue-500"></div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white tracking-tight">SECURITY_AUDIT_LOG</h3>
                    <div class="flex items-center gap-2 text-xs font-mono text-gray-500">
                        <span class="text-green-500">●</span> SYSTEM_INTEGRITY: 100%
                    </div>
                </div>
            </div>

            <!-- Live Monitor Widget -->
            <div
                class="bg-black/80 text-green-400 border border-green-900/50 px-4 py-2 rounded-lg font-mono text-xs flex items-center gap-3 shadow-[0_0_15px_rgba(34,197,94,0.1)]">
                <div class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </div>
                <span>REC: MONITORING_ACTIVE</span>
            </div>
        </div>

        <!-- 2. CONSOLE TABLE -->
        <div class="console-screen rounded-xl">
            <!-- Scanline Element -->
            <div class="scanline"></div>

            <!-- Toolbar/Filter simulation -->
            <div
                class="bg-gray-900/90 border-b border-gray-800 p-3 flex items-center gap-4 text-[10px] font-mono text-gray-500 uppercase tracking-widest select-none">
                <span class="text-gray-300">root@server:~/logs# tail -f activity.log</span>
            </div>

            <div class="overflow-x-auto console-scroll">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-800/50 text-[10px] font-mono text-gray-400 uppercase border-b border-gray-700/50">
                            <th class="px-6 py-3 w-48">TIMESTAMP_ID</th>
                            <th class="px-6 py-3 w-32">ACTION_TYPE</th>
                            <th class="px-6 py-3">EVENT_PAYLOAD</th>
                            <th class="px-6 py-3 text-right">ORIGIN_IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800/50">
                        @forelse ($logs as $log)
                            <!-- Logic Penentuan Warna (Cyberpunk Palette) -->
                            @php
                                $color = 'blue'; // Default
                                $icon = 'fa-info';

                                if (Str::contains($log->action, ['Login', 'Success', 'Enable'])) {
                                    $color = 'green';
                                    $icon = 'fa-unlock-alt';
                                } elseif (Str::contains($log->action, ['Logout', 'Disable'])) {
                                    $color = 'gray';
                                    $icon = 'fa-power-off';
                                } elseif (Str::contains($log->action, ['Delete', 'Destroy', 'Remove'])) {
                                    $color = 'red';
                                    $icon = 'fa-trash-alt';
                                } elseif (Str::contains($log->action, ['Update', 'Edit', 'Change'])) {
                                    $color = 'yellow';
                                    $icon = 'fa-pencil-alt';
                                } elseif (Str::contains($log->action, ['Create', 'Add', 'New'])) {
                                    $color = 'cyan';
                                    $icon = 'fa-plus';
                                }

                                // Map Tailwind Colors dynamically
                                $badgeClass = match ($color) {
                                    'green' => 'bg-green-500/10 text-green-400 border-green-500/30',
                                    'red' => 'bg-red-500/10 text-red-400 border-red-500/30',
                                    'yellow' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/30',
                                    'cyan' => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/30',
                                    'gray' => 'bg-gray-700/30 text-gray-400 border-gray-600/30',
                                    default => 'bg-blue-500/10 text-blue-400 border-blue-500/30',
                                };

                                $borderClass = match ($color) {
                                    'green' => 'border-l-green-500',
                                    'red' => 'border-l-red-500',
                                    'yellow' => 'border-l-yellow-500',
                                    'cyan' => 'border-l-cyan-500',
                                    default => 'border-l-blue-500',
                                };
                            @endphp

                            <tr
                                class="log-row group bg-gray-900/40 hover:bg-gray-800/60 transition-all duration-200 border-l-2 border-transparent hover:{{ $borderClass }}">

                                <!-- 1. Timestamp & User -->
                                <td class="px-6 py-4">
                                    <div class="font-mono text-xs">
                                        <span class="text-gray-500">[</span><span
                                            class="text-blue-400">{{ $log->created_at->format('H:i:s') }}</span><span
                                            class="text-gray-500">]</span>
                                    </div>
                                    <div class="flex items-center gap-2 mt-1">
                                        <i class="fas fa-user text-[10px] text-gray-600"></i>
                                        <span
                                            class="text-xs font-bold text-gray-300 group-hover:text-white transition-colors">
                                            {{ $log->user->name ?? 'GUEST_USER' }}
                                        </span>
                                    </div>
                                </td>

                                <!-- 2. Action Badge -->
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded border {{ $badgeClass }} text-[10px] font-mono font-bold uppercase tracking-wide">
                                        <i class="fas {{ $icon }} text-[9px]"></i> {{ $log->action }}
                                    </span>
                                </td>

                                <!-- 3. Message -->
                                <td class="px-6 py-4">
                                    <p class="text-xs text-gray-400 font-mono leading-relaxed">
                                        <span class="text-gray-600 select-none">> </span>{{ $log->description }}
                                    </p>
                                </td>

                                <!-- 4. IP -->
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-block bg-black/40 px-2 py-1 rounded border border-gray-700/50">
                                        <p
                                            class="text-[10px] font-mono text-gray-500 group-hover:text-blue-400 transition-colors">
                                            IP: {{ $log->ip_address }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-24 text-center">
                                    <div class="flex flex-col items-center opacity-40">
                                        <div
                                            class="w-16 h-16 border border-gray-600 rounded-full flex items-center justify-center mb-4 relative">
                                            <div class="absolute inset-0 bg-gray-500/10 rounded-full animate-ping"></div>
                                            <i class="fas fa-terminal text-2xl text-gray-500"></i>
                                        </div>
                                        <p class="font-mono text-sm text-gray-500">NO_LOGS_FOUND_IN_BUFFER</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Status -->
            <div
                class="bg-gray-900 border-t border-gray-800 p-2 flex justify-between items-center text-[10px] font-mono text-gray-600 select-none">
                <div class="flex items-center gap-2">
                    <span class="text-green-500">●</span>
                    <span>BUFFER_SIZE: {{ $logs->total() }} ROWS</span>
                </div>

                <!-- Custom Pagination -->
                <div class="flex items-center gap-4">
                    {{-- Tombol Previous --}}
                    @if ($logs->onFirstPage())
                        <span class="opacity-30 cursor-not-allowed text-gray-700">
                            [<] PREV </span>
                            @else
                                <a href="{{ $logs->previousPageUrl() }}"
                                    class="text-gray-400 hover:text-blue-400 transition-colors duration-200">
                                    [<] PREV </a>
                    @endif

                    {{-- Indikator Halaman --}}
                    <span class="text-blue-500/80">
                        PAGE: {{ $logs->currentPage() }}<span class="text-gray-600">/</span>{{ $logs->lastPage() }}
                    </span>

                    {{-- Tombol Next --}}
                    @if ($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}"
                            class="text-gray-400 hover:text-blue-400 transition-colors duration-200">
                            NEXT [>]
                        </a>
                    @else
                        <span class="opacity-30 cursor-not-allowed text-gray-700">
                            NEXT [>]
                        </span>
                    @endif
                </div>
            </div>

        </div>
    @endsection
