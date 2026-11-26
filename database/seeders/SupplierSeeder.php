<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['TechDistrib', 'PC portables, écrans', 25],
            ['ElectroPro', 'Souris, claviers', 40],
            ['AccessInfo', 'Casques, accessoires', 18],
            ['MicroTech Solutions', 'Processeurs, cartes mères, RAM', 32],
            ['Digital World', 'PC portables, ordinateurs de bureau', 21],
            ['InfoPlus Distribution', 'SSD, disques durs, clés USB', 28],
            ['PrintPro', 'Imprimantes, scanners', 15],
            ['NetConnect', 'Routeurs, câbles réseau, adaptateurs', 19],
            ['GamerTech', 'Cartes graphiques, boîtiers PC', 24],
            ['PowerSupply Maroc', 'Alimentations, onduleurs', 12],
            ['ScreenWorld', 'Écrans, supports d\'écran', 16],
            ['StoragePro', 'SSD, disques durs externes', 22],
            ['OfficeTech', 'Claviers, souris, casques', 30],
            ['Hardware Center', 'Cartes mères, processeurs, RAM', 27],
            ['CableTech', 'Câbles HDMI, USB, adaptateurs', 14],
        ];

        foreach ($suppliers as [$name, $products, $count]) {
            Supplier::create([
                'name' => $name,
                'products' => $products,
                'products_count' => $count,
            ]);
        }
    }
}
