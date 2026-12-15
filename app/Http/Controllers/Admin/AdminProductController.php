<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    /**
     * Upload image to Cloudflare R2 (Folder: aura/products/)
     */
    private function uploadToR2($file): ?string
    {
        if (!$file) return null;

        try {
            $filename = 'aura/products/' . Str::uuid() . '.' . $file->getClientOriginalExtension();

            Storage::disk('r2')->put($filename, file_get_contents($file->getRealPath()), 'public');

            return env('R2_URL') . '/' . $filename;
        } catch (\Exception $e) {
            \Log::error('R2 Upload Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete image from Cloudflare R2
     */
    private function deleteFromR2(?string $url): void
    {
        if (!$url) return;

        try {
            $r2Url = env('R2_URL');
            $path = str_replace($r2Url . '/', '', $url);

            if (Storage::disk('r2')->exists($path)) {
                Storage::disk('r2')->delete($path);
            }
        } catch (\Exception $e) {
            \Log::error('R2 Delete Error: ' . $e->getMessage());
        }
    }

    /**
     * Redirect back to index preserving current filters (search, category, page).
     */
    private function redirectWithFilters(Request $request, string $message)
    {
        $query = array_filter([
            'search'   => $request->input('search'),
            'category' => $request->input('category'),
            'page'     => $request->input('page', 1),
        ], fn ($v) => $v !== null && $v !== '');

        return redirect()
            ->route('admin.products.index', $query)
            ->with('success', $message);
    }

    public function index(Request $request)
    {
        $categories = Category::all();
        $query = MenuItem::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.products.partials.table', compact('products'))->render()
            ]);
        }

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $imageUrl = $this->uploadToR2($request->file('image'));
        }

        MenuItem::create([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'price'       => $request->price,
            'description' => $request->description,
            'image_path'  => $imageUrl,
        ]);

        return $this->redirectWithFilters($request, 'Product created successfully.');
    }

    public function update(Request $request, $id)
    {
        $product = MenuItem::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        $product->name        = $request->name;
        $product->category_id = $request->category_id;
        $product->price       = $request->price;
        $product->description = $request->description;

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                $this->deleteFromR2($product->image_path);
            }
            $product->image_path = $this->uploadToR2($request->file('image'));
        }

        $product->save();

        return $this->redirectWithFilters($request, 'Product updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $product = MenuItem::findOrFail($id);

        if ($product->image_path) {
            $this->deleteFromR2($product->image_path);
        }

        $product->delete();

        return $this->redirectWithFilters($request, 'Product deleted successfully.');
    }
}