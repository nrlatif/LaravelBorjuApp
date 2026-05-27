<?php

test('flowbite assets are loaded through vite', function () {
    expect(file_get_contents(resource_path('css/app.css')))
        ->toContain('@plugin "flowbite/plugin"')
        ->toContain('@source "../../node_modules/flowbite"');

    expect(file_get_contents(resource_path('js/app.js')))
        ->toContain("import 'flowbite';");
});

test('self service uses flowbite dialog and form styles', function () {
    $view = file_get_contents(resource_path('views/menu/show.blade.php'));

    expect($view)
        ->toContain('role="dialog"')
        ->toContain('bg-gray-50 border border-gray-300')
        ->toContain('focus:ring-borju-500 focus:border-borju-500');
});

test('self service variation modal uses accordion controls', function () {
    $view = file_get_contents(resource_path('views/menu/show.blade.php'));

    expect($view)
        ->toContain('data-accordion="collapse"')
        ->toContain('@click="toggleVariationGroup(variation.id)"')
        ->toContain(':aria-expanded="isVariationGroupOpen(variation.id).toString()"')
        ->toContain('x-show="isVariationGroupOpen(variation.id)"')
        ->toContain('variationSummary(variation)');
});

test('self service plus modal has backdrop transition and swipe close', function () {
    $view = file_get_contents(resource_path('views/menu/show.blade.php'));

    expect($view)
        ->toContain('x-transition:enter="transition-opacity ease-out duration-200"')
        ->toContain('bg-gray-900/70 pointer-events-auto')
        ->toContain('@touchstart.passive="startSheetClose($event)"')
        ->toContain('@touchend="finishSheetClose(\'variation\')"')
        ->toContain('closeVariation()');
});

test('self service cart stays as bottom sheet on page', function () {
    $view = file_get_contents(resource_path('views/menu/show.blade.php'));

    expect($view)
        ->toContain('Cart Bottom Sheet')
        ->toContain('fixed inset-0 z-50 pointer-events-none flex items-end justify-center')
        ->toContain('role="region" aria-label="Keranjang"')
        ->toContain('translate-y-full')
        ->not->toContain('finishSheetClose(\'cart\')');
});

test('admin screens use flowbite card badge and button styles', function () {
    $views = [
        resource_path('views/admin/dashboard.blade.php'),
        resource_path('views/admin/orders/index.blade.php'),
        resource_path('views/admin/menu-items/index.blade.php'),
        resource_path('views/admin/categories/index.blade.php'),
        resource_path('views/admin/tables/index.blade.php'),
    ];

    foreach ($views as $view) {
        expect(file_get_contents($view))
            ->toContain('border border-gray-200 rounded-lg shadow-sm')
            ->toContain('rounded-sm');
    }

    expect(file_get_contents(resource_path('views/admin/layout.blade.php')))
        ->toContain('role="alert"');
});

test('menu variation form uses accordion controls', function () {
    $view = file_get_contents(resource_path('views/admin/menu-items/form.blade.php'));

    expect($view)
        ->toContain('data-accordion="collapse"')
        ->toContain('@click="toggleVariation(vi)"')
        ->toContain(':aria-expanded="isVariationOpen(vi).toString()"')
        ->toContain('x-show="isVariationOpen(vi)"')
        ->toContain('openVariations');
});
