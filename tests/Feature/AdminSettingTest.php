<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('guests are redirected from setting pages', function () {
    $this->get(route('admin.settings.edit'))
        ->assertRedirect(route('login'));

    $this->put(route('admin.settings.update'), [])
        ->assertRedirect(route('login'));
});

test('admin can view settings page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.settings.edit'))
        ->assertOk()
        ->assertSee('Pengaturan Hero Jumbotron')
        ->assertSee('Cerita Kami')
        ->assertSee('Suasana');
});

test('admin can update settings text values', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'hero_title' => 'Custom Hero Title',
            'hero_description' => 'Custom Hero Description',
            'story_title' => 'Custom Story Title',
            'story_description_1' => 'Custom Story Desc 1',
            'story_description_2' => 'Custom Story Desc 2',
            'ambience_title' => 'Custom Ambience Title',
            'ambience_description' => 'Custom Ambience Description',
        ])
        ->assertRedirect(route('admin.settings.edit'));

    expect(Setting::get('hero_title'))->toBe('Custom Hero Title')
        ->and(Setting::get('hero_description'))->toBe('Custom Hero Description')
        ->and(Setting::get('story_title'))->toBe('Custom Story Title')
        ->and(Setting::get('story_description_1'))->toBe('Custom Story Desc 1')
        ->and(Setting::get('story_description_2'))->toBe('Custom Story Desc 2')
        ->and(Setting::get('ambience_title'))->toBe('Custom Ambience Title')
        ->and(Setting::get('ambience_description'))->toBe('Custom Ambience Description');
});

test('admin can upload settings images', function () {
    Storage::fake('public');
    $admin = User::factory()->create(['role' => 'admin']);

    $heroFile = UploadedFile::fake()->image('hero.jpg');
    $storyFile = UploadedFile::fake()->image('story.jpg');
    $ambienceFile = UploadedFile::fake()->image('ambience.jpg');
    $qrisFile = UploadedFile::fake()->image('qris.jpg');

    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'hero_image' => $heroFile,
            'story_image' => $storyFile,
            'ambience_image' => $ambienceFile,
            'qris_image' => $qrisFile,
        ])
        ->assertRedirect(route('admin.settings.edit'));

    $heroPath = Setting::get('hero_image');
    $storyPath = Setting::get('story_image');
    $ambiencePath = Setting::get('ambience_image');
    $qrisPath = Setting::get('qris_image');

    expect($heroPath)->not->toBeNull()
        ->and($storyPath)->not->toBeNull()
        ->and($ambiencePath)->not->toBeNull()
        ->and($qrisPath)->not->toBeNull();

    Storage::disk('public')->assertExists($heroPath);
    Storage::disk('public')->assertExists($storyPath);
    Storage::disk('public')->assertExists($ambiencePath);
    Storage::disk('public')->assertExists($qrisPath);
});
