<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingEvent extends Model
{
    protected $table = 'meetings_events';
    protected $fillable = ['image_url'];
    
    public $timestamps = false; // 🟢 Add this line here
}