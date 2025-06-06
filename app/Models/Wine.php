<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wine extends Model
{
    use HasFactory;

    protected $table = 'wines';
    protected $primaryKey = 'WineId';
    public $timestamps = true;

    protected $fillable = [
        'Name',
        'Year',
        'Quantity',
        'Winery',
        'Grape',
        'Price',
        'Shop',
        'Qualification',
        'Kind',
        'Type',
        'Size',
        'ShelfLifeStart',
        'ShelfLifeEnd',
        'Region',
        'Country',
        'Storage',
        'Comment'
    ];

    protected $casts = [
        'Year' => 'integer',
        'Quantity' => 'integer',
        'Price' => 'decimal:2',
        'ShelfLifeStart' => 'date',
        'ShelfLifeEnd' => 'date',
    ];
} 