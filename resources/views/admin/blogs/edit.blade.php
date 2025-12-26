@extends('layouts.admin')

@section('title', 'Edit Artikel')
@section('header', 'Edit Artikel')

@section('content')

    <style>
        .ck-editor__editable_inline {
            min-height: 400px;
            padding: 2rem !important;
        }

        .dark .ck.ck-editor__main>.ck-editor__editable {
            background: #1f2937 !important;
            color: #e5e7eb !important;
            border-color: #374151 !important;
        }

        .dark .ck.ck-toolbar {
            background: #111827 !important;
            border-color: #374151 !important;
        }

        .dark .ck.ck-button {
            color: #e5e7eb !important;
        }

        .dark .ck.ck-button:hover {
            background: #374151 !important;
        }
    </style>

    <div class="animate-fade-in-up">
        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- KOLOM KIRI (EDITOR) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Judul -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <input type="text" name="title" value="{{ $blog->title }}"
                            class="w-full text-2xl font-bold bg-transparent border-0 border-b-2 border-gray-200 dark:border-gray-700 focus:border-blue-500 focus:ring-0 px-0 py-2 dark:text-white transition-colors"
                            required>
                    </div>

                    <!-- Editor -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <textarea name="content" id="editor">{{ $blog->content }}</textarea>
                    </div>
                </div>

                <!-- KOLOM KANAN (METADATA) -->
                <div class="space-y-6">

                    <!-- Publishing Info -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white mb-4 uppercase tracking-wider">Publishing
                        </h3>

                        <div class="space-y-4">
                            <!-- Kategori -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">Kategori</label>
                                <select name="category_id"
                                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white text-sm">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ $blog->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Current Image -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">Thumbnail Image</label>

                                <!-- Container Gambar -->
                                <div
                                    class="relative h-48 rounded-xl overflow-hidden mb-3 border border-gray-200 dark:border-gray-700">
                                    <!-- Tambahkan ID 'preview-img' di sini agar bisa diakses JS -->
                                    <img id="preview-img" src="{{ asset('storage/' . $blog->thumbnail) }}"
                                        alt="Thumbnail Preview" class="w-full h-full object-cover">
                                </div>

                                <!-- Tombol Ganti Gambar -->
                                <label
                                    class="block w-full px-4 py-2 text-center bg-gray-100 dark:bg-gray-700 text-xs font-bold text-gray-600 dark:text-gray-300 rounded-lg cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                    <i class="fas fa-camera mr-2"></i> Ganti Gambar

                                    <!-- Input File dengan event onchange -->
                                    <input type="file" name="thumbnail" class="hidden" accept="image/*"
                                        onchange="previewImage(this)" />
                                </label>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700 flex gap-2">
                            <a href="{{ route('admin.blogs.index') }}"
                                class="flex-1 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-center text-sm">Batal</a>
                            <button type="submit"
                                class="flex-1 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all text-sm">Update</button>
                        </div>
                    </div>

                    <!-- SEO Settings -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-4 cursor-pointer"
                            onclick="document.getElementById('seo-fields').classList.toggle('hidden')">
                            <h3
                                class="text-sm font-bold text-gray-800 dark:text-white uppercase tracking-wider flex items-center gap-2">
                                <i class="fab fa-google text-blue-500"></i> SEO Settings
                            </h3>
                            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                        </div>

                        <div id="seo-fields" class="space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Meta Title</label>
                                <input type="text" name="meta_title" value="{{ $blog->meta_title }}"
                                    class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Meta Description</label>
                                <textarea name="meta_description" rows="3"
                                    class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm dark:text-white resize-none">{{ $blog->meta_description }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <script>
        function previewImage(input) {
            var preview = document.getElementById('preview-img');

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    // Ganti src gambar dengan file yang baru dipilih
                    preview.src = e.target.result;
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            ClassicEditor
                .create(document.querySelector('#editor'), {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList',
                        'blockQuote', 'undo', 'redo'
                    ]
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endsection
