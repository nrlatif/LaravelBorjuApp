<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RestaurantTableController extends Controller
{
    public function index(): View
    {
        $tables = RestaurantTable::withCount(['orders as active_orders_count' => function ($q) {
            $q->whereNotIn('status', ['completed', 'cancelled'])
              ->whereDate('created_at', today());
        }])->orderBy('number')->get();

        return view('admin.tables.index', compact('tables'));
    }

    public function create(): View
    {
        return view('admin.tables.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'number' => 'required|integer|min:1|unique:restaurant_tables,number',
            'name' => 'required|string|max:100',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        RestaurantTable::create($data);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(RestaurantTable $table): View
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, RestaurantTable $table): RedirectResponse
    {
        $data = $request->validate([
            'number' => 'required|integer|min:1|unique:restaurant_tables,number,' . $table->id,
            'name' => 'required|string|max:100',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $table->update($data);

        return redirect()->route('admin.tables.index')->with('success', 'Meja diperbarui.');
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Meja dihapus.');
    }

    public function qr(RestaurantTable $table): View
    {
        $url = route('menu.show', $table->qr_token);
        $qrCode = QrCode::format('svg')->size(300)->errorCorrection('H')->generate($url);

        return view('admin.tables.qr', compact('table', 'qrCode', 'url'));
    }
}
