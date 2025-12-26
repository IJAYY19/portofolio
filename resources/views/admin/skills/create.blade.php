@extends('layouts.admin')

@section('title', 'Tambah Skill')
@section('header', 'Tambah Skill Baru')

@section('content')
    <div class="animate-fade-in-up flex justify-center">

        <div class="w-full max-w-lg">
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-8 relative overflow-hidden">

                <!-- Decoration -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl -mr-16 -mt-16"></div>

                <form action="{{ route('admin.skills.store') }}" method="POST" enctype="multipart/form-data"
                    class="relative z-10">
                    @csrf

                    <!-- Nama Skill -->
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Nama
                            Teknologi</label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-terminal"></i>
                            </span>
                            <input type="text" name="name"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 dark:text-white outline-none transition-all placeholder-gray-400 font-bold"
                                placeholder="Contoh: Laravel" required autofocus>
                        </div>
                    </div>

                    <!-- Range Slider Percentage (Interactive) -->
                    <div class="mb-8">
                        <div class="flex justify-between items-end mb-2">
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Tingkat
                                Penguasaan</label>
                            <span class="text-xl font-black text-blue-600 dark:text-blue-400"
                                id="percentageLabel">50%</span>
                        </div>

                        <input type="range" name="percentage" id="percentageRange" min="1" max="100"
                            value="50"
                            class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-blue-600">

                        <div class="flex justify-between text-xs text-gray-400 mt-2 font-mono">
                            <span>Newbie</span>
                            <span>Intermediate</span>
                            <span>Expert</span>
                            <span>Master</span>
                        </div>
                    </div>

                    <!-- Upload Icon -->
                    <div class="mb-8">
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Logo / Icon
                            (SVG/PNG)</label>
                        <label
                            class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all group">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i
                                    class="fas fa-cloud-upload-alt text-2xl text-gray-400 group-hover:text-blue-500 transition-colors mb-2"></i>
                                <p class="text-xs text-gray-500">Klik untuk upload logo</p>
                            </div>
                            <input type="file" name="icon" class="hidden" required onchange="previewImage(this)">
                        </label>
                        <!-- Preview Container -->
                        <div id="iconPreview" class="hidden mt-4 text-center">
                            <p class="text-xs text-green-500 mb-2">File Selected:</p>
                            <img id="imgPreview" src="#" class="h-12 mx-auto object-contain">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-2">
                        <a href="{{ route('admin.skills.index') }}"
                            class="flex-1 px-4 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-center hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Batal</a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-1">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // 1. Update Label Percentage Realtime
        const range = document.getElementById('percentageRange');
        const label = document.getElementById('percentageLabel');

        range.addEventListener('input', function() {
            label.innerText = this.value + '%';
        });

        // 2. Preview Image
        function previewImage(input) {
            const preview = document.getElementById('iconPreview');
            const img = document.getElementById('imgPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
