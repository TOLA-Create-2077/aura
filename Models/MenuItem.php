<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    protected $table = 'menu_items';

    // បន្ថែម $fillable ទីនេះដើម្បីអនុញ្ញាតឱ្យ Mass Assignment ដំណើរការ
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'description',
        'image_path',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(MenuItemPrice::class, 'menu_item_id');
    }
}