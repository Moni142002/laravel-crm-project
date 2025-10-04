<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder {
    public function run() {
        Company::create( [
            'name' => 'Test Company 1',
            'email' => 'test1@company.com',
            'website' => 'https://test1.com'
        ] );
        Company::create( [
            'name' => 'Test Company 2',
            'email' => 'test2@company.com',
            'website' => 'https://test2.com'
        ] );
    }
}