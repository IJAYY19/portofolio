@extends('layouts.admin')

@section('title', 'Edit Skill')
@section('header', 'Edit Skill')

@section('content')
    <div class="animate-fade-in-up flex justify-center">

        <div class="w-full max-w-lg">
            <div
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 p-8 relative overflow-hidden">

                <!-- Decoration -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-500/10 rounded-full blur-3xl -mr-16 -mt-16"></div>

                <form action="{{ route('admin.skills.update', $skill->id) }}" method="POST" enctype="multipart/form-data"
                    class="relative z-10">
                    @csrf
                    @method('PUT')

                    <!-- Nama Skill -->
                    <div class="mb-6">
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Nama
                            Teknologi</label>
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="fas fa-terminal"></i>
                            </span>
                            <input type="text" name="name" value="{{ $skill->name }}"
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 dark:bg-gray-700/50 border border-gray-200 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-yellow-500 dark:text-white outline-none transition-all placeholder-gray-400 font-bold"
                                required>
                        </div>
                    </div>

                    <!-- Range Slider Percentage -->
                    <div class="mb-8">
                        <div class="flex justify-between items-end mb-2">
                            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase">Tingkat
                                Penguasaan</label>
                            <span class="text-xl font-black text-yellow-600 dark:text-yellow-400"
                                id="percentageLabel">{{ $skill->percentage }}%</span>
                        </div>

                        <input type="range" name="percentage" id="percentageRange" min="1" max="100"
                            value="{{ $skill->percentage }}"
                            class="w-full h-2 bg-gray-200 dark:bg-gray-700 rounded-lg appearance-none cursor-pointer accent-yellow-500">

                        <div class="flex justify-between text-xs text-gray-400 mt-2 font-mono">
                            <span>Newbie</span>
                            <span>Intermediate</span>
                            <span>Expert</span>
                            <span>Master</span>
                        </div>
                    </div>

                    <!-- Update Icon -->
                    <div class="mb-8">
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase mb-2">Ganti Logo
                            (Opsional)</label>

                        <!-- Current Icon -->
                        <div
                            class="flex items-center gap-4 mb-4 p-3 bg-gray-50 dark:bg-gray-700/30 rounded-xl border border-gray-100 dark:border-gray-700">
                            <img src="{{ asset('storage/' . $skill->icon) }}" class="h-10 w-10 object-contain">
                            <div>
                                <p class="text-xs text-gray-500">Logo Saat Ini</p>
                                <p class="text-sm font-bold text-gray-800 dark:text-white">{{ $skill->name }}</p>
                            </div>
                        </div>

                        <label
                            class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all group">
                            <div class="flex flex-col items-center justify-center pt-3 pb-4">
                                <i
                                    class="fas fa-cloud-upload-alt text-xl text-gray-400 group-hover:text-yellow-500 transition-colors mb-1"></i>
                                <p class="text-xs text-gray-500">Klik untuk ganti logo</p>
                            </div>
                            <input type="file" name="icon" class="hidden" onchange="previewImage(this)">
                        </label>

                        <div id="iconPreview" class="hidden mt-4 text-center">
                            <p class="text-xs text-green-500 mb-2">New File Selected:</p>
                            <img id="imgPreview" src="#" class="h-12 mx-auto object-contain">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-2">
                        <a href="{{ route('admin.skills.index') }}"
                            class="flex-1 px-4 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-center hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Batal</a>
                        <button type="submit"
                            class="flex-1 px-4 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl font-bold shadow-lg shadow-yellow-500/30 transition-all hover:-translate-y-1">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const range = document.getElementById('percentageRange');
        const label = document.getElementById('percentageLabel');
        range.addEventListener('input', function() {
            label.innerText = this.value + '%';
        });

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
