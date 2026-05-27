<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::with(['availableMenuItems'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $featuredItems = $categories
            ->flatMap(fn (Category $category) => $category->availableMenuItems)
            ->take(6);

        $settings = [
            'hero_title' => Setting::get('hero_title', 'Pedas yang Menggugah Selera, Sambel dari Hati.'),
            'hero_description' => Setting::get('hero_description', 'Menyajikan ragam sambel otentik dengan bahan segar pilihan dari petani lokal. Pengalaman kuliner Nusantara yang menggugah selera dan memanjakan lidah Anda.'),
            'hero_image' => Setting::get('hero_image') ? Storage::disk('public')->url(Setting::get('hero_image')) : asset('images/landing/hero-sambal.png'),
            
            'story_title' => Setting::get('story_title', 'Cerita Kami: Menghadirkan Cita Rasa Pedas Autentik Nusantara'),
            'story_description_1' => Setting::get('story_description_1', 'Berawal dari resep turun-temurun sambel keluarga, Kedai Sambel Borju hadir untuk membawa kekayaan rasa pedas Indonesia ke meja makan Anda. Kami percaya bahwa setiap gigitan sambel adalah cerita — tentang tradisi, semangat, dan cinta.'),
            'story_description_2' => Setting::get('story_description_2', 'Setiap bahan dipilih dengan cermat dari petani lokal, diolah dengan teknik modern tanpa menghilangkan esensi rasa aslinya. Dari sambel matah hingga sambel bajak, kami sajikan dengan penuh dedikasi.'),
            'story_image' => Setting::get('story_image') ? Storage::disk('public')->url(Setting::get('story_image')) : asset('images/landing/hero-cooking.png'),
            
            'ambience_title' => Setting::get('ambience_title', 'Nyaman, Hangat, dan Berkesan'),
            'ambience_description' => Setting::get('ambience_description', 'Nikmati suasana hangat ala rumahan dengan sentuhan modern. Cocok untuk makan bersama keluarga, teman, atau sekadar menikmati waktu sendiri dengan sepiring nasi sambel hangat yang menggoyang lidah.'),
            'ambience_image' => Setting::get('ambience_image') ? Storage::disk('public')->url(Setting::get('ambience_image')) : asset('images/landing/hero-interior.png'),
        ];

        return view('landing', compact('categories', 'featuredItems', 'settings'));
    }
}
