<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model {
    protected $table = 'entreprise';
    protected $fillable = ['nom', 'logo', 'adresse', 'email', 'telephone'];
}