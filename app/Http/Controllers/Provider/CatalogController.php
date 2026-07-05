<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\ProviderServiceCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $provider = Auth::guard('provider')->user();
        $catalog = $provider->serviceCatalog()->orderBy('category')->orderBy('name')->paginate(20);

        return view('provider.catalog.index', compact('catalog', 'provider'));
    }

    public function create(): View
    {
        $provider = Auth::guard('provider')->user();

        return view('provider.catalog.create', compact('provider'));
    }

    public function store(Request $request): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', "unique:provider_service_catalog,code,NULL,id,provider_id,{$provider->id}"],
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'turnaround_hours' => ['nullable', 'integer', 'min:1'],
        ], [
            'code.required' => 'يجب إدخال كود الخدمة.',
            'code.unique' => 'كود الخدمة مستخدم بالفعل.',
            'name.required' => 'يجب إدخال اسم الخدمة.',
            'category.required' => 'يجب تحديد التصنيف.',
        ]);

        $provider->serviceCatalog()->create($validated);

        return redirect()->route('provider.catalog.index')
            ->with('success', 'تم إضافة الخدمة بنجاح.');
    }

    public function edit(ProviderServiceCatalog $catalog): View
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureCatalogOwnership($catalog, $provider->id);

        return view('provider.catalog.edit', compact('catalog', 'provider'));
    }

    public function update(Request $request, ProviderServiceCatalog $catalog): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureCatalogOwnership($catalog, $provider->id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', "unique:provider_service_catalog,code,{$catalog->id},id,provider_id,{$provider->id}"],
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'turnaround_hours' => ['nullable', 'integer', 'min:1'],
            'is_active' => ['boolean'],
        ]);

        $catalog->update($validated);

        return redirect()->route('provider.catalog.index')
            ->with('success', 'تم تحديث الخدمة بنجاح.');
    }

    public function destroy(ProviderServiceCatalog $catalog): RedirectResponse
    {
        $provider = Auth::guard('provider')->user();
        $this->ensureCatalogOwnership($catalog, $provider->id);

        $catalog->delete();

        return redirect()->route('provider.catalog.index')
            ->with('success', 'تم حذف الخدمة بنجاح.');
    }

    private function ensureCatalogOwnership(ProviderServiceCatalog $catalog, int $providerId): void
    {
        if ($catalog->provider_id !== $providerId) {
            abort(403, 'ليس لديك صلاحية.');
        }
    }
}
