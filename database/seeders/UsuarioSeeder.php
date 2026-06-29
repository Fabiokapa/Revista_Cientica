<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
    
class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@vanguardaacademica.ao',
            'tipo' => 'editor_chefe', // se existir essa coluna na sua tabela
            'ativo' => true,
            'especialidade' => 'Quimica',
            'universidade' => 'ISPM-Benguela',
            'password' => Hash::make('12345678'),
        ]);
    }
}
