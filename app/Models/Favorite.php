<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['user_id', 'room_id'];
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}