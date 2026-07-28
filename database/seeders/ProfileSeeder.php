<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Profile;
use App\Models\User_profile;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * Los permisos se definen con una inicial, 
         * 
         * Los permisos se le asignan a los perfiles, 
         * por lo que todos los usuarios que tengan un perfil asignado, 
         * tendra los permisos de dicho perfil
         * 
         * PERMISOS GENERALES:
         * (C) => Create/Crear
         * (R) => Read/Ver
         * (U) => Update/Actualizar
         * (D) => Delete/Eliminar
         * (A) => All/Todos
         * 
         * (*) => Todos, incluyendo permiso de desarrollador
         * 
         * PERMISOS DE UN JUGADOR DE BINGO
         * (P) => Play/Jugar
         * 
         * Cada perfil puede tener 1 o varios permisos concatenados con el caracter (:)         
         */

        foreach( 
            [ 
                [ 'name' => 'Buyer', 'email' => 'client2024@web.co', 'profile' => 'Buyer', 'permissions' => 'W'], 
                [ 'name' => 'Admin', 'email' => 'admin2024@ecommerce.co', 'profile' => 'Administrador', 'permissions' => 'A'],
                [ 'name' => 'System', 'email' => 'system2024@web.co', 'profile' => 'System', 'permissions' => '*'],
            ] as $data ){

                Profile::create([ "name" => $data['profile'], "permissions" => $data['permissions'] ]);

                $profile = Profile::select('profile_id')->where('name',$data['profile'])->first();
                $user = User::select('user_id')->where('email',$data['email'])->first();

                if(!empty($profile) && !empty($user))
                    User_profile::create([ "profile_id" => $profile->profile_id, "user_id" => $user->user_id ]);
            
        }

    }
}
