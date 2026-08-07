<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A clearance-fee payment raised against a shipment. Customers pay without an
 * account, so `user` may be 0 and the shipment is identified by `track_id`.
 */
class Deposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user', 'amount', 'payment_mode', 'status', 'proof', 'track_id',
        'guest_email', 'guest_name'
    ];

    public function duser(){
    	return $this->belongsTo(User::class, 'user');
    }

    /**
     * The shipment this payment clears, matched on tracking number.
     */
    public function shipment(){
    	return $this->belongsTo(User::class, 'track_id', 'trackingnumber');
    }
}
