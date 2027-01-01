<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Locataire extends Model
{
    protected $guarded = [];
    protected $casts = ["date_entree" => "date", "date_sortie" => "date"];
    public function appartement() { return $this->belongsTo(Appartement::class); }
}
