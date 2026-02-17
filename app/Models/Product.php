<?php

namespace App\Models;

use App\Enums\ProductTypeEnum;
use App\ModelFilters\ProductFilter;
use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, Filterable;

    public function modelFilter()
    {
        return ProductFilter::class;
    }

    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'type',
        'brand',
        'model',
        'capacity',
        'quantity',
    ];

    protected $casts = [
        'type' => ProductTypeEnum::class, // Use Enum casting for strict type checking
        'quantity' => 'integer',
    ];
}
