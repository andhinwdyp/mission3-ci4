<?php namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        // insert admin
        $db->table('users')->insert([
            'name' => 'Admin Demo',
            'email' => 'admin@example.com',
            'password' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'role' => 'admin',
            'is_active' => 1,
            'created_at' => date('2025-09-16 20:22:00')
        ]);

        // insert student user
        $db->table('users')->insert([
            'name' => 'Student Demo',
            'email' => 'student@example.com',
            'password' => password_hash('Student123!', PASSWORD_DEFAULT),
            'role' => 'student',
            'is_active' => 1,
            'created_at' => date('2025-09-16 20:22:00')
        ]);

        // get inserted student user id
        $userId = $db->insertID();

        // insert into students table (simplified)
        $db->table('students')->insert([
            'user_id' => $userId,
            'nim' => '2025000',
            'full_name' => 'Student Demo',
            'major' => 'Teknik Informatika',
            'created_at' => date('2025-09-16 20:25:00')
        ]);
    }
}