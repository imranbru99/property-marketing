<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyMarketingRecord;
use App\Models\PropertyMarketingParty;
use App\Models\PropertyMarketingCash;
use App\Models\PropertyMarketingCrew;
use App\Models\PropertyMarketingSupply;
use App\Models\PropertyMarketingDiary;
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
                'name' => 'Orchardtable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000441',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-marketing.test'],
            [
                'name' => 'Omar Haddad Orchardtable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000004411',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-marketing.test'],
            [
                'name' => 'Layla Qureshi Orchardtable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000004412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Orchardtable',
            'legal_name' => 'Orchardtable Property Marketing',
            'tagline' => 'Property Marketing in Doha',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '541 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000441',
            'company_email' => 'hello@property-marketing.test',
            'whatsapp' => '97400000441',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'ORCH-0441',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyMarketingRecord::query()->updateOrCreate(
            ['property_code' => 'Property Marketing record 1 · Omar Haddad Orchardtable · Orchardtable'],
            [
                'property_code' => 'Property Marketing record 1 · Omar Haddad Orchardtable · Orchardtable',
                'address_line' => 'Doha Address 1',
                'available_on' => '2026-12-10',
                'keys_ready' => true,
                'quantity_count' => 83,
                'window_end' => '2026-12-10 08:15:00'
            ]
        );
        PropertyMarketingRecord::query()->updateOrCreate(
            ['property_code' => 'Property Marketing record 2 · Layla Qureshi Orchardtable · Orchardtable'],
            [
                'property_code' => 'Property Marketing record 2 · Layla Qureshi Orchardtable · Orchardtable',
                'address_line' => 'Doha Address 2',
                'available_on' => '2026-12-11',
                'keys_ready' => false,
                'quantity_count' => 88,
                'window_end' => '2026-12-11 09:15:00'
            ]
        );
        PropertyMarketingRecord::query()->updateOrCreate(
            ['property_code' => 'Property Marketing record 3 · Hassan Haddad Orchardtable · Orchardtable'],
            [
                'property_code' => 'Property Marketing record 3 · Hassan Haddad Orchardtable · Orchardtable',
                'address_line' => 'Doha Address 3',
                'available_on' => '2026-12-12',
                'keys_ready' => true,
                'quantity_count' => 3,
                'window_end' => '2026-12-12 10:15:00'
            ]
        );
        PropertyMarketingRecord::query()->updateOrCreate(
            ['property_code' => 'Property Marketing record 4 · Yara Qureshi Orchardtable · Orchardtable'],
            [
                'property_code' => 'Property Marketing record 4 · Yara Qureshi Orchardtable · Orchardtable',
                'address_line' => 'Doha Address 4',
                'available_on' => '2026-12-13',
                'keys_ready' => false,
                'quantity_count' => 8,
                'window_end' => '2026-12-13 11:15:00'
            ]
        );
        PropertyMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Property Marketing party 1 · Karim Haddad Orchardtable · Orchardtable'],
            [
                'account_name' => 'Property Marketing party 1 · Karim Haddad Orchardtable · Orchardtable',
                'contact_name' => 'Karim Haddad Orchardtable',
                'since_on' => '2026-12-10',
                'balance_due' => 3630.00,
                'condition_note' => 'Property Marketing party 1 · Karim Haddad Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3630.00 QAR. It belongs on the Accounts · Property Marketing book and is not reused by another application.',
                'sequence_no' => 83
            ]
        );
        PropertyMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Property Marketing party 2 · Hiba Qureshi Orchardtable · Orchardtable'],
            [
                'account_name' => 'Property Marketing party 2 · Hiba Qureshi Orchardtable · Orchardtable',
                'contact_name' => 'Hiba Qureshi Orchardtable',
                'since_on' => '2026-12-11',
                'balance_due' => 3654.00,
                'condition_note' => 'Property Marketing party 2 · Hiba Qureshi Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3654.00 QAR. It belongs on the Accounts · Property Marketing book and is not reused by another application.',
                'sequence_no' => 88
            ]
        );
        PropertyMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Property Marketing party 3 · Samir Haddad Orchardtable · Orchardtable'],
            [
                'account_name' => 'Property Marketing party 3 · Samir Haddad Orchardtable · Orchardtable',
                'contact_name' => 'Samir Haddad Orchardtable',
                'since_on' => '2026-12-12',
                'balance_due' => 3678.00,
                'condition_note' => 'Property Marketing party 3 · Samir Haddad Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3678.00 QAR. It belongs on the Accounts · Property Marketing book and is not reused by another application.',
                'sequence_no' => 3
            ]
        );
        PropertyMarketingParty::query()->updateOrCreate(
            ['account_name' => 'Property Marketing party 4 · Dina Qureshi Orchardtable · Orchardtable'],
            [
                'account_name' => 'Property Marketing party 4 · Dina Qureshi Orchardtable · Orchardtable',
                'contact_name' => 'Dina Qureshi Orchardtable',
                'since_on' => '2026-12-13',
                'balance_due' => 3702.00,
                'condition_note' => 'Property Marketing party 4 · Dina Qureshi Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3702.00 QAR. It belongs on the Accounts · Property Marketing book and is not reused by another application.',
                'sequence_no' => 8
            ]
        );
        PropertyMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Property Marketing cash 1 · Rashid Haddad Orchardtable · Orchardtable'],
            [
                'reference_code' => 'Property Marketing cash 1 · Rashid Haddad Orchardtable · Orchardtable',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'currency_code' => 'Doha Currency 1',
                'tax_amount' => 3641.00,
                'money_state' => 'draft'
            ]
        );
        PropertyMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Property Marketing cash 2 · Salma Qureshi Orchardtable · Orchardtable'],
            [
                'reference_code' => 'Property Marketing cash 2 · Salma Qureshi Orchardtable · Orchardtable',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'currency_code' => 'Doha Currency 2',
                'tax_amount' => 3665.00,
                'money_state' => 'sent'
            ]
        );
        PropertyMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Property Marketing cash 3 · Farid Haddad Orchardtable · Orchardtable'],
            [
                'reference_code' => 'Property Marketing cash 3 · Farid Haddad Orchardtable · Orchardtable',
                'chase_on' => '2026-12-12',
                'receipt_sent' => true,
                'currency_code' => 'Doha Currency 3',
                'tax_amount' => 3689.00,
                'money_state' => 'partial'
            ]
        );
        PropertyMarketingCash::query()->updateOrCreate(
            ['reference_code' => 'Property Marketing cash 4 · Amira Qureshi Orchardtable · Orchardtable'],
            [
                'reference_code' => 'Property Marketing cash 4 · Amira Qureshi Orchardtable · Orchardtable',
                'chase_on' => '2026-12-13',
                'receipt_sent' => false,
                'currency_code' => 'Doha Currency 4',
                'tax_amount' => 3713.00,
                'money_state' => 'paid'
            ]
        );
        PropertyMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Property Marketing crew 1 · Omar Haddad Orchardtable · Orchardtable'],
            [
                'station_name' => 'Property Marketing crew 1 · Omar Haddad Orchardtable · Orchardtable',
                'skill_name' => 'Omar Haddad Orchardtable',
                'review_on' => '2026-12-10',
                'badge_code' => 'Doha Badge 1',
                'emergency_name' => 'Omar Haddad Orchardtable',
                'hours_week' => 83
            ]
        );
        PropertyMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Property Marketing crew 2 · Layla Qureshi Orchardtable · Orchardtable'],
            [
                'station_name' => 'Property Marketing crew 2 · Layla Qureshi Orchardtable · Orchardtable',
                'skill_name' => 'Layla Qureshi Orchardtable',
                'review_on' => '2026-12-11',
                'badge_code' => 'Doha Badge 2',
                'emergency_name' => 'Layla Qureshi Orchardtable',
                'hours_week' => 88
            ]
        );
        PropertyMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Property Marketing crew 3 · Hassan Haddad Orchardtable · Orchardtable'],
            [
                'station_name' => 'Property Marketing crew 3 · Hassan Haddad Orchardtable · Orchardtable',
                'skill_name' => 'Hassan Haddad Orchardtable',
                'review_on' => '2026-12-12',
                'badge_code' => 'Doha Badge 3',
                'emergency_name' => 'Hassan Haddad Orchardtable',
                'hours_week' => 3
            ]
        );
        PropertyMarketingCrew::query()->updateOrCreate(
            ['station_name' => 'Property Marketing crew 4 · Yara Qureshi Orchardtable · Orchardtable'],
            [
                'station_name' => 'Property Marketing crew 4 · Yara Qureshi Orchardtable · Orchardtable',
                'skill_name' => 'Yara Qureshi Orchardtable',
                'review_on' => '2026-12-13',
                'badge_code' => 'Doha Badge 4',
                'emergency_name' => 'Yara Qureshi Orchardtable',
                'hours_week' => 8
            ]
        );
        PropertyMarketingSupply::query()->updateOrCreate(
            ['tax_number' => 'Property Marketing supply 1 · Karim Haddad Orchardtable · Orchardtable'],
            [
                'tax_number' => 'Property Marketing supply 1 · Karim Haddad Orchardtable · Orchardtable',
                'currency_code' => 'Doha Currency 1',
                'min_order' => 83,
                'contract_until' => '2026-12-10',
                'quality_ok' => true,
                'supply_note' => 'Property Marketing supply 1 · Karim Haddad Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3663.00 QAR. It belongs on the Suppliers · Property Marketing book and is not reused by another application.'
            ]
        );
        PropertyMarketingSupply::query()->updateOrCreate(
            ['tax_number' => 'Property Marketing supply 2 · Hiba Qureshi Orchardtable · Orchardtable'],
            [
                'tax_number' => 'Property Marketing supply 2 · Hiba Qureshi Orchardtable · Orchardtable',
                'currency_code' => 'Doha Currency 2',
                'min_order' => 88,
                'contract_until' => '2026-12-11',
                'quality_ok' => false,
                'supply_note' => 'Property Marketing supply 2 · Hiba Qureshi Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3687.00 QAR. It belongs on the Suppliers · Property Marketing book and is not reused by another application.'
            ]
        );
        PropertyMarketingSupply::query()->updateOrCreate(
            ['tax_number' => 'Property Marketing supply 3 · Samir Haddad Orchardtable · Orchardtable'],
            [
                'tax_number' => 'Property Marketing supply 3 · Samir Haddad Orchardtable · Orchardtable',
                'currency_code' => 'Doha Currency 3',
                'min_order' => 3,
                'contract_until' => '2026-12-12',
                'quality_ok' => true,
                'supply_note' => 'Property Marketing supply 3 · Samir Haddad Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3711.00 QAR. It belongs on the Suppliers · Property Marketing book and is not reused by another application.'
            ]
        );
        PropertyMarketingSupply::query()->updateOrCreate(
            ['tax_number' => 'Property Marketing supply 4 · Dina Qureshi Orchardtable · Orchardtable'],
            [
                'tax_number' => 'Property Marketing supply 4 · Dina Qureshi Orchardtable · Orchardtable',
                'currency_code' => 'Doha Currency 4',
                'min_order' => 8,
                'contract_until' => '2026-12-13',
                'quality_ok' => false,
                'supply_note' => 'Property Marketing supply 4 · Dina Qureshi Orchardtable · Orchardtable is a real estate row for Orchardtable in Doha, Qatar. The amount on this row is 3735.00 QAR. It belongs on the Suppliers · Property Marketing book and is not reused by another application.'
            ]
        );
        PropertyMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Marketing diary 1 · Rashid Haddad Orchardtable · Orchardtable'],
            [
                'entry_title' => 'Property Marketing diary 1 · Rashid Haddad Orchardtable · Orchardtable',
                'happened_on' => '2026-12-10',
                'happened_at' => '2026-12-10 08:15:00',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => true,
                'public_flag' => true
            ]
        );
        PropertyMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Marketing diary 2 · Salma Qureshi Orchardtable · Orchardtable'],
            [
                'entry_title' => 'Property Marketing diary 2 · Salma Qureshi Orchardtable · Orchardtable',
                'happened_on' => '2026-12-11',
                'happened_at' => '2026-12-11 09:15:00',
                'follow_up_on' => '2026-12-11',
                'closed_flag' => false,
                'public_flag' => false
            ]
        );
        PropertyMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Marketing diary 3 · Farid Haddad Orchardtable · Orchardtable'],
            [
                'entry_title' => 'Property Marketing diary 3 · Farid Haddad Orchardtable · Orchardtable',
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 10:15:00',
                'follow_up_on' => '2026-12-12',
                'closed_flag' => true,
                'public_flag' => true
            ]
        );
        PropertyMarketingDiary::query()->updateOrCreate(
            ['entry_title' => 'Property Marketing diary 4 · Amira Qureshi Orchardtable · Orchardtable'],
            [
                'entry_title' => 'Property Marketing diary 4 · Amira Qureshi Orchardtable · Orchardtable',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 11:15:00',
                'follow_up_on' => '2026-12-13',
                'closed_flag' => false,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-marketing-open'],
            [
                'title' => 'How Orchardtable opens Property Marketing',
                'excerpt' => 'Property Marketing is the operating desk Orchardtable uses in Doha for real estate work: customers, stock, money, and the people on the portfolio.',
                'body' => 'Orchardtable in Doha runs Property Marketing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-marketing-monday'],
            [
                'title' => 'Property Marketing Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Marketing, then Money · Orchardtable, then Diary · Orchardtable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
