<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VisitorsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'John Doe',
                'phone' => '555-0101',
                'purpose' => 'Delivery',
                'vehicle' => 'ABC-123',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Jane Smith',
                'phone' => '555-0202',
                'purpose' => 'Maintenance',
                'vehicle' => '',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('visitors')->insertBatch($data);
    }
}
