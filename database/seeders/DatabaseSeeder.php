<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessCommunicationRecord;
use App\Models\BusinessCommunicationParty;
use App\Models\BusinessCommunicationCash;
use App\Models\BusinessCommunicationCrew;
use App\Models\BusinessCommunicationSupply;
use App\Models\BusinessCommunicationDiary;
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
                'name' => 'Hearthpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35300000934',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-communication.test'],
            [
                'name' => 'Elena Moreau Hearthpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+353000009341',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-communication.test'],
            [
                'name' => 'Jonas Costa Hearthpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+353000009342',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthpoint',
            'legal_name' => 'Hearthpoint Business Communication',
            'tagline' => 'Business Communication in Dublin',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ireland',
            'city' => 'Dublin',
            'currency' => 'EUR',
            'address' => '1034 Grafton Street, Dublin, Ireland',
            'timezone' => 'Europe/Dublin',
            'locale' => 'en_IE',
            'company_phone' => '+35300000934',
            'company_email' => 'hello@business-communication.test',
            'whatsapp' => '35300000934',
            'service_area' => 'Dublin, Ireland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'HEAR-0934',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessCommunicationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Communication record 1 · Elena Moreau Hearthpoint · Hearthpoint'],
            [
                'job_title' => 'Business Communication record 1 · Elena Moreau Hearthpoint · Hearthpoint',
                'booked_for' => '2026-12-17 08:15:00',
                'charge_amt' => 3386.00,
                'window_start' => '2026-12-17 08:15:00',
                'balance_due' => 3386.00,
                'sequence_no' => 36
            ]
        );
        BusinessCommunicationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Communication record 2 · Jonas Costa Hearthpoint · Hearthpoint'],
            [
                'job_title' => 'Business Communication record 2 · Jonas Costa Hearthpoint · Hearthpoint',
                'booked_for' => '2026-12-18 09:15:00',
                'charge_amt' => 3410.00,
                'window_start' => '2026-12-18 09:15:00',
                'balance_due' => 3410.00,
                'sequence_no' => 41
            ]
        );
        BusinessCommunicationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Communication record 3 · Ines Moreau Hearthpoint · Hearthpoint'],
            [
                'job_title' => 'Business Communication record 3 · Ines Moreau Hearthpoint · Hearthpoint',
                'booked_for' => '2026-12-19 10:15:00',
                'charge_amt' => 3434.00,
                'window_start' => '2026-12-19 10:15:00',
                'balance_due' => 3434.00,
                'sequence_no' => 46
            ]
        );
        BusinessCommunicationRecord::query()->updateOrCreate(
            ['job_title' => 'Business Communication record 4 · Hugo Costa Hearthpoint · Hearthpoint'],
            [
                'job_title' => 'Business Communication record 4 · Hugo Costa Hearthpoint · Hearthpoint',
                'booked_for' => '2026-12-20 11:15:00',
                'charge_amt' => 3458.00,
                'window_start' => '2026-12-20 11:15:00',
                'balance_due' => 3458.00,
                'sequence_no' => 51
            ]
        );
        BusinessCommunicationParty::query()->updateOrCreate(
            ['account_name' => 'Business Communication party 1 · Greta Moreau Hearthpoint · Hearthpoint'],
            [
                'account_name' => 'Business Communication party 1 · Greta Moreau Hearthpoint · Hearthpoint',
                'phone_no' => 'Dublin Phone 1',
                'city_name' => 'Greta Moreau Hearthpoint',
                'reference_code' => 'Dublin Reference 1',
                'approved_flag' => true,
                'renewal_on' => '2026-12-17'
            ]
        );
        BusinessCommunicationParty::query()->updateOrCreate(
            ['account_name' => 'Business Communication party 2 · Luca Costa Hearthpoint · Hearthpoint'],
            [
                'account_name' => 'Business Communication party 2 · Luca Costa Hearthpoint · Hearthpoint',
                'phone_no' => 'Dublin Phone 2',
                'city_name' => 'Luca Costa Hearthpoint',
                'reference_code' => 'Dublin Reference 2',
                'approved_flag' => false,
                'renewal_on' => '2026-12-18'
            ]
        );
        BusinessCommunicationParty::query()->updateOrCreate(
            ['account_name' => 'Business Communication party 3 · Freya Moreau Hearthpoint · Hearthpoint'],
            [
                'account_name' => 'Business Communication party 3 · Freya Moreau Hearthpoint · Hearthpoint',
                'phone_no' => 'Dublin Phone 3',
                'city_name' => 'Freya Moreau Hearthpoint',
                'reference_code' => 'Dublin Reference 3',
                'approved_flag' => true,
                'renewal_on' => '2026-12-19'
            ]
        );
        BusinessCommunicationParty::query()->updateOrCreate(
            ['account_name' => 'Business Communication party 4 · Mateo Costa Hearthpoint · Hearthpoint'],
            [
                'account_name' => 'Business Communication party 4 · Mateo Costa Hearthpoint · Hearthpoint',
                'phone_no' => 'Dublin Phone 4',
                'city_name' => 'Mateo Costa Hearthpoint',
                'reference_code' => 'Dublin Reference 4',
                'approved_flag' => false,
                'renewal_on' => '2026-12-20'
            ]
        );
        BusinessCommunicationCash::query()->updateOrCreate(
            ['money_title' => 'Business Communication cash 1 · Clara Moreau Hearthpoint · Hearthpoint'],
            [
                'money_title' => 'Business Communication cash 1 · Clara Moreau Hearthpoint · Hearthpoint',
                'payer_name' => 'Clara Moreau Hearthpoint',
                'issued_on' => '2026-12-17',
                'net_amount' => 3408.00,
                'chase_on' => '2026-12-17',
                'currency_code' => 'Dublin Currency 1'
            ]
        );
        BusinessCommunicationCash::query()->updateOrCreate(
            ['money_title' => 'Business Communication cash 2 · Soren Costa Hearthpoint · Hearthpoint'],
            [
                'money_title' => 'Business Communication cash 2 · Soren Costa Hearthpoint · Hearthpoint',
                'payer_name' => 'Soren Costa Hearthpoint',
                'issued_on' => '2026-12-18',
                'net_amount' => 3432.00,
                'chase_on' => '2026-12-18',
                'currency_code' => 'Dublin Currency 2'
            ]
        );
        BusinessCommunicationCash::query()->updateOrCreate(
            ['money_title' => 'Business Communication cash 3 · Petra Moreau Hearthpoint · Hearthpoint'],
            [
                'money_title' => 'Business Communication cash 3 · Petra Moreau Hearthpoint · Hearthpoint',
                'payer_name' => 'Petra Moreau Hearthpoint',
                'issued_on' => '2026-12-19',
                'net_amount' => 3456.00,
                'chase_on' => '2026-12-19',
                'currency_code' => 'Dublin Currency 3'
            ]
        );
        BusinessCommunicationCash::query()->updateOrCreate(
            ['money_title' => 'Business Communication cash 4 · Nolan Costa Hearthpoint · Hearthpoint'],
            [
                'money_title' => 'Business Communication cash 4 · Nolan Costa Hearthpoint · Hearthpoint',
                'payer_name' => 'Nolan Costa Hearthpoint',
                'issued_on' => '2026-12-20',
                'net_amount' => 3480.00,
                'chase_on' => '2026-12-20',
                'currency_code' => 'Dublin Currency 4'
            ]
        );
        BusinessCommunicationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Communication crew 1 · Elena Moreau Hearthpoint · Hearthpoint'],
            [
                'crew_name' => 'Business Communication crew 1 · Elena Moreau Hearthpoint · Hearthpoint',
                'role_title' => 'Dublin Role title 1',
                'shift_name' => 'open',
                'station_name' => 'Elena Moreau Hearthpoint',
                'review_on' => '2026-12-17',
                'crew_note' => 'Business Communication crew 1 · Elena Moreau Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3419.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.'
            ]
        );
        BusinessCommunicationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Communication crew 2 · Jonas Costa Hearthpoint · Hearthpoint'],
            [
                'crew_name' => 'Business Communication crew 2 · Jonas Costa Hearthpoint · Hearthpoint',
                'role_title' => 'Dublin Role title 2',
                'shift_name' => 'mid',
                'station_name' => 'Jonas Costa Hearthpoint',
                'review_on' => '2026-12-18',
                'crew_note' => 'Business Communication crew 2 · Jonas Costa Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3443.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.'
            ]
        );
        BusinessCommunicationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Communication crew 3 · Ines Moreau Hearthpoint · Hearthpoint'],
            [
                'crew_name' => 'Business Communication crew 3 · Ines Moreau Hearthpoint · Hearthpoint',
                'role_title' => 'Dublin Role title 3',
                'shift_name' => 'close',
                'station_name' => 'Ines Moreau Hearthpoint',
                'review_on' => '2026-12-19',
                'crew_note' => 'Business Communication crew 3 · Ines Moreau Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3467.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.'
            ]
        );
        BusinessCommunicationCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Communication crew 4 · Hugo Costa Hearthpoint · Hearthpoint'],
            [
                'crew_name' => 'Business Communication crew 4 · Hugo Costa Hearthpoint · Hearthpoint',
                'role_title' => 'Dublin Role title 4',
                'shift_name' => 'night',
                'station_name' => 'Hugo Costa Hearthpoint',
                'review_on' => '2026-12-20',
                'crew_note' => 'Business Communication crew 4 · Hugo Costa Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3491.00 EUR. It belongs on the Crew · Dublin book and is not reused by another application.'
            ]
        );
        BusinessCommunicationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Communication supply 1 · Greta Moreau Hearthpoint · Hearthpoint'],
            [
                'supplier_name' => 'Business Communication supply 1 · Greta Moreau Hearthpoint · Hearthpoint',
                'item_name' => 'Greta Moreau Hearthpoint',
                'pack_qty' => 36,
                'lead_days' => 36,
                'min_order' => 36,
                'tax_number' => 'Dublin Tax number 1'
            ]
        );
        BusinessCommunicationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Communication supply 2 · Luca Costa Hearthpoint · Hearthpoint'],
            [
                'supplier_name' => 'Business Communication supply 2 · Luca Costa Hearthpoint · Hearthpoint',
                'item_name' => 'Luca Costa Hearthpoint',
                'pack_qty' => 41,
                'lead_days' => 41,
                'min_order' => 41,
                'tax_number' => 'Dublin Tax number 2'
            ]
        );
        BusinessCommunicationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Communication supply 3 · Freya Moreau Hearthpoint · Hearthpoint'],
            [
                'supplier_name' => 'Business Communication supply 3 · Freya Moreau Hearthpoint · Hearthpoint',
                'item_name' => 'Freya Moreau Hearthpoint',
                'pack_qty' => 46,
                'lead_days' => 46,
                'min_order' => 46,
                'tax_number' => 'Dublin Tax number 3'
            ]
        );
        BusinessCommunicationSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Communication supply 4 · Mateo Costa Hearthpoint · Hearthpoint'],
            [
                'supplier_name' => 'Business Communication supply 4 · Mateo Costa Hearthpoint · Hearthpoint',
                'item_name' => 'Mateo Costa Hearthpoint',
                'pack_qty' => 51,
                'lead_days' => 51,
                'min_order' => 51,
                'tax_number' => 'Dublin Tax number 4'
            ]
        );
        BusinessCommunicationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Communication diary 1 · Clara Moreau Hearthpoint · Hearthpoint'],
            [
                'entry_title' => 'Business Communication diary 1 · Clara Moreau Hearthpoint · Hearthpoint',
                'happened_on' => '2026-12-17',
                'owner_name' => 'Clara Moreau Hearthpoint',
                'minutes_spent' => 36,
                'public_flag' => true,
                'diary_note' => 'Business Communication diary 1 · Clara Moreau Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3441.00 EUR. It belongs on the Diary · Hearthpoint book and is not reused by another application.'
            ]
        );
        BusinessCommunicationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Communication diary 2 · Soren Costa Hearthpoint · Hearthpoint'],
            [
                'entry_title' => 'Business Communication diary 2 · Soren Costa Hearthpoint · Hearthpoint',
                'happened_on' => '2026-12-18',
                'owner_name' => 'Soren Costa Hearthpoint',
                'minutes_spent' => 41,
                'public_flag' => false,
                'diary_note' => 'Business Communication diary 2 · Soren Costa Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3465.00 EUR. It belongs on the Diary · Hearthpoint book and is not reused by another application.'
            ]
        );
        BusinessCommunicationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Communication diary 3 · Petra Moreau Hearthpoint · Hearthpoint'],
            [
                'entry_title' => 'Business Communication diary 3 · Petra Moreau Hearthpoint · Hearthpoint',
                'happened_on' => '2026-12-19',
                'owner_name' => 'Petra Moreau Hearthpoint',
                'minutes_spent' => 46,
                'public_flag' => true,
                'diary_note' => 'Business Communication diary 3 · Petra Moreau Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3489.00 EUR. It belongs on the Diary · Hearthpoint book and is not reused by another application.'
            ]
        );
        BusinessCommunicationDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Communication diary 4 · Nolan Costa Hearthpoint · Hearthpoint'],
            [
                'entry_title' => 'Business Communication diary 4 · Nolan Costa Hearthpoint · Hearthpoint',
                'happened_on' => '2026-12-20',
                'owner_name' => 'Nolan Costa Hearthpoint',
                'minutes_spent' => 51,
                'public_flag' => false,
                'diary_note' => 'Business Communication diary 4 · Nolan Costa Hearthpoint · Hearthpoint is a local business row for Hearthpoint in Dublin, Ireland. The amount on this row is 3513.00 EUR. It belongs on the Diary · Hearthpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-communication-open'],
            [
                'title' => 'How Hearthpoint opens Business Communication',
                'excerpt' => 'Dublin is where Hearthpoint put Business Communication. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Hearthpoint in Dublin runs Business Communication from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-communication-monday'],
            [
                'title' => 'Business Communication Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Communication, then Money · Hearthpoint, then Diary · Hearthpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
