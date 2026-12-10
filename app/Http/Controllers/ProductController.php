<?php

namespace App\Http\Controllers;

use App\Models\MultiImage;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(): View
    {
        $products = Product::withCount('images')->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated = $this->normalizeLabourCharges($validated);

        // Filter out empty add-ons if user left any row blank
        if (!empty($validated['addons'])) {
            $validated['addons'] = array_values(array_filter($validated['addons'], function ($item) {
                return !empty($item['key']) || !empty($item['value']);
            }));
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validated);

        $this->storeGallery($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated = $this->normalizeLabourCharges($validated);

        // Filter out empty add-ons
        if (!empty($validated['addons'])) {
            $validated['addons'] = array_values(array_filter($validated['addons'], function ($item) {
                return !empty($item['key']) || !empty($item['value']);
            }));
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        $this->storeGallery($request, $product);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Remove a gallery image from a product.
     */
    public function destroyImage(MultiImage $image): RedirectResponse
    {
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Image deleted successfully.');
    }

    /**
     * Store the uploaded gallery images for a product.
     */
    private function storeGallery(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        foreach ($request->file('images') as $file) {
            $product->images()->create([
                'image' => $file->store('products', 'public'),
            ]);
        }
    }

    /**
     * Convert a comma separated addons string into an array.
     *
     * @return array<int, string>|null
     */
    private function parseAddons(?string $addons): ?array
    {
        if (blank($addons)) {
            return null;
        }

        return collect(explode(',', $addons))
            ->map(fn ($addon) => trim($addon))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Validation rules for creating/updating a product.
     *
     * @return array<string, mixed>
     */
    
    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'slug' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            
            // Use 'array' here instead of 'string'
            'addons' => 'nullable|array', 
            'addons.*.key' => 'nullable|string|max:255',
            'addons.*.value' => 'nullable|string|max:255',
            
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|boolean',

            'has_labour_charges' => 'nullable|boolean',
            'labour_charges' => 'required_if:has_labour_charges,1|nullable|numeric|min:0',
        ];
    }

    /**
     * Clear labour charges when the admin did not enable the option.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function normalizeLabourCharges(array $validated): array
    {
        if (empty($validated['has_labour_charges'])) {
            $validated['labour_charges'] = null;
        }

        unset($validated['has_labour_charges']);

        return $validated;
    }
}
