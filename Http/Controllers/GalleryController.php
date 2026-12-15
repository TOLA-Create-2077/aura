<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\MeetingEvent;
use App\Models\MenuItem;

class GalleryController extends Controller
{
    public function index()
    {
        // Fetch venues
        $venues = Venue::all()->map(function ($venue) {
            return [
                'image_url' => $venue->image_url,
                'category'  => 'venue',
                'name'      => 'Venue Image'
            ];
        });

        // Fetch meetings & events
        $meetings = MeetingEvent::all()->map(function ($meeting) {
            return [
                'image_url' => $meeting->image_url,
                'category'  => 'events',
                'name'      => 'Meeting & Event'
            ];
        });

        // Fetch menu items
        $menus = MenuItem::all()->map(function ($menu) {
            return [
                'image_url' => $menu->image_url ?? $menu->image_path,
                'category'  => 'menu',
                'name'      => $menu->name ?? 'Menu Item'
            ];
        });

        // Combine all collections
        $galleries = collect()
            ->concat($venues)
            ->concat($meetings)
            ->concat($menus);

        return view('gallery', compact('galleries'));
    }
}