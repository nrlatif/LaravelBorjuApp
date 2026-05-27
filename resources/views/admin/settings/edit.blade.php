@extends('admin.layout')
@section('title', 'Pengaturan Landing')
@section('page-title', 'Pengaturan Landing Page')

@section('content')
<div class="space-y-6" x-data="{ activeTab: 'hero' }">
    {{-- Tabs header --}}
    <div class="border-b border-gray-200">
        <ul class="flex flex-wrap -mb-px text-sm font-medium text-center">
            <li class="me-2">
                <button @click="activeTab = 'hero'"
                        :class="activeTab === 'hero' ? 'border-borju-600 text-borju-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300'"
                        class="inline-block p-4 border-b-2 rounded-t-lg transition-all">
                    Hero Jumbotron
                </button>
            </li>
            <li class="me-2">
                <button @click="activeTab = 'story'"
                        :class="activeTab === 'story' ? 'border-borju-600 text-borju-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300'"
                        class="inline-block p-4 border-b-2 rounded-t-lg transition-all">
                    Cerita Kami (Story)
                </button>
            </li>
            <li class="me-2">
                <button @click="activeTab = 'ambience'"
                        :class="activeTab === 'ambience' ? 'border-borju-600 text-borju-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300'"
                        class="inline-block p-4 border-b-2 rounded-t-lg transition-all">
                    Suasana (Ambience)
                </button>
            </li>
            <li class="me-2">
                <button @click="activeTab = 'payment'"
                        :class="activeTab === 'payment' ? 'border-borju-600 text-borju-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300'"
                        class="inline-block p-4 border-b-2 rounded-t-lg transition-all">
                    Pembayaran (QRIS)
                </button>
            </li>
        </ul>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-lg shadow-sm">
        @csrf
        @method('PUT')

        <div class="p-6">
            {{-- Tab: Hero --}}
            <div x-show="activeTab === 'hero'" class="space-y-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Pengaturan Hero Jumbotron</h3>
                
                <div>
                    <label for="hero_title" class="block mb-2 text-sm font-medium text-gray-900">Judul Utama (Title)</label>
                    <input type="text" name="hero_title" id="hero_title" value="{{ $settings['hero_title'] }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                </div>

                <div>
                    <label for="hero_description" class="block mb-2 text-sm font-medium text-gray-900">Deskripsi (Description)</label>
                    <textarea name="hero_description" id="hero_description" rows="4"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">{{ $settings['hero_description'] }}</textarea>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Gambar Latar Belakang (Background Image)</label>
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-full md:w-64 h-36 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 relative">
                            <img id="hero_image_preview" 
                                 src="{{ $settings['hero_image'] ? Storage::disk('public')->url($settings['hero_image']) : asset('images/landing/hero-sambal.png') }}"
                                 alt="Hero Preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <input type="file" name="hero_image" id="hero_image" accept="image/*"
                                   onchange="previewImage(this, 'hero_image_preview')"
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="mt-1.5 text-xs text-gray-500">PNG, JPG, JPEG atau WebP (Maks. 2MB). Kosongkan jika tidak ingin mengubah.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tab: Story --}}
            <div x-show="activeTab === 'story'" class="space-y-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Pengaturan Section Cerita Kami</h3>

                <div>
                    <label for="story_title" class="block mb-2 text-sm font-medium text-gray-900">Judul Cerita (Title)</label>
                    <input type="text" name="story_title" id="story_title" value="{{ $settings['story_title'] }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                </div>

                <div>
                    <label for="story_description_1" class="block mb-2 text-sm font-medium text-gray-900">Paragraf Deskripsi 1</label>
                    <textarea name="story_description_1" id="story_description_1" rows="4"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">{{ $settings['story_description_1'] }}</textarea>
                </div>

                <div>
                    <label for="story_description_2" class="block mb-2 text-sm font-medium text-gray-900">Paragraf Deskripsi 2</label>
                    <textarea name="story_description_2" id="story_description_2" rows="4"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">{{ $settings['story_description_2'] }}</textarea>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Gambar Ilustrasi Samping (Story Image)</label>
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-full md:w-48 h-48 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 relative">
                            <img id="story_image_preview" 
                                 src="{{ $settings['story_image'] ? Storage::disk('public')->url($settings['story_image']) : asset('images/landing/hero-cooking.png') }}"
                                 alt="Story Preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <input type="file" name="story_image" id="story_image" accept="image/*"
                                   onchange="previewImage(this, 'story_image_preview')"
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="mt-1.5 text-xs text-gray-500">PNG, JPG, JPEG atau WebP (Maks. 2MB). Kosongkan jika tidak ingin mengubah.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tab: Ambience --}}
            <div x-show="activeTab === 'ambience'" class="space-y-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Pengaturan Section Suasana Kedai</h3>

                <div>
                    <label for="ambience_title" class="block mb-2 text-sm font-medium text-gray-900">Judul Suasana (Title)</label>
                    <input type="text" name="ambience_title" id="ambience_title" value="{{ $settings['ambience_title'] }}"
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">
                </div>

                <div>
                    <label for="ambience_description" class="block mb-2 text-sm font-medium text-gray-900">Deskripsi Suasana (Description)</label>
                    <textarea name="ambience_description" id="ambience_description" rows="4"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-borju-500 focus:border-borju-500 block w-full p-2.5">{{ $settings['ambience_description'] }}</textarea>
                </div>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Gambar Latar Suasana (Ambience Background Image)</label>
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-full md:w-64 h-36 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 relative">
                            <img id="ambience_image_preview" 
                                 src="{{ $settings['ambience_image'] ? Storage::disk('public')->url($settings['ambience_image']) : asset('images/landing/hero-interior.png') }}"
                                 alt="Ambience Preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1">
                            <input type="file" name="ambience_image" id="ambience_image" accept="image/*"
                                   onchange="previewImage(this, 'ambience_image_preview')"
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="mt-1.5 text-xs text-gray-500">PNG, JPG, JPEG atau WebP (Maks. 2MB). Kosongkan jika tidak ingin mengubah.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tab: Payment (QRIS) --}}
            <div x-show="activeTab === 'payment'" class="space-y-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Pengaturan QRIS Merchant</h3>

                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900">Gambar QRIS (Static QRIS Code)</label>
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-72 h-72 bg-gray-100 rounded-lg overflow-hidden border border-gray-200 relative flex items-center justify-center">
                            @if($settings['qris_image'])
                                <img id="qris_image_preview" 
                                     src="{{ Storage::disk('public')->url($settings['qris_image']) }}"
                                     alt="QRIS Preview" class="max-w-full max-h-full object-contain">
                            @else
                                <div id="qris_image_placeholder" class="text-center p-4 text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 15h.008v.008H15V15zm0 3h.008v.008H15V18zm-3-3h.008v.008H12V15zm0 3h.008v.008H12V18zm-3 0h.008v.008H9V18zm6-3h.008v.008H15V15zm3 0h.008v.008H18V15zm0 3h.008v.008H18V18z" />
                                    </svg>
                                    <span class="text-xs font-bold text-gray-400">QRIS belum diunggah</span>
                                </div>
                                <img id="qris_image_preview" class="max-w-full max-h-full object-contain hidden" alt="QRIS Preview">
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" name="qris_image" id="qris_image" accept="image/*"
                                   onchange="previewImage(this, 'qris_image_preview')"
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="mt-1.5 text-xs text-gray-500">PNG, JPG, JPEG atau WebP (Maks. 2MB). QRIS statis toko Anda untuk dipindai pelanggan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3 rounded-b-lg">
            <button type="submit" class="text-white bg-borju-600 hover:bg-borju-700 focus:ring-4 focus:outline-none focus:ring-borju-200 font-bold rounded-lg text-sm px-5 py-2.5 text-center">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById(previewId);
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            const placeholder = document.getElementById(previewId + '_placeholder') || document.getElementById('qris_image_placeholder');
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
