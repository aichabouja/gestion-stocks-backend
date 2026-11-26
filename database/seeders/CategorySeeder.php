<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'PC portables',
            'Ordinateurs de bureau',
            'Écrans',
            'Claviers',
            'Souris',
            'Casques',
            'Imprimantes',
            'Scanners',
            'Disques durs',
            'SSD',
            'Clés USB',
            'Cartes graphiques',
            'Mémoire RAM',
            'Processeurs',
            'Cartes mères',
            'Alimentations',
            'Boîtiers PC',
            'Câbles et adaptateurs',
            'Routeurs et réseaux',
            'Onduleurs',
        ];

        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
