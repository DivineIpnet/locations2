<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('type_appartements', function (Blueprint $t) {
            $t->id(); $t->string('nom')->unique(); $t->timestamps();
        });
        Schema::create('appartements', function (Blueprint $t) {
            $t->id(); $t->string('numero')->unique(); $t->string('nom');
            $t->foreignId('type_appartement_id')->constrained();
            $t->unsignedInteger('loyer'); $t->timestamps();
        });
        Schema::create('locataires', function (Blueprint $t) {
            $t->id(); $t->string('nom'); $t->string('telephone')->nullable();
            $t->string('metier')->nullable(); $t->unsignedTinyInteger('mois_caution')->default(0);
            $t->foreignId('appartement_id')->constrained();
            $t->date('date_entree'); $t->date('date_sortie')->nullable(); $t->timestamps();
        });
        Schema::create('type_paiements', function (Blueprint $t) {
            $t->id(); $t->string('nom')->unique(); $t->boolean('mensuel')->default(true); $t->timestamps();
        });
        Schema::create('paiements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('locataire_id')->constrained();
            $t->foreignId('appartement_id')->constrained();
            $t->foreignId('type_paiement_id')->constrained();
            $t->date('mois'); $t->unsignedInteger('montant'); $t->date('date_paiement');
            $t->string('note')->nullable(); $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['paiements', 'type_paiements', 'locataires', 'appartements', 'type_appartements'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
