<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('officers')->countAllResults() !== 0) {
            throw new \RuntimeException('Demo seeding requires an empty officers table.');
        }
        foreach ([['Alex Sample', 'President'], ['Jamie Example', 'Secretary'], ['Taylor Demo', 'Treasurer']] as [$name, $position]) {
            $this->db->table('officers')->insert([
                'name' => $name, 'position' => $position, 'program_year_section' => 'BSIT 3-A',
                'address' => 'Demo campus', 'contact_number' => '00000000000',
                'birthdate' => '2000-01-01', 'email' => strtolower(explode(' ', $name)[0]) . '@example.test',
            ]);
        }
    }
}
