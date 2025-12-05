<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Material extends Model
{
    //
    use HasFactory;
    protected $table = 'materials';
    protected $fillable = [
        'name',
        'type',
        'price',
        'unit',
        'stock',
        'supplier_id',
        'category_id'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }   
}
