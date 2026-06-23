<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TinyHouseImage extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tiny_house_images';

    /**
     * Indicates if the model should be timestamped.
     *
     * We only have created_at, not updated_at.
     */
    public const UPDATED_AT = null;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tiny_house_id',
        'image_path',
        'is_primary',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_primary' => 'boolean',
    ];

    /**
     * Get the tiny house that owns the image.
     */
    public function tinyHouse()
    {
        return $this->belongsTo(TinyHouse::class);
    }
}
