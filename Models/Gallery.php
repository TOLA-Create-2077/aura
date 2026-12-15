<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image_path',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public static function getLocalGalleryImages()
    {
        $localImages = [
            'images/gallery/1.jpg',
            'images/gallery/2.jpg',
            'images/gallery/3.jpg',
            'images/gallery/4.jpg',
            'images/gallery/5.jpg',
            'images/gallery/6.jpg',
            'images/gallery/7.jpg',
            'images/gallery/8.jpg',
            'images/gallery/9.jpg',
            'images/gallery/10.jpg',
            'images/gallery/11.jpg',
            'images/gallery/12.jpg',
        ];

        return collect($localImages)->map(function ($path, $index) {
            $item = new self();
            $item->id = $index + 1;
            $item->image_path = $path;
            $item->name = 'Gallery Image ' . ($index + 1);
            $item->category = (object) ['name' => 'venue'];

            return $item;
        });
    }

    public static function getLocalEventImages()
    {
        $localEvents = [
            'images/event/1.jpg',
            'images/event/2.jpg',
        ];

        return collect($localEvents)->map(function ($path, $index) {
            $item = new self();
            $item->id = 200 + $index;
            $item->image_path = $path;
            $item->name = 'Event Image ' . ($index + 1);
            $item->category = (object) ['name' => 'events'];

            return $item;
        });
    }
}