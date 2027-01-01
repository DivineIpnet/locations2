<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $guarded = [];
    protected $casts = ["mois" => "date", "date_paiement" => "date"];
    public function locataire() { return $this->belongsTo(Locataire::class); }
    public function appartement() { return $this->belongsTo(Appartement::class); }
    public function type() { return $this->belongsTo(TypePaiement::class, "type_paiement_id"); }
}
