<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peticione extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'destinatario',
        'firmantes',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Usuarios que han firmado la petición (N-M a través de peticione_user)
    public function firmas()
    {
        return $this->belongsToMany(User::class, 'peticione_user')->withTimestamps();
    }

    // Igual que firmas(); se deja porque ya se usaba en la vista show
    public function firmantes()
    {
        return $this->belongsToMany(User::class, 'peticione_user')->withTimestamps();
    }

    // Imágenes de la petición
    public function files()
    {
        return $this->hasMany(File::class);
    }
}
