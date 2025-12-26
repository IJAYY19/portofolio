@extends('layouts.admin')

@section('title', 'Tulis Artikel')
@section('header', 'Artikel Baru')

@section('content')

    <!-- Style Khusus CKEditor agar Dark Mode Friendly -->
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
        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- KOLOM KIRI (EDITOR UTAMA) - SPAN 2 -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Judul -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <input type="text" name="title"
                            class="w-full text-2xl font-bold bg-transparent border-0 border-b-2 border-gray-200 dark:border-gray-700 focus:border-blue-500 focus:ring-0 px-0 py-2 placeholder-gray-300 dark:placeholder-gray-600 dark:text-white transition-colors"
                            placeholder="Judul Artikel..." required autofocus>
                    </div>

                    <!-- Editor -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <textarea name="content" id="editor"></textarea>
                    </div>
                </div>

                <!-- KOLOM KANAN (METADATA) - SPAN 1 -->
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
                                    class="w-full px-4 py-2.5 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white text-sm cursor-pointer">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Thumbnail -->
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-2">Thumbnail Image</label>

                                <label
                                    class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors relative overflow-hidden">

                                    <!-- Tampilan Placeholder (Icon & Teks) -->
                                    <div id="upload-placeholder"
                                        class="flex flex-col items-center justify-center pt-5 pb-6">
                                        <i class="fas fa-image text-gray-400 text-2xl mb-2"></i>
                                        <p class="text-xs text-gray-500">Upload Image</p>
                                    </div>

                                    <!-- Tampilan Preview Gambar (Awalnya disembunyikan / hidden) -->
                                    <img id="image-preview" src="#" alt="Preview"
                                        class="hidden w-full h-full object-cover absolute top-0 left-0 rounded-xl" />

                                    <!-- Input File -->
                                    <!-- Perhatikan penambahan id, accept, dan onchange -->
                                    <input type="file" name="thumbnail" id="thumbnail-input" class="hidden"
                                        accept="image/*" onchange="previewImage(this)" required />
                                </label>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700">
                            <button type="submit"
                                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-1">
                                Publish Now
                            </button>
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

                        <div id="seo-fields" class="space-y-4 hidden">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Meta Title</label>
                                <input type="text" name="meta_title"
                                    class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 mb-1">Meta Description</label>
                                <textarea name="meta_description" rows="3"
                                    class="w-full px-3 py-2 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-lg text-sm dark:text-white resize-none"></textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <!-- Script CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/40.0.0/classic/ckeditor.js"></script>
    <script>
        function previewImage(input) {
            var placeholder = document.getElementById('upload-placeholder');
            var preview = document.getElementById('image-preview');

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    // Masukkan hasil baca file ke source image
                    preview.src = e.target.result;

                    // Tampilkan gambar, sembunyikan placeholder
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                // Jika batal upload, kembalikan ke semula
                preview.src = "#";
                preview.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
        document.addEventListener("DOMContentLoaded", function() {
            ClassicEditor
                .create(document.querySelector('#editor'), {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList',
                        'blockQuote', 'undo', 'redo'
                    ],
                    heading: {
                        options: [{
                                model: 'paragraph',
                                title: 'Paragraph',
                                class: 'ck-heading_paragraph'
                            },
                            {
                                model: 'heading2',
                                view: 'h2',
                                title: 'Heading 2',
                                class: 'ck-heading_heading2'
                            },
                            {
                                model: 'heading3',
                                view: 'h3',
                                title: 'Heading 3',
                                class: 'ck-heading_heading3'
                            }
                        ]
                    }
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endsection
