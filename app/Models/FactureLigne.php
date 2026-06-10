<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class FactureLigne extends Model {

    protected $table = 'factures_lignes';

    protected $fillable = ['facture_id', 'description', 'quantite', 'prix_unitaire', 'total'];

    public function facture() {
        return $this->belongsTo(Facture::class);
    }
}