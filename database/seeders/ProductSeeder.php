<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockAlert;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['PRD-0001', '6111000000014', 'HP Pavilion 15', 'PC portables', 6500, 10, 5],
            ['PRD-0002', '6111000000021', 'Dell Inspiron 15', 'PC portables', 7200, 8, 5],
            ['PRD-0003', '6111000000038', 'Lenovo ThinkPad E14', 'PC portables', 8900, 5, 5],
            ['PRD-0004', '6111000000045', 'Logitech G502', 'Souris', 450, 25, 5],
            ['PRD-0005', '6111000000052', 'Logitech M185', 'Souris', 120, 40, 5],
            ['PRD-0006', '6111000000069', 'Redragon K552', 'Claviers', 390, 15, 5],
            ['PRD-0007', '6111000000076', 'Logitech K120', 'Claviers', 110, 30, 5],
            ['PRD-0008', '6111000000083', 'HyperX Cloud II', 'Casques', 850, 12, 5],
            ['PRD-0009', '6111000000090', 'JBL Quantum 100', 'Casques', 420, 18, 5],
            ['PRD-0010', '6111000000106', 'Samsung 24 pouces', 'Écrans', 1450, 9, 5],
            ['PRD-0011', '6111000000113', 'LG UltraGear 27', 'Écrans', 2800, 6, 5],
            ['PRD-0012', '6111000000120', 'Kingston SSD 480GB', 'SSD', 550, 20, 5],
            ['PRD-0013', '6111000000137', 'Samsung SSD 1TB', 'SSD', 1100, 14, 5],
            ['PRD-0014', '6111000000144', 'Seagate HDD 1TB', 'Disques durs', 650, 11, 5],
            ['PRD-0015', '6111000000151', 'Kingston RAM 8GB', 'Mémoire RAM', 280, 22, 5],
            ['PRD-0016', '6111000000168', 'Corsair RAM 16GB', 'Mémoire RAM', 620, 13, 5],
            ['PRD-0017', '6111000000175', 'TP-Link Archer C6', 'Routeurs et réseaux', 490, 7, 5],
            ['PRD-0018', '6111000000182', 'TP-Link USB WiFi', 'Routeurs et réseaux', 160, 19, 5],
            ['PRD-0019', '6111000000199', 'Canon Pixma TS3440', 'Imprimantes', 850, 4, 5],
            ['PRD-0020', '6111000000205', 'APC Back-UPS 650VA', 'Onduleurs', 950, 6, 5],
        ];

        foreach ($products as [$reference, $barcode, $name, $category, $price, $stock, $minStock]) {
            $product = Product::create([
                'reference' => $reference,
                'barcode' => $barcode,
                'name' => $name,
                'category_id' => Category::where('name', $category)->value('id'),
                'price' => $price,
                'stock' => $stock,
                'min_stock' => $minStock,
                'status' => 'Actif',
            ]);

            if ($product->isLowStock()) {
                StockAlert::createFor($product);
            }
        }
    }
}
