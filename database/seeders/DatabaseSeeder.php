<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessWebRecord;
use App\Models\BusinessWebParty;
use App\Models\BusinessWebCash;
use App\Models\BusinessWebCrew;
use App\Models\BusinessWebSupply;
use App\Models\BusinessWebDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Silverwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000972',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-web.test'],
            [
                'name' => 'Mateo Costa Silverwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000009721',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-web.test'],
            [
                'name' => 'Sofia Almeida Silverwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000009722',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverwest',
            'legal_name' => 'Silverwest Business Web',
            'tagline' => 'Business Web in Austin',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '1072 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000972',
            'company_email' => 'hello@business-web.test',
            'whatsapp' => '100000972',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'SILV-0972',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessWebRecord::query()->updateOrCreate(
            ['job_title' => 'Business Web record 1 · Mateo Costa Silverwest · Silverwest'],
            [
                'job_title' => 'Business Web record 1 · Mateo Costa Silverwest · Silverwest',
                'booked_for' => '2026-12-01 08:15:00',
                'due_on' => '2026-12-01',
                'owner_name' => 'Mateo Costa Silverwest',
                'channel_name' => 'Mateo Costa Silverwest',
                'quantity_count' => 74
            ]
        );
        BusinessWebRecord::query()->updateOrCreate(
            ['job_title' => 'Business Web record 2 · Sofia Almeida Silverwest · Silverwest'],
            [
                'job_title' => 'Business Web record 2 · Sofia Almeida Silverwest · Silverwest',
                'booked_for' => '2026-12-02 09:15:00',
                'due_on' => '2026-12-02',
                'owner_name' => 'Sofia Almeida Silverwest',
                'channel_name' => 'Sofia Almeida Silverwest',
                'quantity_count' => 79
            ]
        );
        BusinessWebRecord::query()->updateOrCreate(
            ['job_title' => 'Business Web record 3 · Camila Costa Silverwest · Silverwest'],
            [
                'job_title' => 'Business Web record 3 · Camila Costa Silverwest · Silverwest',
                'booked_for' => '2026-12-03 10:15:00',
                'due_on' => '2026-12-03',
                'owner_name' => 'Camila Costa Silverwest',
                'channel_name' => 'Camila Costa Silverwest',
                'quantity_count' => 84
            ]
        );
        BusinessWebRecord::query()->updateOrCreate(
            ['job_title' => 'Business Web record 4 · Andre Almeida Silverwest · Silverwest'],
            [
                'job_title' => 'Business Web record 4 · Andre Almeida Silverwest · Silverwest',
                'booked_for' => '2026-12-04 11:15:00',
                'due_on' => '2026-12-04',
                'owner_name' => 'Andre Almeida Silverwest',
                'channel_name' => 'Andre Almeida Silverwest',
                'quantity_count' => 89
            ]
        );
        BusinessWebParty::query()->updateOrCreate(
            ['account_name' => 'Business Web party 1 · Lucia Costa Silverwest · Silverwest'],
            [
                'account_name' => 'Business Web party 1 · Lucia Costa Silverwest · Silverwest',
                'phone_no' => 'Austin Phone 1',
                'city_name' => 'Lucia Costa Silverwest',
                'location_name' => 'Lucia Costa Silverwest',
                'handler_name' => 'Lucia Costa Silverwest',
                'external_ref' => 'Austin External reference 1'
            ]
        );
        BusinessWebParty::query()->updateOrCreate(
            ['account_name' => 'Business Web party 2 · Diego Almeida Silverwest · Silverwest'],
            [
                'account_name' => 'Business Web party 2 · Diego Almeida Silverwest · Silverwest',
                'phone_no' => 'Austin Phone 2',
                'city_name' => 'Diego Almeida Silverwest',
                'location_name' => 'Diego Almeida Silverwest',
                'handler_name' => 'Diego Almeida Silverwest',
                'external_ref' => 'Austin External reference 2'
            ]
        );
        BusinessWebParty::query()->updateOrCreate(
            ['account_name' => 'Business Web party 3 · Valentina Costa Silverwest · Silverwest'],
            [
                'account_name' => 'Business Web party 3 · Valentina Costa Silverwest · Silverwest',
                'phone_no' => 'Austin Phone 3',
                'city_name' => 'Valentina Costa Silverwest',
                'location_name' => 'Valentina Costa Silverwest',
                'handler_name' => 'Valentina Costa Silverwest',
                'external_ref' => 'Austin External reference 3'
            ]
        );
        BusinessWebParty::query()->updateOrCreate(
            ['account_name' => 'Business Web party 4 · Noah Almeida Silverwest · Silverwest'],
            [
                'account_name' => 'Business Web party 4 · Noah Almeida Silverwest · Silverwest',
                'phone_no' => 'Austin Phone 4',
                'city_name' => 'Noah Almeida Silverwest',
                'location_name' => 'Noah Almeida Silverwest',
                'handler_name' => 'Noah Almeida Silverwest',
                'external_ref' => 'Austin External reference 4'
            ]
        );
        BusinessWebCash::query()->updateOrCreate(
            ['money_title' => 'Business Web cash 1 · Isabella Costa Silverwest · Silverwest'],
            [
                'money_title' => 'Business Web cash 1 · Isabella Costa Silverwest · Silverwest',
                'payer_name' => 'Isabella Costa Silverwest',
                'tax_amount' => 4130.00,
                'money_state' => 'draft',
                'late_fee' => 4130.00,
                'approved_flag' => true
            ]
        );
        BusinessWebCash::query()->updateOrCreate(
            ['money_title' => 'Business Web cash 2 · Leo Almeida Silverwest · Silverwest'],
            [
                'money_title' => 'Business Web cash 2 · Leo Almeida Silverwest · Silverwest',
                'payer_name' => 'Leo Almeida Silverwest',
                'tax_amount' => 4154.00,
                'money_state' => 'sent',
                'late_fee' => 4154.00,
                'approved_flag' => false
            ]
        );
        BusinessWebCash::query()->updateOrCreate(
            ['money_title' => 'Business Web cash 3 · Maya Costa Silverwest · Silverwest'],
            [
                'money_title' => 'Business Web cash 3 · Maya Costa Silverwest · Silverwest',
                'payer_name' => 'Maya Costa Silverwest',
                'tax_amount' => 4178.00,
                'money_state' => 'partial',
                'late_fee' => 4178.00,
                'approved_flag' => true
            ]
        );
        BusinessWebCash::query()->updateOrCreate(
            ['money_title' => 'Business Web cash 4 · Owen Almeida Silverwest · Silverwest'],
            [
                'money_title' => 'Business Web cash 4 · Owen Almeida Silverwest · Silverwest',
                'payer_name' => 'Owen Almeida Silverwest',
                'tax_amount' => 4202.00,
                'money_state' => 'paid',
                'late_fee' => 4202.00,
                'approved_flag' => false
            ]
        );
        BusinessWebCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Web crew 1 · Mateo Costa Silverwest · Silverwest'],
            [
                'crew_name' => 'Business Web crew 1 · Mateo Costa Silverwest · Silverwest',
                'role_title' => 'Austin Role title 1',
                'active_crew' => true,
                'station_name' => 'Mateo Costa Silverwest',
                'review_on' => '2026-12-01',
                'emergency_name' => 'Mateo Costa Silverwest'
            ]
        );
        BusinessWebCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Web crew 2 · Sofia Almeida Silverwest · Silverwest'],
            [
                'crew_name' => 'Business Web crew 2 · Sofia Almeida Silverwest · Silverwest',
                'role_title' => 'Austin Role title 2',
                'active_crew' => false,
                'station_name' => 'Sofia Almeida Silverwest',
                'review_on' => '2026-12-02',
                'emergency_name' => 'Sofia Almeida Silverwest'
            ]
        );
        BusinessWebCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Web crew 3 · Camila Costa Silverwest · Silverwest'],
            [
                'crew_name' => 'Business Web crew 3 · Camila Costa Silverwest · Silverwest',
                'role_title' => 'Austin Role title 3',
                'active_crew' => true,
                'station_name' => 'Camila Costa Silverwest',
                'review_on' => '2026-12-03',
                'emergency_name' => 'Camila Costa Silverwest'
            ]
        );
        BusinessWebCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Web crew 4 · Andre Almeida Silverwest · Silverwest'],
            [
                'crew_name' => 'Business Web crew 4 · Andre Almeida Silverwest · Silverwest',
                'role_title' => 'Austin Role title 4',
                'active_crew' => false,
                'station_name' => 'Andre Almeida Silverwest',
                'review_on' => '2026-12-04',
                'emergency_name' => 'Andre Almeida Silverwest'
            ]
        );
        BusinessWebSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Web supply 1 · Lucia Costa Silverwest · Silverwest'],
            [
                'supplier_name' => 'Business Web supply 1 · Lucia Costa Silverwest · Silverwest',
                'sku_code' => 'Austin Supplier SKU 1',
                'pack_qty' => 74,
                'last_cost' => 4152.00,
                'next_delivery' => '2026-12-01',
                'quality_ok' => true
            ]
        );
        BusinessWebSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Web supply 2 · Diego Almeida Silverwest · Silverwest'],
            [
                'supplier_name' => 'Business Web supply 2 · Diego Almeida Silverwest · Silverwest',
                'sku_code' => 'Austin Supplier SKU 2',
                'pack_qty' => 79,
                'last_cost' => 4176.00,
                'next_delivery' => '2026-12-02',
                'quality_ok' => false
            ]
        );
        BusinessWebSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Web supply 3 · Valentina Costa Silverwest · Silverwest'],
            [
                'supplier_name' => 'Business Web supply 3 · Valentina Costa Silverwest · Silverwest',
                'sku_code' => 'Austin Supplier SKU 3',
                'pack_qty' => 84,
                'last_cost' => 4200.00,
                'next_delivery' => '2026-12-03',
                'quality_ok' => true
            ]
        );
        BusinessWebSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Web supply 4 · Noah Almeida Silverwest · Silverwest'],
            [
                'supplier_name' => 'Business Web supply 4 · Noah Almeida Silverwest · Silverwest',
                'sku_code' => 'Austin Supplier SKU 4',
                'pack_qty' => 89,
                'last_cost' => 4224.00,
                'next_delivery' => '2026-12-04',
                'quality_ok' => false
            ]
        );
        BusinessWebDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Web diary 1 · Isabella Costa Silverwest · Silverwest'],
            [
                'entry_title' => 'Business Web diary 1 · Isabella Costa Silverwest · Silverwest',
                'happened_at' => '2026-12-01 08:15:00',
                'owner_name' => 'Isabella Costa Silverwest',
                'entry_body' => 'Business Web diary 1 · Isabella Costa Silverwest · Silverwest is a local business row for Silverwest in Austin, United States. The amount on this row is 4163.00 USD. It belongs on the Diary · Silverwest book and is not reused by another application.',
                'witness_name' => 'Isabella Costa Silverwest',
                'cost_impact' => 4163.00
            ]
        );
        BusinessWebDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Web diary 2 · Leo Almeida Silverwest · Silverwest'],
            [
                'entry_title' => 'Business Web diary 2 · Leo Almeida Silverwest · Silverwest',
                'happened_at' => '2026-12-02 09:15:00',
                'owner_name' => 'Leo Almeida Silverwest',
                'entry_body' => 'Business Web diary 2 · Leo Almeida Silverwest · Silverwest is a local business row for Silverwest in Austin, United States. The amount on this row is 4187.00 USD. It belongs on the Diary · Silverwest book and is not reused by another application.',
                'witness_name' => 'Leo Almeida Silverwest',
                'cost_impact' => 4187.00
            ]
        );
        BusinessWebDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Web diary 3 · Maya Costa Silverwest · Silverwest'],
            [
                'entry_title' => 'Business Web diary 3 · Maya Costa Silverwest · Silverwest',
                'happened_at' => '2026-12-03 10:15:00',
                'owner_name' => 'Maya Costa Silverwest',
                'entry_body' => 'Business Web diary 3 · Maya Costa Silverwest · Silverwest is a local business row for Silverwest in Austin, United States. The amount on this row is 4211.00 USD. It belongs on the Diary · Silverwest book and is not reused by another application.',
                'witness_name' => 'Maya Costa Silverwest',
                'cost_impact' => 4211.00
            ]
        );
        BusinessWebDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Web diary 4 · Owen Almeida Silverwest · Silverwest'],
            [
                'entry_title' => 'Business Web diary 4 · Owen Almeida Silverwest · Silverwest',
                'happened_at' => '2026-12-04 11:15:00',
                'owner_name' => 'Owen Almeida Silverwest',
                'entry_body' => 'Business Web diary 4 · Owen Almeida Silverwest · Silverwest is a local business row for Silverwest in Austin, United States. The amount on this row is 4235.00 USD. It belongs on the Diary · Silverwest book and is not reused by another application.',
                'witness_name' => 'Owen Almeida Silverwest',
                'cost_impact' => 4235.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-web-open'],
            [
                'title' => 'How Silverwest opens Business Web',
                'excerpt' => 'Business Web at Silverwest is how a Austin desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Silverwest in Austin runs Business Web from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-web-monday'],
            [
                'title' => 'Business Web Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Web, then Money · Silverwest, then Diary · Silverwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
