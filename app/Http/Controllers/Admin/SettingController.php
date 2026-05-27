<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = [
            'hero_title' => Setting::get('hero_title', 'Pedas yang Menggugah Selera, Sambel dari Hati.'),
            'hero_description' => Setting::get('hero_description', 'Menyajikan ragam sambel otentik dengan bahan segar pilihan dari petani lokal. Pengalaman kuliner Nusantara yang menggugah selera dan memanjakan lidah Anda.'),
            'hero_image' => Setting::get('hero_image'),
            
            'story_title' => Setting::get('story_title', 'Cerita Kami: Menghadirkan Cita Rasa Pedas Autentik Nusantara'),
            'story_description_1' => Setting::get('story_description_1', 'Berawal dari resep turun-temurun sambel keluarga, Kedai Sambel Borju hadir untuk membawa kekayaan rasa pedas Indonesia ke meja makan Anda. Kami percaya bahwa setiap gigitan sambel adalah cerita — tentang tradisi, semangat, dan cinta.'),
            'story_description_2' => Setting::get('story_description_2', 'Setiap bahan dipilih dengan cermat dari petani lokal, diolah dengan teknik modern tanpa menghilangkan esensi rasa aslinya. Dari sambel matah hingga sambel bajak, kami sajikan dengan penuh dedikasi.'),
            'story_image' => Setting::get('story_image'),
            
            'ambience_title' => Setting::get('ambience_title', 'Nyaman, Hangat, dan Berkesan'),
            'ambience_description' => Setting::get('ambience_description', 'Nikmati suasana hangat ala rumahan dengan sentuhan modern. Cocok untuk makan bersama keluarga, teman, atau sekadar menikmati waktu sendiri dengan sepiring nasi sambel hangat yang menggoyang lidah.'),
            'ambience_image' => Setting::get('ambience_image'),
            'qris_image' => Setting::get('qris_image'),
        ];

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_description' => 'nullable|string',
            'hero_image' => 'nullable|image|max:2048',
            
            'story_title' => 'nullable|string|max:255',
            'story_description_1' => 'nullable|string',
            'story_description_2' => 'nullable|string',
            'story_image' => 'nullable|image|max:2048',
            
            'ambience_title' => 'nullable|string|max:255',
            'ambience_description' => 'nullable|string',
            'ambience_image' => 'nullable|image|max:2048',
            'qris_image' => 'nullable|image|max:2048',
        ]);

        // Text settings
        $textKeys = [
            'hero_title', 'hero_description',
            'story_title', 'story_description_1', 'story_description_2',
            'ambience_title', 'ambience_description'
        ];

        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                Setting::set($key, $request->input($key));
            }
        }

        // Image settings
        $imageKeys = ['hero_image', 'story_image', 'ambience_image', 'qris_image'];
        foreach ($imageKeys as $key) {
            if ($request->hasFile($key)) {
                // Delete old image if exists
                $oldPath = Setting::get($key);
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }

                // Store new image
                $path = $request->file($key)->store('landing', 'public');
                Setting::set($key, $path);
            }
        }

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan halaman landing berhasil diperbarui!');
    }
}
