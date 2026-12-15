<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminVenueController extends Controller
{
    /**
     * Upload image to Cloudflare R2 (Folder: aura/venues/)
     */
    private function uploadToR2($file): ?string
    {
        if (!$file) return null;

        try {
            // ✅ បង្កើត filename ក្នុង folder aura/venues/
            $filename = 'aura/venues/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            
            Storage::disk('r2')->put($filename, file_get_contents($file->getRealPath()), 'public');

            return env('R2_URL') . '/' . $filename;
        } catch (\Exception $e) {
            \Log::error('R2 Upload Error: ' . $e->getMessage());
            return null;
        }
    }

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

    public function index()
    {
        $venues = Venue::latest()->paginate(10);
        return view('admin.venues.index', compact('venues'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $imageUrl = $this->uploadToR2($request->file('image'));

        Venue::create(['image_url' => $imageUrl]);

        return redirect()->route('admin.venues.index')->with('success', 'Venue created successfully!');
    }

    public function update(Request $request, Venue $venue)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        if ($request->hasFile('image')) {
            if ($venue->image_url) {
                $this->deleteFromR2($venue->image_url);
            }
            $venue->image_url = $this->uploadToR2($request->file('image'));
            $venue->save();
        }

        return redirect()->route('admin.venues.index')->with('success', 'Venue updated successfully!');
    }

    public function destroy(Venue $venue)
    {
        if ($venue->image_url) {
            $this->deleteFromR2($venue->image_url);
        }

        $venue->delete();
        return redirect()->route('admin.venues.index')->with('success', 'Venue deleted successfully!');
    }
}