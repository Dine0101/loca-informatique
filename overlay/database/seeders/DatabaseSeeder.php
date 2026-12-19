<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@loc-informatique.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Client Test', 'email' => 'client@loc-informatique.test', 'password' => 'password']);

        $cats = collect([
            ['Ordinateurs portables', 'ordinateurs'],
            ['Tablettes', 'tablettes'],
            ['Écrans', 'ecrans'],
            ['Accessoires', 'accessoires'],
        ])->mapWithKeys(fn ($c) => [$c[1] => Category::create(['name' => $c[0], 'slug' => $c[1]])->id]);

        $items = [
            ['ordinateurs', 'Ordinateur de bureau', 'Portable 15" i7, 16 Go RAM, SSD 512 Go. Idéal bureautique et développement.', 18.00, 8, true],
            ['ordinateurs', 'Ordinateur de bureau pro', 'Portable 14" ultraléger, autonomie 14 h, parfait en déplacement.', 24.00, 5, true],
            ['tablettes', 'Tablette graphique', 'Tablette 12" avec stylet sensible à la pression, pour dessin et annotation.', 15.00, 6, true],
            ['tablettes', 'Tablette 10"', 'Tablette Android 10" 64 Go, idéale pour démonstrations et inventaires.', 9.00, 10, false],
            ['ecrans', 'Écran 27" 4K', 'Dalle IPS 4K, HDMI + USB-C, pied réglable.', 12.00, 7, false],
            ['ecrans', 'Écran 24" Full HD', 'Écran bureautique 24", HDMI et DisplayPort.', 7.00, 12, false],
            ['accessoires', 'Clavier + souris sans fil', 'Combo AZERTY sans fil, batterie longue durée.', 3.00, 20, false],
            ['accessoires', 'Station d\'accueil USB-C', 'Dock 10 en 1 : HDMI, Ethernet, USB, lecteur SD.', 6.00, 9, false],
            ['accessoires', 'Casque visioconférence', 'Casque USB avec micro antibruit.', 4.00, 15, false],
            ['ordinateurs', 'Station de travail', 'Tour 32 Go RAM, GPU dédié, pour montage et calcul.', 35.00, 3, false],
        ];
        foreach ($items as [$cat, $name, $desc, $price, $stock, $pop]) {
            Equipment::create(['category_id' => $cats[$cat], 'name' => $name, 'description' => $desc,
                'price_per_day' => $price, 'stock' => $stock, 'is_popular' => $pop]);
        }
    }
}
