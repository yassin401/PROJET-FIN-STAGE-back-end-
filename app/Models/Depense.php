<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Depense extends Model {
    protected $fillable = ['projet_id', 'description', 'type', 'montant', 'date'];

    public function projet() {
        return $this->belongsTo(Projet::class);
    }
}