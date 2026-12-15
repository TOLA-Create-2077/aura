<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\Category;
use Cloudinary\Cloudinary;

class AdminProductController extends Controller
{
    private function getCloudinaryService()
    {
        return new Cloudinary([
            'cloud' => [
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key'    => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
            ],
            'url' => [
                'secure' => true
            ]
        ]);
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

        // Changed from get() to paginate(10) to enable pagination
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
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $cloudinary = $this->getCloudinaryService();
            $uploadedFile = $cloudinary->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                ['folder' => 'products']
            );
            $imageUrl = $uploadedFile['secure_url'];
        }

        MenuItem::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'description' => $request->description,
            'image_path' => $imageUrl,
        ]);

        // Retains the current page parameter if present
        return redirect()->to(route('admin.products.index') . ($request->page ? '?page=' . $request->page : ''))
                         ->with('success', 'Product created successfully.');
    }

    public function update(Request $request, $id)
    {
        $product = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240'
        ]);

        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->description = $request->description;

        if ($request->hasFile('image')) {
            $cloudinary = $this->getCloudinaryService();

            if ($product->image_path) {
                $publicId = $this->getCloudinaryPublicId($product->image_path);
                if ($publicId) {
                    try {
                        $cloudinary->uploadApi()->destroy($publicId);
                    } catch (\Exception $e) {
                        // Ignore error if not found
                    }
                }
            }

            $uploadedFile = $cloudinary->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                ['folder' => 'products']
            );
            $product->image_path = $uploadedFile['secure_url'];
        }

        $product->save();

        // Retains the current page parameter on update redirect
        return redirect()->to(route('admin.products.index') . ($request->page ? '?page=' . $request->page : ''))
                         ->with('success', 'Product updated successfully.');
    }

    public function destroy(Request $request, $id)
    {
        $product = MenuItem::findOrFail($id);

        if ($product->image_path) {
            $publicId = $this->getCloudinaryPublicId($product->image_path);
            if ($publicId) {
                try {
                    $cloudinary = $this->getCloudinaryService();
                    $cloudinary->uploadApi()->destroy($publicId);
                } catch (\Exception $e) {
                    // Ignore error
                }
            }
        }

        $product->delete();

        // Retains the current page parameter on destroy redirect
        return redirect()->to(route('admin.products.index') . ($request->page ? '?page=' . $request->page : ''))
                         ->with('success', 'Product deleted successfully.');
    }

    private function getCloudinaryPublicId($url)
    {
        try {
            $path = parse_url($url, PHP_URL_PATH); 
            $segments = explode('/', $path);
            
            $uploadIndex = array_search('upload', $segments);
            if ($uploadIndex !== false && isset($segments[$uploadIndex + 1])) {
                $fileSegments = array_slice($segments, $uploadIndex + 1);
                
                if (str_starts_with($fileSegments[0], 'v') && is_numeric(substr($fileSegments[0], 1))) {
                    array_shift($fileSegments);
                }
                
                $fileWithExtension = implode('/', $fileSegments); 
                return pathinfo($fileWithExtension, PATHINFO_DIRNAME) . '/' . pathinfo($fileWithExtension, PATHINFO_FILENAME);
            }
        } catch (\Exception $e) {
            return null;
        }

        return null;
    }
}