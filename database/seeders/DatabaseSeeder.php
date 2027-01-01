<?php
namespace Database\Seeders;
use App\Models\{TypeAppartement, TypePaiement, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Pièce', 'Chambre salon'] as $nom) TypeAppartement::firstOrCreate(['nom' => $nom]);
        foreach (['Loyer' => true, 'Électricité' => true, 'Eau' => true, 'Caution' => false] as $nom => $mensuel) {
            TypePaiement::firstOrCreate(['nom' => $nom], ['mensuel' => $mensuel]);
        }
        if (env('PROPRIETAIRE_EMAIL') && env('PROPRIETAIRE_MDP')) {
            User::updateOrCreate(['email' => env('PROPRIETAIRE_EMAIL')],
                ['name' => 'Propriétaire', 'password' => bcrypt(env('PROPRIETAIRE_MDP'))]);
        }
    }
}
