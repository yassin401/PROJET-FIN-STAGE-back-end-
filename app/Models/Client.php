<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Client extends Model {
    protected $fillable = ['nom', 'logo', 'email', 'telephone', 'adresse'];

    public function projets() {
        return $this->hasMany(Projet::class);
    }
}