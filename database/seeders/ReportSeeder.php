<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Str;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('pt_BR');

        // Define limites aproximados de São Paulo
        $minLat = -23.75;
        $maxLat = -23.45;
        $minLng = -46.85;
        $maxLng = -46.45;

        // Pega um usuário qualquer (ou ajusta conforme sua lógica)
        $userId = User::inRandomOrder()->value('id') ?? 1;

        for ($i = 0; $i < 200; $i++) {
            Report::create([
                'titulo' => $faker->sentence(3),
                'descricao' => $faker->paragraph(2),
                'cep' => $faker->postcode,
                'logradouro' => $faker->streetName,
                'bairro' => $faker->citySuffix,
                'localidade' => 'São Paulo',
                'referencia' => $faker->streetAddress,
                'imagem' => '/public/assets/img/logo.png',
                'status' => $faker->randomElement(['pendente', 'em-andamento', 'concluido']),
                'latitude' => $faker->randomFloat(6, $minLat, $maxLat),
                'longitude' => $faker->randomFloat(6, $minLng, $maxLng),
                'user_id' => $userId,
            ]);
        }
    }
}
