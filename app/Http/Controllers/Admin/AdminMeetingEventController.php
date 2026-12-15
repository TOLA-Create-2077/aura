<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MeetingEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminMeetingEventController extends Controller
{
    /**
     * Upload image to Cloudflare R2 (Folder: aura/meetings/)
     */
    private function uploadToR2($file): ?string
    {
        if (!$file) return null;

        try {
            // ✅ បង្កើត filename ក្នុង folder aura/meetings/
            $filename = 'aura/meetings/' . Str::uuid() . '.' . $file->getClientOriginalExtension();
            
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
        $meetings = MeetingEvent::latest()->paginate(10);
        return view('admin.meetings.index', compact('meetings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $imageUrl = $this->uploadToR2($request->file('image'));

        MeetingEvent::create(['image_url' => $imageUrl]);

        return redirect()->route('admin.meetings.index')->with('success', 'Meeting & Event image uploaded successfully!');
    }

    public function update(Request $request, MeetingEvent $meeting)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $imageUrl = $meeting->image_url;

        if ($request->hasFile('image')) {
            if ($meeting->image_url) {
                $this->deleteFromR2($meeting->image_url);
            }
            $imageUrl = $this->uploadToR2($request->file('image'));
        }

        $meeting->update(['image_url' => $imageUrl]);

        return redirect()->route('admin.meetings.index')->with('success', 'Meeting & Event image updated successfully!');
    }

    public function destroy(MeetingEvent $meeting)
    {
        if ($meeting->image_url) {
            $this->deleteFromR2($meeting->image_url);
        }

        $meeting->delete();
        return redirect()->route('admin.meetings.index')->with('success', 'Meeting & Event deleted successfully!');
    }
}