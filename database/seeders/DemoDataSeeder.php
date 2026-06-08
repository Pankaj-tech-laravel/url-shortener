<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $acme = Company::firstOrCreate(['name' => 'Acme Corp']);
        $globex = Company::firstOrCreate(['name' => 'Globex LLC']);

        $acmeAdmin = User::firstOrCreate(
            ['email' => 'admin@acme.test'],
            [
                'name' => 'Acme Admin',
                'password' => Hash::make('password'),
                'role' => 'Admin',
                'company_id' => $acme->id,
                'email_verified_at' => now(),
            ]
        );

        $acmeMember = User::firstOrCreate(
            ['email' => 'member@acme.test'],
            [
                'name' => 'Acme Member',
                'password' => Hash::make('password'),
                'role' => 'Member',
                'company_id' => $acme->id,
                'email_verified_at' => now(),
            ]
        );

        $globexAdmin = User::firstOrCreate(
            ['email' => 'admin@globex.test'],
            [
                'name' => 'Globex Admin',
                'password' => Hash::make('password'),
                'role' => 'Admin',
                'company_id' => $globex->id,
                'email_verified_at' => now(),
            ]
        );

        foreach ([$acmeAdmin,$acmeMember,$globexAdmin] as $u) {
            for ($i=0; $i<2; $i++) {
                ShortUrl::firstOrCreate(
                    ['code' => Str::random(7)],
                    [
                        'long_url' => '[example.com](https://example.com/)'.Str::random(12),
                        'user_id' => $u->id,
                        'company_id' => $u->company_id,
                        'visits' => rand(0,10),
                    ]
                );
            }
        }
    }
}
