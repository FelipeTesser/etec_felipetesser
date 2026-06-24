<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AcademicRecord;
use Illuminate\Support\Facades\Hash;

class FelipeUserSeeder extends Seeder
{
    public function run(): void
    {
        // Criando o usuário do Felipe com uma senha padrão
        $user = User::create([
            'name' => 'Felipe Oliveira',
            'email' => 'felipe.oliveira@etec.sp.gov.br',
            'password' => Hash::make('senha123'),
        ]);

        // Dados acadêmicos exclusivos do Felipe (Administração, notas e faltas específicas)
        AcademicRecord::create([
            'user_id' => '$user->id',
            'curso' => 'Técnico em Administração',
            'modulo' => '3º Módulo',
            'mencao_geral' => 'B', // Diferente do seu rendimento
            'total_faltas' => 4,   // Faltas fictícias do Felipe
            'status_matricula' => 'Matriculado - Regular',
        ]);
    }
}