<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Facture extends Model {
    protected $fillable = ['projet_id', 'client_id', 'numero', 'date', 'montant_total', 'montant_paye', 'statut', 'notes'];

    public function projet() {
        return $this->belongsTo(Projet::class);
    }
    public function client() {
        return $this->belongsTo(Client::class);
    }
    public function lignes() {
        return $this->hasMany(FactureLigne::class);
    }
}