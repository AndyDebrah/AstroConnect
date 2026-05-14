<?php

namespace App\Models;

use Database\Factories\PurchaseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected static function newFactory(): PurchaseFactory
    {
        return PurchaseFactory::new();
    }

    protected $fillable = [
        'user_id', 'package_id', 'amount', 'status',
        'payment_method', 'transaction_id', 'expires_at',
    ];

    protected $casts = [
        'amount'     => 'decimal:2',
        'expires_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'completed' && $this->expires_at > now();
    }
}
