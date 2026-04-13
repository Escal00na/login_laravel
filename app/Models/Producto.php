<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Categoria;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock', 'categoria_id', 'imagen'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
    
  public function scopeSearch($query, $term)
    {
        return $query->where('nombre', 'LIKE', '%' . $term . '%')
                     ->orWhere('descripcion', 'LIKE', '%' . $term . '%');
    }
}