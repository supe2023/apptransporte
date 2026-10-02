<?php
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->truncateTables([
            'users',
            'consultas_realizadas'
        ]);

        DB::table('users')->insert([
            'name' => 'admin',            
            'username'=>'admin',
            'password' => Hash::make('@dmin123'),
            'role' => 'admin'
        ]);

        DB::table('users')->insert([
            'name' => 'apictc',            
            'username' => 'test',
            'password' => Hash::make('password'),
            'role' => 'apictc'
        ]);

        DB::table('users')->insert([
            'name' => 'usuario',            
            'username' => 'usuario',
            'password' => Hash::make('usuario'),
            'role' => 'usuario'
        ]);
    }

    public function truncateTables(array $tables)
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        foreach ($tables as $table) {
            DB::table($table)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}
