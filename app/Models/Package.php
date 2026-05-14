<?php

namespace App\Models;

use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected static function newFactory(): PackageFactory
    {
        return PackageFactory::new();
    }

    protected $fillable = ['name', 'duration', 'price', 'description', 'is_active'];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function getDurationInMinutes(): int
    {
        $map = [
            '1 Hour'  => 60,
            '3 Hours' => 180,
            '5 Hours' => 300,
            '1 Day'   => 1440,
            '3 Days'  => 4320,
            '1 Week'  => 10080,
            '2 Weeks' => 20160,
            '1 Month' => 43200,
        ];

        return $map[$this->duration] ?? 60;
    }
}
