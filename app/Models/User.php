<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * A row in `users` is a shipment record, identified by its `trackingnumber`.
 * The table keeps the Authenticatable base so the framework's default `web`
 * guard stays resolvable, but the site has no customer accounts: shipments
 * are looked up by tracking number only.
 */
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'country', 'status',
        'trackingnumber', 'sname', 'semail', 'sphone', 'scountry', 'saddress',
        'take_off_point', 'final_destination', 'freight_type', 'shipment_type',
        'description', 'date_shipped', 'expected_delivery', 'location', 'weight',
        'qty', 'cost', 'clearance_cost', 'photo', 'cstatus',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Clearance-fee payments raised against this shipment.
     */
    public function dp()
    {
        return $this->hasMany(Deposit::class, 'user');
    }

    /**
     * Tracking timeline entries for this shipment.
     */
    public function tracks()
    {
        return $this->hasMany(Tp_Transaction::class, 'user');
    }

    /**
     * Limit a query to shipment records (rows that carry a tracking number).
     */
    public function scopeShipments($query)
    {
        return $query->whereNotNull('trackingnumber');
    }

    public static function search($search): \Illuminate\Database\Eloquent\Builder
    {
        return empty($search) ? static::query()
            : static::query()->where('id', 'like', '%' . $search . '%')
            ->orWhere('name', 'like', '%' . $search . '%')
            ->orWhere('trackingnumber', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%');
    }
}
