<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DevisLigne extends Model {
    protected $fillable = ['devis_id', 'description', 'quantite', 'prix_unitaire', 'total'];

    public function devis() {
        return $this->belongsTo(Devis::class);
    }
}