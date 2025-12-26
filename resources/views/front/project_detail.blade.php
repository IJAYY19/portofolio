<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO Meta Tags -->
    <title>{{ $portfolio->title }} - Project Detail</title>
    <meta name="description" content="{{ Str::limit(strip_tags($portfolio->description), 150) }}">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" href="{{ asset('logojay.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite('resources/css/app.css')

    <!-- Dark Mode Script -->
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

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .dark .glass-panel {
            background: rgba(15, 23, 42, 0.6);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased dark:bg-[#0b1120] dark:text-gray-200 transition-colors duration-500">

    <!-- 1. NAVBAR (Sticky & Minimalist) -->
    <nav class="fixed w-full z-50 top-0 transition-all duration-300">
        <div
            class="absolute inset-0 bg-white/80 dark:bg-[#0b1120]/80 backdrop-blur-md border-b border-gray-200/50 dark:border-gray-800/50">
        </div>
        <div class="max-w-7xl mx-auto px-6 relative h-20 flex items-center justify-between">

            <!-- Tombol Kembali -->
            <a href="{{ route('home') }}#projects"
                class="group flex items-center gap-2 text-sm font-bold text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <div
                    class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center group-hover:bg-gray-200 dark:group-hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left text-xs group-hover:-translate-x-0.5 transition-transform"></i>
                </div>
                <span>Kembali</span>
            </a>

            <!-- Judul Tengah (Optional, muncul saat scroll) -->
            <span
                class="hidden md:block font-bold text-gray-900 dark:text-white opacity-0 transition-opacity duration-300"
                id="navTitle">
                {{ $portfolio->title }}
            </span>

            <!-- Tombol Share -->
            <button onclick="copyLink()" class="p-2 text-gray-400 hover:text-blue-500 transition-colors relative group">
                <i class="fas fa-share-alt text-lg"></i>
                <span id="shareTooltip"
                    class="absolute top-10 right-0 bg-black text-white text-xs px-2 py-1 rounded opacity-0 transition-opacity">Link
                    Copied!</span>
            </button>
        </div>
    </nav>

    <!-- 2. MAIN CONTENT -->
    <main class="relative pt-32 pb-20 px-6">
        <div class="max-w-6xl mx-auto">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

                <!-- KOLOM KIRI: GAMBAR UTAMA (Lebar 7/12) -->
                <div class="lg:col-span-7">
                    <div class="sticky top-32">
                        <!-- Image Wrapper dengan Border Halus -->
                        <div
                            class="relative rounded-[2.5rem] overflow-hidden bg-gray-100 dark:bg-gray-800 shadow-2xl border border-gray-200 dark:border-gray-700 group">
                            <!-- Image -->
                            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}"
                                class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-105">

                            <!-- Overlay Gradient Halus (Bawah) -->
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                            </div>
                        </div>

                        <!-- Gallery Thumbnails (Jika nanti mau nambah fitur multiple image, taruh sini) -->
                    </div>
                </div>

                <!-- KOLOM KANAN: INFORMASI PROJECT (Lebar 5/12) -->
                <div class="lg:col-span-5 flex flex-col justify-center">

                    <!-- Meta Data (Kategori & Tanggal) -->
                    <div class="flex items-center gap-4 mb-6 animate-fade-in-up">
                        <span
                            class="px-4 py-1.5 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-bold uppercase tracking-wider">
                            {{ $portfolio->category->name }}
                        </span>
                        <span
                            class="flex items-center gap-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                            <i class="far fa-calendar"></i> {{ $portfolio->created_at->translatedFormat('d F Y') }}
                        </span>
                    </div>

                    <!-- Judul Besar -->
                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-6 leading-tight animate-fade-in-up"
                        style="animation-delay: 0.1s;">
                        {{ $portfolio->title }}
                    </h1>

                    <!-- Tombol Like Interaktif -->
                    <div class="mb-10 animate-fade-in-up" style="animation-delay: 0.2s;">
                        <button id="likeBtn" onclick="toggleLike({{ $portfolio->id }})"
                            class="group flex items-center gap-3 px-6 py-3 rounded-2xl border-2 transition-all duration-300 {{ $portfolio->isLikedBy(request()->ip()) ? 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-600 dark:text-red-400' : 'bg-transparent border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-red-300' }}">

                            <div
                                class="w-8 h-8 rounded-full bg-white dark:bg-gray-800 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                                <i id="heartIcon"
                                    class="{{ $portfolio->isLikedBy(request()->ip()) ? 'fas' : 'far' }} fa-heart text-lg {{ $portfolio->isLikedBy(request()->ip()) ? 'text-red-500' : '' }}"></i>
                            </div>

                            <div class="flex flex-col items-start leading-none">
                                <span class="text-xs font-bold uppercase opacity-70">Appreciate</span>
                                <span class="text-sm font-bold"><span
                                        id="likeCount">{{ $portfolio->likes_count }}</span> Likes</span>
                            </div>
                        </button>
                    </div>

                    <!-- Deskripsi Project -->
                    <div class="prose prose-lg dark:prose-invert text-gray-600 dark:text-gray-300 mb-10 animate-fade-in-up"
                        style="animation-delay: 0.3s;">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fas fa-align-left text-blue-500"></i> Tentang Project
                        </h3>
                        <p class="leading-relaxed whitespace-pre-line">
                            {!! nl2br(e($portfolio->description)) !!}
                        </p>
                    </div>

                    <!-- Tombol Visit Link -->
                    @if ($portfolio->link)
                        <div class="animate-fade-in-up" style="animation-delay: 0.4s;">
                            <a href="{{ $portfolio->link }}" target="_blank"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-gray-900 dark:bg-white text-white dark:text-gray-900 rounded-2xl font-bold text-lg shadow-xl shadow-gray-900/20 hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 w-full sm:w-auto justify-center">
                                <span>Lihat Website</span>
                                <i class="fas fa-external-link-alt text-sm"></i>
                            </a>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </main>

    <!-- 3. FOOTER SIMPLE -->
    <footer class="border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-[#0b1120] py-10 mt-20">
        <div class="text-center">
            <p class="text-gray-500 dark:text-gray-400 text-sm font-medium">&copy; {{ date('Y') }} MyPortfolio. All
                rights reserved.</p>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script>
        // 1. AJAX LIKE FUNCTION
        async function toggleLike(projectId) {
            const btn = document.getElementById('likeBtn');
            const icon = document.getElementById('heartIcon');
            const countSpan = document.getElementById('likeCount');

            // Efek Tekan
            btn.classList.add('scale-95');
            setTimeout(() => btn.classList.remove('scale-95'), 150);

            try {
                const response = await fetch(`/project/${projectId}/like`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                });
                const data = await response.json();

                // Update Angka
                countSpan.innerText = data.total_likes;

                // Update Style
                if (data.status === 'liked') {
                    btn.className =
                        "group flex items-center gap-3 px-6 py-3 rounded-2xl border-2 transition-all duration-300 bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-600 dark:text-red-400";
                    icon.className = "fas fa-heart text-lg text-red-500 animate-bounce";
                } else {
                    btn.className =
                        "group flex items-center gap-3 px-6 py-3 rounded-2xl border-2 transition-all duration-300 bg-transparent border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 hover:border-red-300";
                    icon.className = "far fa-heart text-lg";
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // 2. COPY LINK FUNCTION
        function copyLink() {
            navigator.clipboard.writeText(window.location.href);
            const tooltip = document.getElementById('shareTooltip');
            tooltip.classList.remove('opacity-0');
            setTimeout(() => tooltip.classList.add('opacity-0'), 2000);
        }

        // 3. SHOW NAV TITLE ON SCROLL
        window.addEventListener('scroll', () => {
            const navTitle = document.getElementById('navTitle');
            if (window.scrollY > 200) {
                navTitle.classList.remove('opacity-0');
            } else {
                navTitle.classList.add('opacity-0');
            }
        });
    </script>

    <style>
        /* Animasi Muncul Pelan */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
    </style>
</body>

</html>
