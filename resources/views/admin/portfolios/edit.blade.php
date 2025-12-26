@extends('layouts.admin')

@section('title', 'Edit Project')
@section('header', 'Edit Project')

@section('content')
    <div class="animate-fade-in-up">
        <form action="{{ route('admin.portfolios.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- KOLOM KIRI (Span 2) -->
                <div class="lg:col-span-2 space-y-6">
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h3
                            class="text-lg font-bold text-gray-800 dark:text-white mb-4 border-b border-gray-100 dark:border-gray-700 pb-2">
                            Edit Informasi</h3>

                        <div class="space-y-5">
                            <!-- Judul -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Judul
                                    Project</label>
                                <input type="text" name="title" value="{{ $portfolio->title }}"
                                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all font-semibold"
                                    required>
                            </div>

                            <!-- Deskripsi -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Deskripsi
                                    Detail</label>
                                <textarea name="description" rows="6"
                                    class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all resize-none"
                                    required>{{ $portfolio->description }}</textarea>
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
                                    <input type="url" name="link" value="{{ $portfolio->link }}"
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (Span 1) -->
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
                                        <option value="{{ $cat->id }}"
                                            {{ $portfolio->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Current Image Preview -->
                            <div>
                                <label
                                    class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Thumbnail
                                    Saat Ini</label>
                                <div
                                    class="relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-600 group">
                                    <!-- Tambahkan ID 'preview-img' disini -->
                                    <img id="preview-img" src="{{ asset('storage/' . $portfolio->image) }}"
                                        class="w-full h-40 object-cover transition-all duration-300">

                                    <div
                                        class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs">
                                        Gambar Aktif
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Image -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Ganti
                                    Gambar (Opsional)</label>

                                <!-- Tambahkan onchange="previewImage(this)" -->
                                <input type="file" name="image" accept="image/*" onchange="previewImage(this)"
                                    class="block w-full text-sm text-gray-500 dark:text-gray-400
        file:mr-4 file:py-2 file:px-4
        file:rounded-full file:border-0
        file:text-xs file:font-semibold
        file:bg-blue-50 file:text-blue-700
        dark:file:bg-blue-900/30 dark:file:text-blue-300
        hover:file:bg-blue-100 transition-all cursor-pointer" />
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
                                <input type="text" name="meta_title" value="{{ $portfolio->meta_title }}"
                                    class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 dark:text-white"
                                    placeholder="Meta Title">
                            </div>
                            <div>
                                <textarea name="meta_description" rows="3"
                                    class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 dark:text-white resize-none"
                                    placeholder="Meta Description">{{ $portfolio->meta_description }}</textarea>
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
                            Update
                        </button>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script>
        function previewImage(input) {
            var preview = document.getElementById('preview-img');

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
