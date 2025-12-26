@extends('layouts.admin')

@section('title', 'Tambah Project')
@section('header', 'Buat Project Baru')

@section('content')
    <div class="animate-fade-in-up">
        <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- KOLOM KIRI: Informasi Utama (Span 2) -->
                <div class="lg:col-span-2 space-y-6">
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h3
                            class="text-lg font-bold text-gray-800 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700 pb-2">
                            Informasi Utama</h3>

                        <div class="space-y-5">
                            <!-- Judul -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Judul
                                    Project</label>
                                <input type="text" name="title"
                                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all placeholder-gray-400"
                                    placeholder="Contoh: E-Commerce App" required>
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Deskripsi
                                    Detail</label>
                                <textarea name="description" rows="6"
                                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all placeholder-gray-400 resize-none"
                                    required placeholder="Jelaskan tentang fitur, tantangan, dan solusi project ini..."></textarea>
                            </div>

                            <!-- Link -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Link
                                    Demo (URL)</label>
                                <div class="relative">
                                    <span
                                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                        <i class="fas fa-link"></i>
                                    </span>
                                    <input type="url" name="link"
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all placeholder-gray-400"
                                        placeholder="https://github.com/...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: Media & SEO (Span 1) -->
                <div class="space-y-6">

                    <!-- Media Upload -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white mb-4">Media & Kategori</h3>

                        <div class="space-y-5">
                            <!-- Kategori -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Kategori</label>
                                <select name="category_id"
                                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all cursor-pointer">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Upload Image -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Thumbnail</label>

                                <div
                                    class="relative flex flex-col items-center justify-center w-full h-40 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer group overflow-hidden">

                                    <!-- Placeholder (Icon & Teks) -->
                                    <div id="upload-placeholder"
                                        class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <i
                                            class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2 group-hover:text-blue-500 transition-colors"></i>
                                        <p class="text-sm text-gray-500 dark:text-gray-400"><span class="font-semibold">Klik
                                                untuk upload</span></p>
                                        <p class="text-xs text-gray-400">PNG, JPG (Max 2MB)</p>
                                    </div>

                                    <!-- Preview Image (Hidden by default) -->
                                    <img id="image-preview" src="#"
                                        class="hidden absolute inset-0 w-full h-full object-cover rounded-xl z-10" />

                                    <!-- Input File -->
                                    <input type="file" name="image"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
                                        accept="image/*" onchange="previewImage(this)" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Settings -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fab fa-google text-blue-500"></i>
                            <h3 class="text-sm font-bold text-gray-800 dark:text-white">SEO Optimization</h3>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <input type="text" name="meta_title"
                                    class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 dark:text-white"
                                    placeholder="Meta Title">
                            </div>
                            <div>
                                <textarea name="meta_description" rows="3"
                                    class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 dark:text-white resize-none"
                                    placeholder="Meta Description (Max 160 chars)"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <a href="{{ route('admin.portfolios.index') }}"
                            class="flex-1 px-4 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-center hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-1">
                            Simpan
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            var placeholder = document.getElementById('upload-placeholder');
            var preview = document.getElementById('image-preview');

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden'); // Tampilkan gambar
                    placeholder.classList.add('hidden'); // Sembunyikan icon
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = "#";
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
    </script>
@endsection
