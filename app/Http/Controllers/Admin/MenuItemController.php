<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ItemVariation;
use App\Models\MenuItem;
use App\Models\VariationOption;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;

class MenuItemController extends Controller
{
    private const IMAGE_MAX_WIDTH = 1920;

    private const IMAGE_MAX_HEIGHT = 1080;

    public function index(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->get();

        $menuItems = MenuItem::with('category')
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->get();

        return view('admin.menu-items.index', compact('menuItems', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.menu-items.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:10240',
            'is_available' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'));
        }

        $data['is_available'] = $request->boolean('is_available', true);
        unset($data['image']);

        $menuItem = MenuItem::create($data);

        $this->syncVariations($menuItem, $request->input('variations', []));

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item berhasil ditambahkan.');
    }

    public function edit(MenuItem $menuItem): View
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $menuItem->load(['variations.options']);

        return view('admin.menu-items.edit', compact('menuItem', 'categories'));
    }

    public function update(Request $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:10240',
            'is_available' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            $data['image_path'] = $this->storeImage($request->file('image'));
        } elseif ($request->boolean('delete_image')) {
            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            $data['image_path'] = null;
        }

        $data['is_available'] = $request->boolean('is_available', true);
        unset($data['image']);

        try {
            DB::transaction(function () use ($menuItem, $data, $request) {
                $menuItem->update($data);
                $this->syncVariations($menuItem, $request->input('variations', []));
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['variations' => $e->getMessage()]);
        }

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item diperbarui.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        try {
            if ($menuItem->image_path) {
                Storage::disk('public')->delete($menuItem->image_path);
            }
            $menuItem->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'FOREIGN KEY constraint failed') || str_contains($e->getMessage(), 'foreign key constraint fails')) {
                return redirect()->back()->with('error', 'Menu ini tidak dapat dihapus karena sudah ada riwayat transaksi pesanan pelanggan. Silakan ubah status menu menjadi "Tidak Tersedia" agar tidak muncul di halaman pelanggan.');
            }
            throw $e;
        }

        return redirect()->route('admin.menu-items.index')->with('success', 'Menu item dihapus.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $variations
     */
    private function syncVariations(MenuItem $menuItem, array $variations): void
    {
        $sentVariationIds = [];
        $sentOptionIds = [];

        foreach ($variations as $sortOrder => $varData) {
            if (empty($varData['name'])) {
                continue;
            }

            $variationId = $varData['id'] ?? null;
            $variation = null;
            if ($variationId) {
                $variation = $menuItem->variations()->find($variationId);
            }

            if ($variation) {
                $variation->update([
                    'name' => $varData['name'],
                    'type' => $varData['type'] ?? 'radio',
                    'is_required' => (bool) ($varData['is_required'] ?? false),
                    'sort_order' => $sortOrder,
                ]);
            } else {
                $variation = ItemVariation::create([
                    'menu_item_id' => $menuItem->id,
                    'name' => $varData['name'],
                    'type' => $varData['type'] ?? 'radio',
                    'is_required' => (bool) ($varData['is_required'] ?? false),
                    'sort_order' => $sortOrder,
                ]);
            }
            $sentVariationIds[] = $variation->id;

            foreach ($varData['options'] ?? [] as $optOrder => $optData) {
                if (empty($optData['label'])) {
                    continue;
                }

                $optionId = $optData['id'] ?? null;
                $option = null;
                if ($optionId) {
                    $option = $variation->options()->find($optionId);
                }

                if ($option) {
                    $option->update([
                        'label' => $optData['label'],
                        'price_addition' => $optData['price_addition'] ?? 0,
                        'sort_order' => $optOrder,
                    ]);
                } else {
                    $option = VariationOption::create([
                        'item_variation_id' => $variation->id,
                        'label' => $optData['label'],
                        'price_addition' => $optData['price_addition'] ?? 0,
                        'sort_order' => $optOrder,
                    ]);
                }
                $sentOptionIds[] = $option->id;
            }
        }

        $variationIdsOfMenuItem = $menuItem->variations()->pluck('id');

        try {
            VariationOption::whereIn('item_variation_id', $variationIdsOfMenuItem)
                ->whereNotIn('id', $sentOptionIds)
                ->delete();

            $menuItem->variations()
                ->whereNotIn('id', $sentVariationIds)
                ->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'FOREIGN KEY constraint failed') || str_contains($e->getMessage(), 'foreign key constraint fails')) {
                throw new \RuntimeException('Beberapa variasi atau opsi tidak dapat dihapus karena sudah ada pesanan pelanggan yang menggunakannya.');
            }
            throw $e;
        }
    }

    private function storeImage(UploadedFile $file): string
    {
        if (extension_loaded('gd') || extension_loaded('imagick')) {
            try {
                $filename = 'menu/' . uniqid() . '.webp';
                $image = Image::decode($file->getRealPath())
                    ->scaleDown(width: self::IMAGE_MAX_WIDTH)
                    ->scaleDown(height: self::IMAGE_MAX_HEIGHT);

                Storage::disk('public')->put(
                    $filename,
                    $image->encode(new WebpEncoder(quality: 85, strip: true))->toString()
                );

                return $filename;
            } catch (\Throwable $e) {
                // Graceful fallback on failure
            }
        }

        return $file->store('menu', 'public');
    }
}
