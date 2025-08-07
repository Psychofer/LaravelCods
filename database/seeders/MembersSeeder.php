<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;

class MembersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //veritababına sahte veri eklemek için seederlar kullanılır.
        DB::table('members')->insert([
            'name' => Str::random(10),
            'email' => Str::random(10) . '@gmail.com',
            'address' => Str::random(20),
        ]);
    }
}
