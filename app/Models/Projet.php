<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model {
    protected $fillable = ['client_id', 'titre', 'description', 'budget', 'date_debut', 'date_fin', 'statut', 'priorite'];

    public function client() {
        return $this->belongsTo(Client::class);
    }
    public function taches() {
        return $this->hasMany(Tache::class);
    }
    public function depenses() {
        return $this->hasMany(Depense::class);
    }
    public function devis() {
        return $this->hasMany(Devis::class);
    }
    public function factures() {
        return $this->hasMany(Facture::class);
    }
}