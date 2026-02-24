<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
{
    $contacts = [
        ['nom' => 'Police Nationale', 'numero' => '17', 'categorie' => 'Sécurité', 'description' => 'Appel d\'urgence police'],
        ['nom' => 'Sapeurs Pompiers', 'numero' => '18', 'categorie' => 'Incendie', 'description' => 'Incendie et secours'],
        ['nom' => 'SAMU', 'numero' => '15', 'categorie' => 'Santé', 'description' => 'Urgences médicales'],
        ['nom' => 'Gendarmerie Nationale', 'numero' => '800 00 20 20', 'categorie' => 'Sécurité', 'description' => 'Numéro vert gendarmerie'],
    ];

    foreach ($contacts as $contact) {
        \App\Models\Contact::create($contact);
    }
}
}
