<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageReportRecord;
use App\Models\GarageReportParty;
use App\Models\GarageReportCash;
use App\Models\GarageReportCrew;
use App\Models\GarageReportSupply;
use App\Models\GarageReportDiary;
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
                'name' => 'Sableloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5500000745',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-report.test'],
            [
                'name' => 'Mateo Duarte Sableloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+55000007451',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-report.test'],
            [
                'name' => 'Sofia Cunha Sableloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+55000007452',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sableloft',
            'legal_name' => 'Sableloft Garage Report',
            'tagline' => 'Garage Report in Sao Paulo',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Brazil',
            'city' => 'Sao Paulo',
            'currency' => 'BRL',
            'address' => '845 Avenida Paulista, Sao Paulo, Brazil',
            'timezone' => 'America/Sao_Paulo',
            'locale' => 'pt_BR',
            'company_phone' => '+5500000745',
            'company_email' => 'hello@garage-report.test',
            'whatsapp' => '5500000745',
            'service_area' => 'Sao Paulo, Brazil',
            'tax_name' => 'ICMS',
            'tax_rate' => '18',
            'invoice_prefix' => 'SABL-0745',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageReportRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Report record 1 · Mateo Duarte Sableloft · Sableloft'],
            [
                'job_card' => 'Garage Report record 1 · Mateo Duarte Sableloft · Sableloft',
                'plate_no' => 'Sao Paulo Plate 1',
                'due_on' => '2026-12-17',
                'priority_band' => 'low',
                'tax_amount' => 4595.00,
                'approved_flag' => true
            ]
        );
        GarageReportRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Report record 2 · Sofia Cunha Sableloft · Sableloft'],
            [
                'job_card' => 'Garage Report record 2 · Sofia Cunha Sableloft · Sableloft',
                'plate_no' => 'Sao Paulo Plate 2',
                'due_on' => '2026-12-18',
                'priority_band' => 'normal',
                'tax_amount' => 4619.00,
                'approved_flag' => false
            ]
        );
        GarageReportRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Report record 3 · Camila Duarte Sableloft · Sableloft'],
            [
                'job_card' => 'Garage Report record 3 · Camila Duarte Sableloft · Sableloft',
                'plate_no' => 'Sao Paulo Plate 3',
                'due_on' => '2026-12-19',
                'priority_band' => 'high',
                'tax_amount' => 4643.00,
                'approved_flag' => true
            ]
        );
        GarageReportRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Report record 4 · Andre Cunha Sableloft · Sableloft'],
            [
                'job_card' => 'Garage Report record 4 · Andre Cunha Sableloft · Sableloft',
                'plate_no' => 'Sao Paulo Plate 4',
                'due_on' => '2026-12-20',
                'priority_band' => 'urgent',
                'tax_amount' => 4667.00,
                'approved_flag' => false
            ]
        );
        GarageReportParty::query()->updateOrCreate(
            ['account_name' => 'Garage Report party 1 · Lucia Duarte Sableloft · Sableloft'],
            [
                'account_name' => 'Garage Report party 1 · Lucia Duarte Sableloft · Sableloft',
                'contact_name' => 'Lucia Duarte Sableloft',
                'due_on' => '2026-12-17',
                'location_name' => 'Lucia Duarte Sableloft',
                'money_amount' => 4606.00,
                'window_start' => '2026-12-17 08:15:00'
            ]
        );
        GarageReportParty::query()->updateOrCreate(
            ['account_name' => 'Garage Report party 2 · Diego Cunha Sableloft · Sableloft'],
            [
                'account_name' => 'Garage Report party 2 · Diego Cunha Sableloft · Sableloft',
                'contact_name' => 'Diego Cunha Sableloft',
                'due_on' => '2026-12-18',
                'location_name' => 'Diego Cunha Sableloft',
                'money_amount' => 4630.00,
                'window_start' => '2026-12-18 09:15:00'
            ]
        );
        GarageReportParty::query()->updateOrCreate(
            ['account_name' => 'Garage Report party 3 · Valentina Duarte Sableloft · Sableloft'],
            [
                'account_name' => 'Garage Report party 3 · Valentina Duarte Sableloft · Sableloft',
                'contact_name' => 'Valentina Duarte Sableloft',
                'due_on' => '2026-12-19',
                'location_name' => 'Valentina Duarte Sableloft',
                'money_amount' => 4654.00,
                'window_start' => '2026-12-19 10:15:00'
            ]
        );
        GarageReportParty::query()->updateOrCreate(
            ['account_name' => 'Garage Report party 4 · Noah Cunha Sableloft · Sableloft'],
            [
                'account_name' => 'Garage Report party 4 · Noah Cunha Sableloft · Sableloft',
                'contact_name' => 'Noah Cunha Sableloft',
                'due_on' => '2026-12-20',
                'location_name' => 'Noah Cunha Sableloft',
                'money_amount' => 4678.00,
                'window_start' => '2026-12-20 11:15:00'
            ]
        );
        GarageReportCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Report cash 1 · Isabella Duarte Sableloft · Sableloft'],
            [
                'payer_name' => 'Garage Report cash 1 · Isabella Duarte Sableloft · Sableloft',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-17',
                'late_fee' => 4617.00,
                'money_note' => 'Garage Report cash 1 · Isabella Duarte Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4617.00 BRL. It belongs on the Money · Sableloft book and is not reused by another application.'
            ]
        );
        GarageReportCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Report cash 2 · Leo Cunha Sableloft · Sableloft'],
            [
                'payer_name' => 'Garage Report cash 2 · Leo Cunha Sableloft · Sableloft',
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-18',
                'late_fee' => 4641.00,
                'money_note' => 'Garage Report cash 2 · Leo Cunha Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4641.00 BRL. It belongs on the Money · Sableloft book and is not reused by another application.'
            ]
        );
        GarageReportCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Report cash 3 · Maya Duarte Sableloft · Sableloft'],
            [
                'payer_name' => 'Garage Report cash 3 · Maya Duarte Sableloft · Sableloft',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-19',
                'late_fee' => 4665.00,
                'money_note' => 'Garage Report cash 3 · Maya Duarte Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4665.00 BRL. It belongs on the Money · Sableloft book and is not reused by another application.'
            ]
        );
        GarageReportCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Report cash 4 · Owen Cunha Sableloft · Sableloft'],
            [
                'payer_name' => 'Garage Report cash 4 · Owen Cunha Sableloft · Sableloft',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-20',
                'late_fee' => 4689.00,
                'money_note' => 'Garage Report cash 4 · Owen Cunha Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4689.00 BRL. It belongs on the Money · Sableloft book and is not reused by another application.'
            ]
        );
        GarageReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Report crew 1 · Mateo Duarte Sableloft · Sableloft'],
            [
                'phone_no' => 'Garage Report crew 1 · Mateo Duarte Sableloft · Sableloft',
                'hired_on' => '2026-12-17',
                'skill_name' => 'Mateo Duarte Sableloft',
                'emergency_name' => 'Mateo Duarte Sableloft',
                'shift_name' => 'open',
                'hourly_rate' => 4628.00
            ]
        );
        GarageReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Report crew 2 · Sofia Cunha Sableloft · Sableloft'],
            [
                'phone_no' => 'Garage Report crew 2 · Sofia Cunha Sableloft · Sableloft',
                'hired_on' => '2026-12-18',
                'skill_name' => 'Sofia Cunha Sableloft',
                'emergency_name' => 'Sofia Cunha Sableloft',
                'shift_name' => 'mid',
                'hourly_rate' => 4652.00
            ]
        );
        GarageReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Report crew 3 · Camila Duarte Sableloft · Sableloft'],
            [
                'phone_no' => 'Garage Report crew 3 · Camila Duarte Sableloft · Sableloft',
                'hired_on' => '2026-12-19',
                'skill_name' => 'Camila Duarte Sableloft',
                'emergency_name' => 'Camila Duarte Sableloft',
                'shift_name' => 'close',
                'hourly_rate' => 4676.00
            ]
        );
        GarageReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Report crew 4 · Andre Cunha Sableloft · Sableloft'],
            [
                'phone_no' => 'Garage Report crew 4 · Andre Cunha Sableloft · Sableloft',
                'hired_on' => '2026-12-20',
                'skill_name' => 'Andre Cunha Sableloft',
                'emergency_name' => 'Andre Cunha Sableloft',
                'shift_name' => 'night',
                'hourly_rate' => 4700.00
            ]
        );
        GarageReportSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Report supply 1 · Lucia Duarte Sableloft · Sableloft'],
            [
                'sku_code' => 'Garage Report supply 1 · Lucia Duarte Sableloft · Sableloft',
                'pack_qty' => 27,
                'last_cost' => 4639.00,
                'quality_ok' => true,
                'supply_note' => 'Garage Report supply 1 · Lucia Duarte Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4639.00 BRL. It belongs on the Suppliers · Garage Report book and is not reused by another application.',
                'currency_code' => 'Sao Paulo Currency 1'
            ]
        );
        GarageReportSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Report supply 2 · Diego Cunha Sableloft · Sableloft'],
            [
                'sku_code' => 'Garage Report supply 2 · Diego Cunha Sableloft · Sableloft',
                'pack_qty' => 32,
                'last_cost' => 4663.00,
                'quality_ok' => false,
                'supply_note' => 'Garage Report supply 2 · Diego Cunha Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4663.00 BRL. It belongs on the Suppliers · Garage Report book and is not reused by another application.',
                'currency_code' => 'Sao Paulo Currency 2'
            ]
        );
        GarageReportSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Report supply 3 · Valentina Duarte Sableloft · Sableloft'],
            [
                'sku_code' => 'Garage Report supply 3 · Valentina Duarte Sableloft · Sableloft',
                'pack_qty' => 37,
                'last_cost' => 4687.00,
                'quality_ok' => true,
                'supply_note' => 'Garage Report supply 3 · Valentina Duarte Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4687.00 BRL. It belongs on the Suppliers · Garage Report book and is not reused by another application.',
                'currency_code' => 'Sao Paulo Currency 3'
            ]
        );
        GarageReportSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Report supply 4 · Noah Cunha Sableloft · Sableloft'],
            [
                'sku_code' => 'Garage Report supply 4 · Noah Cunha Sableloft · Sableloft',
                'pack_qty' => 42,
                'last_cost' => 4711.00,
                'quality_ok' => false,
                'supply_note' => 'Garage Report supply 4 · Noah Cunha Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4711.00 BRL. It belongs on the Suppliers · Garage Report book and is not reused by another application.',
                'currency_code' => 'Sao Paulo Currency 4'
            ]
        );
        GarageReportDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Report diary 1 · Isabella Duarte Sableloft · Sableloft'],
            [
                'owner_name' => 'Garage Report diary 1 · Isabella Duarte Sableloft · Sableloft',
                'closed_flag' => true,
                'entry_body' => 'Garage Report diary 1 · Isabella Duarte Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4650.00 BRL. It belongs on the Diary · Sableloft book and is not reused by another application.',
                'severity' => 'info',
                'next_step' => 'Sao Paulo Next step 1',
                'happened_at' => '2026-12-17 08:15:00'
            ]
        );
        GarageReportDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Report diary 2 · Leo Cunha Sableloft · Sableloft'],
            [
                'owner_name' => 'Garage Report diary 2 · Leo Cunha Sableloft · Sableloft',
                'closed_flag' => false,
                'entry_body' => 'Garage Report diary 2 · Leo Cunha Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4674.00 BRL. It belongs on the Diary · Sableloft book and is not reused by another application.',
                'severity' => 'watch',
                'next_step' => 'Sao Paulo Next step 2',
                'happened_at' => '2026-12-18 09:15:00'
            ]
        );
        GarageReportDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Report diary 3 · Maya Duarte Sableloft · Sableloft'],
            [
                'owner_name' => 'Garage Report diary 3 · Maya Duarte Sableloft · Sableloft',
                'closed_flag' => true,
                'entry_body' => 'Garage Report diary 3 · Maya Duarte Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4698.00 BRL. It belongs on the Diary · Sableloft book and is not reused by another application.',
                'severity' => 'act',
                'next_step' => 'Sao Paulo Next step 3',
                'happened_at' => '2026-12-19 10:15:00'
            ]
        );
        GarageReportDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Report diary 4 · Owen Cunha Sableloft · Sableloft'],
            [
                'owner_name' => 'Garage Report diary 4 · Owen Cunha Sableloft · Sableloft',
                'closed_flag' => false,
                'entry_body' => 'Garage Report diary 4 · Owen Cunha Sableloft · Sableloft is a automotive row for Sableloft in Sao Paulo, Brazil. The amount on this row is 4722.00 BRL. It belongs on the Diary · Sableloft book and is not reused by another application.',
                'severity' => 'stop',
                'next_step' => 'Sao Paulo Next step 4',
                'happened_at' => '2026-12-20 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-report-open'],
            [
                'title' => 'How Sableloft opens Garage Report',
                'excerpt' => 'Garage Report is the operating desk Sableloft uses in Sao Paulo for automotive work: customers, stock, money, and the people on the garage.',
                'body' => 'Sableloft in Sao Paulo runs Garage Report from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-report-monday'],
            [
                'title' => 'Garage Report Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Report, then Money · Sableloft, then Diary · Sableloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
