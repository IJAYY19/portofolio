<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- SEO META TAGS -->
    <title>{{ $blog->meta_title ? $blog->meta_title : $blog->title . ' - Blog Reader' }}</title>
    <meta name="description"
        content="{{ $blog->meta_description ? $blog->meta_description : Str::limit(strip_tags($blog->content), 160) }}">

    <!-- OPEN GRAPH (WA/FB Preview) -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $blog->meta_title ? $blog->meta_title : $blog->title }}">
    <meta property="og:description"
        content="{{ $blog->meta_description ? $blog->meta_description : Str::limit(strip_tags($blog->content), 160) }}">
    <meta property="og:image" content="{{ asset('storage/' . $blog->thumbnail) }}">

    @vite('resources/css/app.css')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="{{ asset('logojay.png') }}" type="image/x-icon">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Script Dark Mode (Mencegah Flash Putih) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <style>
        /* Font khusus artikel agar enak dibaca */
        .article-body {
            font-family: 'Merriweather', serif;
        }

        .font-sans {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-gray-800 font-sans dark:bg-[#0b1120] dark:text-gray-100 transition-colors duration-500">

    <!-- Navbar Simple (Progress Bar included) -->
    <nav
        class="fixed w-full z-50 top-0 transition-all duration-300 bg-white/90 dark:bg-[#0b1120]/90 backdrop-blur-md border-b border-gray-100 dark:border-gray-800">
        <!-- Progress Bar Reading Indicator -->
        <div id="progressBar"
            class="absolute top-0 left-0 h-1 bg-gradient-to-r from-blue-500 to-purple-500 w-0 transition-all duration-100 z-50">
        </div>

        <div class="max-w-4xl mx-auto px-6 h-16 flex justify-between items-center">
            <a href="{{ route('home') }}#blog"
                class="group flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white transition-colors">
                <div
                    class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center group-hover:bg-gray-200 dark:group-hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left text-xs group-hover:-translate-x-0.5 transition-transform"></i>
                </div>
                <span>Kembali</span>
            </a>

            <div class="flex items-center gap-3">
                <button onclick="toggleDarkMode()"
                    class="w-9 h-9 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700 transition flex items-center justify-center">
                    <i class="fas fa-adjust"></i>
                </button>
                <a href="#comments"
                    class="w-9 h-9 rounded-full bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/40 transition flex items-center justify-center relative">
                    <i class="far fa-comment-alt"></i>
                    @if ($blog->approvedComments->count() > 0)
                        <span
                            class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full text-[10px] text-white flex items-center justify-center border-2 border-white dark:border-[#0b1120]">{{ $blog->approvedComments->count() }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <main class="pt-32 pb-20 px-6">
        <article class="max-w-3xl mx-auto animate-fade-in-up">

            <!-- Header Artikel -->
            <header class="text-center mb-12">
                <div class="flex items-center justify-center gap-2 mb-6">
                    <span
                        class="px-4 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-full font-bold uppercase tracking-wider text-xs border border-blue-100 dark:border-blue-800">
                        {{ $blog->category->name }}
                    </span>
                    <span class="text-gray-300 dark:text-gray-700">•</span>
                    <span class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        {{ ceil(str_word_count(strip_tags($blog->content)) / 200) }} Min Read
                    </span>
                </div>

                <h1
                    class="text-4xl md:text-6xl font-black text-gray-900 dark:text-white mb-8 leading-tight tracking-tight">
                    {{ $blog->title }}
                </h1>

                <!-- Author Info -->
                <div class="flex items-center justify-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 p-[2px]">
                        <div
                            class="w-full h-full rounded-full bg-white dark:bg-gray-800 flex items-center justify-center overflow-hidden">
                            <!-- Placeholder Avatar -->
                            <img src="https://ui-avatars.com/api/?name={{ $blog->user->name ?? 'Admin' }}&background=random"
                                class="w-full h-full">
                        </div>
                    </div>
                    <div class="text-left">
                        <p class="font-bold text-gray-900 dark:text-white text-sm">
                            {{ $blog->user->name ?? 'Administrator' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 font-medium">
                            Published on {{ $blog->created_at->translatedFormat('d F Y') }}
                        </p>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <div
                class="rounded-3xl overflow-hidden shadow-2xl mb-12 border border-gray-100 dark:border-gray-800 relative group">
                <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                    class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-105">
            </div>

            <!-- Isi Artikel (Typography Optimized) -->
            <div
                class="article-body prose prose-lg prose-slate dark:prose-invert max-w-none 
                prose-headings:font-sans prose-headings:font-bold prose-headings:tracking-tight 
                prose-p:leading-loose prose-p:text-gray-700 dark:prose-p:text-gray-300
                prose-a:text-blue-600 dark:prose-a:text-blue-400 prose-a:no-underline hover:prose-a:underline
                prose-img:rounded-2xl prose-img:shadow-lg
                prose-blockquote:border-l-4 prose-blockquote:border-blue-500 prose-blockquote:bg-blue-50 dark:prose-blockquote:bg-blue-900/20 prose-blockquote:py-2 prose-blockquote:px-6 prose-blockquote:rounded-r-lg prose-blockquote:not-italic">

                {!! $blog->content !!}
            </div>

            <!-- Tags / Footer Artikel -->
            <div class="mt-16 pt-8 border-t border-gray-100 dark:border-gray-800 flex justify-between items-center">
                <div class="text-sm font-bold text-gray-500">
                    Share article:
                </div>
                <div class="flex gap-3">
                    <button onclick="shareSocial('facebook')"
                        class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all">
                        <i class="fab fa-facebook-f"></i>
                    </button>
                    <button onclick="shareSocial('twitter')"
                        class="w-10 h-10 rounded-full bg-sky-100 dark:bg-sky-900/30 text-sky-600 dark:text-sky-400 flex items-center justify-center hover:bg-sky-500 hover:text-white transition-all">
                        <i class="fab fa-twitter"></i>
                    </button>
                    <button onclick="shareSocial('whatsapp')"
                        class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all">
                        <i class="fab fa-whatsapp"></i>
                    </button>
                </div>
            </div>

        </article>
    </main>

    <!-- BAGIAN KOMENTAR -->
    <section id="comments"
        class="bg-gray-50 dark:bg-[#0f172a] border-t border-gray-200 dark:border-gray-800 py-20 transition-colors duration-500">
        <div class="max-w-3xl mx-auto px-6">

            <div class="flex items-center gap-4 mb-10">
                <h3 class="text-2xl font-black text-gray-900 dark:text-white">Diskusi</h3>
                <span
                    class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded-full text-sm font-bold text-gray-600 dark:text-gray-300">
                    {{ $blog->approvedComments->count() }}
                </span>
            </div>

            <!-- Form Tambah Komentar -->
            <div
                class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-lg border border-gray-100 dark:border-gray-700 mb-12">
                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Tulis Pendapatmu</h4>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Komentar akan dimoderasi admin sebelum tampil.
                </p>

                @if (session('success'))
                    <div
                        class="bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 p-4 rounded-xl text-sm mb-6 flex items-center gap-3 border border-green-100 dark:border-green-800">
                        <i class="fas fa-check-circle text-lg"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('blog.comment.store', $blog->id) }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama
                            Kamu</label>
                        <input type="text" name="name"
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-transparent focus:bg-white dark:focus:bg-gray-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl outline-none transition-all dark:text-white placeholder-gray-400"
                            placeholder="John Doe" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Isi
                            Komentar</label>
                        <textarea name="content" rows="3"
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-transparent focus:bg-white dark:focus:bg-gray-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl outline-none transition-all dark:text-white placeholder-gray-400 resize-none"
                            placeholder="Tulis sesuatu yang menarik..." required></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-1">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            </div>

            <!-- List Komentar -->
            <div class="space-y-8">
                @forelse($blog->approvedComments as $comment)
                    <div class="flex gap-5 group">
                        <div class="flex-shrink-0">
                            <div
                                class="w-12 h-12 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center text-lg font-bold text-gray-600 dark:text-gray-300 shadow-sm border border-gray-200 dark:border-gray-700 uppercase">
                                {{ substr($comment->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="flex-1">
                            <div
                                class="bg-white dark:bg-gray-800 p-6 rounded-2xl rounded-tl-none shadow-sm border border-gray-100 dark:border-gray-700">
                                <div class="flex items-center justify-between mb-2">
                                    <h5 class="font-bold text-gray-900 dark:text-white">{{ $comment->name }}</h5>
                                    <span
                                        class="text-xs font-medium text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                                    {{ $comment->content }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="inline-flex p-4 rounded-full bg-gray-100 dark:bg-gray-800 mb-4 text-gray-400">
                            <i class="far fa-comments text-2xl"></i>
                        </div>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">Belum ada diskusi.</p>
                        <p class="text-sm text-gray-400">Jadilah yang pertama berkomentar!</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- SCRIPTS -->
    <script>
        // 1. Reading Progress Bar
        window.onscroll = function() {
            let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            let scrolled = (winScroll / height) * 100;
            document.getElementById("progressBar").style.width = scrolled + "%";
        };

        // 2. Toggle Dark Mode (Manual Button)
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.theme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        }

        // 3. Social Share
        function shareSocial(platform) {
            const url = encodeURIComponent(window.location.href);
            const text = encodeURIComponent("Baca artikel menarik ini: {{ $blog->title }}");
            let link = '';

            if (platform === 'facebook') link = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            if (platform === 'twitter') link = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
            if (platform === 'whatsapp') link = `https://api.whatsapp.com/send?text=${text}%20${url}`;

            window.open(link, '_blank');
        }
    </script>

    <style>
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
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }
    </style>

</body>

</html>
