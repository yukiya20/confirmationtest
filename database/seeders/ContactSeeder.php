<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 35; $i++) {
            Contact::create([
                'category_id' => rand(1, 5),
                'first_name'  => '太郎' . $i,
                'last_name'   => '山田',
                'gender'      => rand(1, 3),
                'email'       => "test{$i}@example.com",
                'tel'         => "090" . rand(10000000, 99999999),
                'address'     => '東京都渋谷区1-2-' . $i,
                'building'    => 'コーポ' . $i,
                'detail'      => "これはテストデータです（No.{$i}）",
            ]);
        }
    }
}
