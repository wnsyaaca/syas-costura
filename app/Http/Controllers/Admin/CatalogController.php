<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CatalogController extends Controller
{
    // DAFTAR PRODUK
    public function index(Request $request)
    {
        $query = Service::with('category')
            ->withCount('orders')
            ->latest();

        if ($request->filled('q')) {
            $keyword = $request->q;

            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('series', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $services = $query->paginate(10)->withQueryString();

        $categories = Category::where('collection', 'all')
            ->orderBy('name')
            ->get();

        $totalProducts = Service::whereHas('category', function ($q) {
            $q->where('collection', 'all');
        })->count();

        $totalCategories = $categories->count();

        return view('admin.catalog.index', compact(
            'services',
            'categories',
            'totalProducts',
            'totalCategories'
        ));
    }

    // FORM TAMBAH PRODUK
    public function create()
    {
        $categories = Category::where('collection', 'all')
            ->orderBy('name')
            ->get();

        return view('admin.catalog.create', compact('categories'));
    }

    // SIMPAN PRODUK BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('collection', 'all'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'series' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'fabric_need_meter' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery' => ['nullable', 'array', 'max:8'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'available_colors' => ['nullable', 'string'],
            'standard_sizes' => ['nullable', 'string'],
            'allow_custom_size' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        $galleryImages = [];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('catalog', 'public');
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $galleryImages[] = $image->store('catalog/gallery', 'public');
            }
        }

        Service::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'series' => $validated['series'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'fabric_need_meter' => $validated['fabric_need_meter'],
            'image_path' => $imagePath,
            'gallery_images' => $galleryImages,
            'available_colors' => $this->parseList($request->available_colors),
            'standard_sizes' => $this->parseList($request->standard_sizes),
            'allow_custom_size' => $request->boolean('allow_custom_size'),
        ]);

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // FORM EDIT PRODUK
    public function edit(Service $service)
    {
        $categories = Category::where('collection', 'all')
            ->orderBy('name')
            ->get();

        return view('admin.catalog.edit', compact(
            'service',
            'categories'
        ));
    }

    // UPDATE PRODUK
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('collection', 'all'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'series' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'fabric_need_meter' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery' => ['nullable', 'array', 'max:8'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'available_colors' => ['nullable', 'string'],
            'standard_sizes' => ['nullable', 'string'],
            'allow_custom_size' => ['nullable', 'boolean'],
        ]);

        $imagePath = $service->image_path;
        $galleryImages = $service->gallery_images ?? [];

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $request->file('image')
                ->store('catalog', 'public');
        }

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $image) {
                $galleryImages[] = $image->store('catalog/gallery', 'public');
            }
        }

        $service->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'series' => $validated['series'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'fabric_need_meter' => $validated['fabric_need_meter'],
            'image_path' => $imagePath,
            'gallery_images' => $galleryImages,
            'available_colors' => $this->parseList($request->available_colors),
            'standard_sizes' => $this->parseList($request->standard_sizes),
            'allow_custom_size' => $request->boolean('allow_custom_size'),
        ]);

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // HAPUS PRODUK
    public function destroy(Service $service)
    {
        if ($service->orders()->exists() || $service->orderItems()->exists()) {
            return redirect()
                ->route('admin.catalog.index')
                ->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        }

        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }

        foreach ($service->gallery_images ?? [] as $image) {
            Storage::disk('public')->delete($image);
        }

        $service->delete();

        return redirect()
            ->route('admin.catalog.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // UBAH INPUT TEKS MENJADI ARRAY
    private function parseList(?string $value): array
    {
        if (!$value) {
            return [];
        }

        return collect(preg_split('/[,;\n]+/', $value))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
