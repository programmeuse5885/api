<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    //
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = [
        'name',
        'description'
    ];

    public function materials()
    {
        return $this->hasMany(Material::class); // Establishes a one-to-many relationship with the Material model
    }
}
