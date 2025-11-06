<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VilleSeeder extends Seeder
{
    public function run(): void
    {
        // Supprime les lignes existantes sans casser les contraintes FK
        DB::table('villes')->delete();
        DB::statement('ALTER TABLE villes AUTO_INCREMENT = 1;');

        $villes = [
            'Montréal',
            'Québec',
            'Laval',
            'Gatineau',
            'Longueuil',
            'Sherbrooke',
            'Saguenay',
            'Lévis',
            'Trois-Rivières',
            'Terrebonne',
            'Saint-Jean-sur-Richelieu',
            'Repentigny',
            'Brossard',
            'Drummondville',
            'Saint-Jérôme',
        ];

        foreach ($villes as $ville) {
            DB::table('villes')->insert([
                'nom' => $ville,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
