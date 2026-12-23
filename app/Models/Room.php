<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'price',
        'size',
        'water_price',
        'electric_price',
        'wifi',
        'parking',
        'room_type',
        'address',
        'area',
        'latitude',
        'longitude',
        'status',
        'approval_status'
    ];

    protected $casts = [
        'wifi' => 'boolean',
        'parking' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}