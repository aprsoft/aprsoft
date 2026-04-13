<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Document;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {

       
        User::factory(5)->create();       

        User::factory()->create([
            'rut' => '111111111', 
            'name' => 'RODRIGO',  
            'apellido_paterno'=>'ROJAS', 
            'apellido_materno'=> 'RUIZ',  
            'email' => 'admin@aprsoft.cl',
        ]);

        
    }
}
