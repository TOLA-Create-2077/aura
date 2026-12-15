<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MeetingEvent;
use Illuminate\Http\Request;
use Cloudinary\Cloudinary;

class AdminMeetingEventController extends Controller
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

    public function index()
    {
        $meetings = MeetingEvent::latest()->paginate(10);
        return view('admin.meetings.index', compact('meetings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $cloudinary = $this->getCloudinaryService();
            $uploadedFile = $cloudinary->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                ['folder' => 'meetings']
            );
            $imageUrl = $uploadedFile['secure_url'];
        }

        MeetingEvent::create([
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('admin.meetings.index')->with('success', 'Meeting & Event image uploaded successfully!');
    }

    public function update(Request $request, MeetingEvent $meeting)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $imageUrl = $meeting->image_url;

        if ($request->hasFile('image')) {
            $cloudinary = $this->getCloudinaryService();

            // Delete old image from Cloudinary if it exists
            if ($meeting->image_url) {
                $publicId = $this->getCloudinaryPublicId($meeting->image_url);
                if ($publicId) {
                    try {
                        $cloudinary->uploadApi()->destroy($publicId);
                    } catch (\Exception $e) {
                        // Ignore error
                    }
                }
            }

            // Upload new image file
            $uploadedFile = $cloudinary->uploadApi()->upload(
                $request->file('image')->getRealPath(),
                ['folder' => 'meetings']
            );
            $imageUrl = $uploadedFile['secure_url'];
        }

        $meeting->update([
            'image_url' => $imageUrl,
        ]);

        return redirect()->route('admin.meetings.index')->with('success', 'Meeting & Event image updated successfully!');
    }

    public function destroy(MeetingEvent $meeting)
    {
        if ($meeting->image_url) {
            $publicId = $this->getCloudinaryPublicId($meeting->image_url);
            if ($publicId) {
                try {
                    $cloudinary = $this->getCloudinaryService();
                    $cloudinary->uploadApi()->destroy($publicId);
                } catch (\Exception $e) {
                    // Ignore error
                }
            }
        }

        $meeting->delete();
        return redirect()->route('admin.meetings.index')->with('success', 'Meeting & Event deleted successfully!');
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