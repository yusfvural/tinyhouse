<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'tiny_house_id',
        'user_id',
        'check_in',
        'check_out',
        'total_price',
        'status',
        'payment_status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the tiny house for the reservation.
     */
    public function tinyHouse()
    {
        return $this->belongsTo(TinyHouse::class);
    }

    /**
     * Get the user that made the reservation.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the review for the reservation.
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Get the payments for the reservation.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
