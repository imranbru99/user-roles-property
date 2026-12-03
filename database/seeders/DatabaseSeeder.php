<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesPropertyRecord;
use App\Models\UserRolesPropertyParty;
use App\Models\UserRolesPropertyCash;
use App\Models\UserRolesPropertyCrew;
use App\Models\UserRolesPropertySupply;
use App\Models\UserRolesPropertyDiary;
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
                'name' => 'Keeltable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000437',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-property.test'],
            [
                'name' => 'Elena Vogel Keeltable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000004371',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-property.test'],
            [
                'name' => 'Jonas Novak Keeltable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000004372',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keeltable',
            'legal_name' => 'Keeltable User Roles Property',
            'tagline' => 'User Roles Property in Warsaw',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '537 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000437',
            'company_email' => 'hello@user-roles-property.test',
            'whatsapp' => '4800000437',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'KEEL-0437',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'User Roles Property record 1 · Elena Vogel Keeltable · Keeltable'],
            [
                'property_code' => 'User Roles Property record 1 · Elena Vogel Keeltable · Keeltable',
                'address_line' => 'Warsaw Address 1',
                'available_on' => '2026-12-06',
                'keys_ready' => true,
                'opened_on' => '2026-12-06',
                'balance_due' => 3543.00
            ]
        );
        UserRolesPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'User Roles Property record 2 · Jonas Novak Keeltable · Keeltable'],
            [
                'property_code' => 'User Roles Property record 2 · Jonas Novak Keeltable · Keeltable',
                'address_line' => 'Warsaw Address 2',
                'available_on' => '2026-12-07',
                'keys_ready' => false,
                'opened_on' => '2026-12-07',
                'balance_due' => 3567.00
            ]
        );
        UserRolesPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'User Roles Property record 3 · Ines Vogel Keeltable · Keeltable'],
            [
                'property_code' => 'User Roles Property record 3 · Ines Vogel Keeltable · Keeltable',
                'address_line' => 'Warsaw Address 3',
                'available_on' => '2026-12-08',
                'keys_ready' => true,
                'opened_on' => '2026-12-08',
                'balance_due' => 3591.00
            ]
        );
        UserRolesPropertyRecord::query()->updateOrCreate(
            ['property_code' => 'User Roles Property record 4 · Hugo Novak Keeltable · Keeltable'],
            [
                'property_code' => 'User Roles Property record 4 · Hugo Novak Keeltable · Keeltable',
                'address_line' => 'Warsaw Address 4',
                'available_on' => '2026-12-09',
                'keys_ready' => false,
                'opened_on' => '2026-12-09',
                'balance_due' => 3615.00
            ]
        );
        UserRolesPropertyParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Property party 1 · Greta Vogel Keeltable · Keeltable'],
            [
                'account_name' => 'User Roles Property party 1 · Greta Vogel Keeltable · Keeltable',
                'contact_name' => 'Greta Vogel Keeltable',
                'since_on' => '2026-12-06',
                'window_start' => '2026-12-06 08:15:00',
                'external_ref' => 'Warsaw External reference 1',
                'source_name' => 'Greta Vogel Keeltable'
            ]
        );
        UserRolesPropertyParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Property party 2 · Luca Novak Keeltable · Keeltable'],
            [
                'account_name' => 'User Roles Property party 2 · Luca Novak Keeltable · Keeltable',
                'contact_name' => 'Luca Novak Keeltable',
                'since_on' => '2026-12-07',
                'window_start' => '2026-12-07 09:15:00',
                'external_ref' => 'Warsaw External reference 2',
                'source_name' => 'Luca Novak Keeltable'
            ]
        );
        UserRolesPropertyParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Property party 3 · Freya Vogel Keeltable · Keeltable'],
            [
                'account_name' => 'User Roles Property party 3 · Freya Vogel Keeltable · Keeltable',
                'contact_name' => 'Freya Vogel Keeltable',
                'since_on' => '2026-12-08',
                'window_start' => '2026-12-08 10:15:00',
                'external_ref' => 'Warsaw External reference 3',
                'source_name' => 'Freya Vogel Keeltable'
            ]
        );
        UserRolesPropertyParty::query()->updateOrCreate(
            ['account_name' => 'User Roles Property party 4 · Mateo Novak Keeltable · Keeltable'],
            [
                'account_name' => 'User Roles Property party 4 · Mateo Novak Keeltable · Keeltable',
                'contact_name' => 'Mateo Novak Keeltable',
                'since_on' => '2026-12-09',
                'window_start' => '2026-12-09 11:15:00',
                'external_ref' => 'Warsaw External reference 4',
                'source_name' => 'Mateo Novak Keeltable'
            ]
        );
        UserRolesPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Property cash 1 · Clara Vogel Keeltable · Keeltable'],
            [
                'reference_code' => 'User Roles Property cash 1 · Clara Vogel Keeltable · Keeltable',
                'chase_on' => '2026-12-06',
                'late_fee' => 3565.00,
                'tax_amount' => 3565.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        UserRolesPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Property cash 2 · Soren Novak Keeltable · Keeltable'],
            [
                'reference_code' => 'User Roles Property cash 2 · Soren Novak Keeltable · Keeltable',
                'chase_on' => '2026-12-07',
                'late_fee' => 3589.00,
                'tax_amount' => 3589.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        UserRolesPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Property cash 3 · Petra Vogel Keeltable · Keeltable'],
            [
                'reference_code' => 'User Roles Property cash 3 · Petra Vogel Keeltable · Keeltable',
                'chase_on' => '2026-12-08',
                'late_fee' => 3613.00,
                'tax_amount' => 3613.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        UserRolesPropertyCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Property cash 4 · Nolan Novak Keeltable · Keeltable'],
            [
                'reference_code' => 'User Roles Property cash 4 · Nolan Novak Keeltable · Keeltable',
                'chase_on' => '2026-12-09',
                'late_fee' => 3637.00,
                'tax_amount' => 3637.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        UserRolesPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Property crew 1 · Elena Vogel Keeltable · Keeltable'],
            [
                'station_name' => 'User Roles Property crew 1 · Elena Vogel Keeltable · Keeltable',
                'skill_name' => 'Elena Vogel Keeltable',
                'overtime_ok' => true,
                'emergency_name' => 'Elena Vogel Keeltable',
                'hours_week' => 79,
                'active_crew' => true
            ]
        );
        UserRolesPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Property crew 2 · Jonas Novak Keeltable · Keeltable'],
            [
                'station_name' => 'User Roles Property crew 2 · Jonas Novak Keeltable · Keeltable',
                'skill_name' => 'Jonas Novak Keeltable',
                'overtime_ok' => false,
                'emergency_name' => 'Jonas Novak Keeltable',
                'hours_week' => 84,
                'active_crew' => false
            ]
        );
        UserRolesPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Property crew 3 · Ines Vogel Keeltable · Keeltable'],
            [
                'station_name' => 'User Roles Property crew 3 · Ines Vogel Keeltable · Keeltable',
                'skill_name' => 'Ines Vogel Keeltable',
                'overtime_ok' => true,
                'emergency_name' => 'Ines Vogel Keeltable',
                'hours_week' => 89,
                'active_crew' => true
            ]
        );
        UserRolesPropertyCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Property crew 4 · Hugo Novak Keeltable · Keeltable'],
            [
                'station_name' => 'User Roles Property crew 4 · Hugo Novak Keeltable · Keeltable',
                'skill_name' => 'Hugo Novak Keeltable',
                'overtime_ok' => false,
                'emergency_name' => 'Hugo Novak Keeltable',
                'hours_week' => 4,
                'active_crew' => false
            ]
        );
        UserRolesPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Property supply 1 · Greta Vogel Keeltable · Keeltable'],
            [
                'contact_name' => 'User Roles Property supply 1 · Greta Vogel Keeltable · Keeltable',
                'min_order' => 79,
                'quality_ok' => true,
                'warehouse_name' => 'Greta Vogel Keeltable',
                'currency_code' => 'Warsaw Currency 1',
                'preferred' => true
            ]
        );
        UserRolesPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Property supply 2 · Luca Novak Keeltable · Keeltable'],
            [
                'contact_name' => 'User Roles Property supply 2 · Luca Novak Keeltable · Keeltable',
                'min_order' => 84,
                'quality_ok' => false,
                'warehouse_name' => 'Luca Novak Keeltable',
                'currency_code' => 'Warsaw Currency 2',
                'preferred' => false
            ]
        );
        UserRolesPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Property supply 3 · Freya Vogel Keeltable · Keeltable'],
            [
                'contact_name' => 'User Roles Property supply 3 · Freya Vogel Keeltable · Keeltable',
                'min_order' => 89,
                'quality_ok' => true,
                'warehouse_name' => 'Freya Vogel Keeltable',
                'currency_code' => 'Warsaw Currency 3',
                'preferred' => true
            ]
        );
        UserRolesPropertySupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Property supply 4 · Mateo Novak Keeltable · Keeltable'],
            [
                'contact_name' => 'User Roles Property supply 4 · Mateo Novak Keeltable · Keeltable',
                'min_order' => 4,
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Novak Keeltable',
                'currency_code' => 'Warsaw Currency 4',
                'preferred' => false
            ]
        );
        UserRolesPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Property diary 1 · Clara Vogel Keeltable · Keeltable'],
            [
                'entry_title' => 'User Roles Property diary 1 · Clara Vogel Keeltable · Keeltable',
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 08:15:00',
                'owner_name' => 'Clara Vogel Keeltable',
                'minutes_spent' => 79,
                'diary_note' => 'User Roles Property diary 1 · Clara Vogel Keeltable · Keeltable is a real estate row for Keeltable in Warsaw, Poland. The amount on this row is 3598.00 PLN. It belongs on the Diary · Keeltable book and is not reused by another application.'
            ]
        );
        UserRolesPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Property diary 2 · Soren Novak Keeltable · Keeltable'],
            [
                'entry_title' => 'User Roles Property diary 2 · Soren Novak Keeltable · Keeltable',
                'happened_on' => '2026-12-07',
                'happened_at' => '2026-12-07 09:15:00',
                'owner_name' => 'Soren Novak Keeltable',
                'minutes_spent' => 84,
                'diary_note' => 'User Roles Property diary 2 · Soren Novak Keeltable · Keeltable is a real estate row for Keeltable in Warsaw, Poland. The amount on this row is 3622.00 PLN. It belongs on the Diary · Keeltable book and is not reused by another application.'
            ]
        );
        UserRolesPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Property diary 3 · Petra Vogel Keeltable · Keeltable'],
            [
                'entry_title' => 'User Roles Property diary 3 · Petra Vogel Keeltable · Keeltable',
                'happened_on' => '2026-12-08',
                'happened_at' => '2026-12-08 10:15:00',
                'owner_name' => 'Petra Vogel Keeltable',
                'minutes_spent' => 89,
                'diary_note' => 'User Roles Property diary 3 · Petra Vogel Keeltable · Keeltable is a real estate row for Keeltable in Warsaw, Poland. The amount on this row is 3646.00 PLN. It belongs on the Diary · Keeltable book and is not reused by another application.'
            ]
        );
        UserRolesPropertyDiary::query()->updateOrCreate(
            ['entry_title' => 'User Roles Property diary 4 · Nolan Novak Keeltable · Keeltable'],
            [
                'entry_title' => 'User Roles Property diary 4 · Nolan Novak Keeltable · Keeltable',
                'happened_on' => '2026-12-09',
                'happened_at' => '2026-12-09 11:15:00',
                'owner_name' => 'Nolan Novak Keeltable',
                'minutes_spent' => 4,
                'diary_note' => 'User Roles Property diary 4 · Nolan Novak Keeltable · Keeltable is a real estate row for Keeltable in Warsaw, Poland. The amount on this row is 3670.00 PLN. It belongs on the Diary · Keeltable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-property-open'],
            [
                'title' => 'How Keeltable opens User Roles Property',
                'excerpt' => 'Open Keeltable when the portfolio in Warsaw needs User Roles Property handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Keeltable in Warsaw runs User Roles Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-property-monday'],
            [
                'title' => 'User Roles Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open User Roles Property, then Money · Keeltable, then Diary · Keeltable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
