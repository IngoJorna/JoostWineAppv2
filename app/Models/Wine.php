<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wine extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'wines';
    protected $primaryKey = 'WineId';

    protected $fillable = [
        'Name',
        'Year',
        'Quantity',
        'Kind',
        'Winery',
        'Grape',
        'Price',
        'Shop',
        'Qualification',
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