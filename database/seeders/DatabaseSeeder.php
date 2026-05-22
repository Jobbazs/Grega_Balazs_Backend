<?php

namespace Database\Seeders;

use App\Models\Esemeny;
use App\Models\Kategoria;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);


        Kategoria::create([
            'kategoria_nev' => 'zene',
        ]);
        Kategoria::create([
            'kategoria_nev' => 'tanc',
        ]);

        Esemeny::create([
            'kategoria_id' => '1',
            'esemeny_nev' => 'Beton.Hofi Országos Citromale Találkozó',
            'leiras' => 'Schwarcz Ádám első önálló BudapestPark koncertje',
            'resztvevok' => '10',
            'ar' => '5000',
            'kepUrl' => '',
         ]);
        Esemeny::create([
            'kategoria_id' => '1',
            'esemeny_nev' => 'Sükösdi Tamburás Zenekar',
            'leiras' => 'Kormány alakuló ülésen való előadás',
            'resztvevok' => '199',
            'ar' => '5000',
            'kepUrl' => '',
         ]);
        Esemeny::create([
            'kategoria_id' => '2',
            'esemeny_nev' => 'Legyen tánc',
            'leiras' => 'Kilehessenérdemeslegyenkimenniaparkba',
            'resztvevok' => '1000',
            'ar' => '5000',
            'kepUrl' => '',
         ]);
        Esemeny::create([
            'kategoria_id' => '2',
            'esemeny_nev' => 'Olimpiai BreakDance verseny',
            'leiras' => 'BreakDance szégyenítés az Olimpián',
            'resztvevok' => '50000',
            'ar' => '10000',
            'kepUrl' => '',
         ]);
    }
}
