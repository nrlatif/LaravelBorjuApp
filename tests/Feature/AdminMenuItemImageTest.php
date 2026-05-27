<?php

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

test('admin menu item image uploads are stored as full hd webp', function () {
    Storage::fake('public');

    $user = User::factory()->admin()->create();
    $category = Category::create([
        'name' => 'Makanan',
        'sort_order' => 1,
    ]);

    $menuItem = MenuItem::create([
        'category_id' => $category->id,
        'name' => 'Nasi Sambel',
        'price' => 15000,
        'is_available' => true,
        'sort_order' => 1,
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('admin.menu-items.update', $menuItem), [
            'category_id' => $category->id,
            'name' => 'Nasi Sambel Full HD',
            'description' => 'Menu updated',
            'price' => 18000,
            'is_available' => '1',
            'sort_order' => 1,
            'image' => UploadedFile::fake()->image('menu.jpg', 3840, 2160)->size(9000),
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.menu-items.index', absolute: false));

    $menuItem->refresh();

    Storage::disk('public')->assertExists($menuItem->image_path);
    expect($menuItem->image_path)->toEndWith('.webp');

    $image = Image::decode(Storage::disk('public')->get($menuItem->image_path));

    expect($image->width())->toBe(1920)
        ->and($image->height())->toBe(1080);
});
