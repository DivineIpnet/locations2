<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Appartement extends Model
{
    protected $guarded = [];
    public function type() { return $this->belongsTo(TypeAppartement::class, "type_appartement_id"); }
}
