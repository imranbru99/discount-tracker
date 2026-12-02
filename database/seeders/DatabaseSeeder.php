<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DiscountTrackerRecord;
use App\Models\DiscountTrackerParty;
use App\Models\DiscountTrackerCash;
use App\Models\DiscountTrackerCrew;
use App\Models\DiscountTrackerSupply;
use App\Models\DiscountTrackerDiary;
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
                'name' => 'Civiclane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000018',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@discount-tracker.test'],
            [
                'name' => 'Elena Lind Civiclane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000000181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@discount-tracker.test'],
            [
                'name' => 'Jonas Keller Civiclane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000000182',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civiclane',
            'legal_name' => 'Civiclane Discount Tracker',
            'tagline' => 'Discount Tracker in Lisbon',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '118 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000018',
            'company_email' => 'hello@discount-tracker.test',
            'whatsapp' => '35100000018',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'CIVI-0018',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DiscountTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Discount Tracker record 1 · Elena Lind · Civiclane'],
            [
                'counter_name' => 'Discount Tracker record 1 · Elena Lind · Civiclane',
                'sku_code' => 'Lisbon SKU 1',
                'aisle_code' => 'Lisbon Aisle 1',
                'shelf_price' => 382.00,
                'sold_on' => '2026-12-19',
                'window_end' => '2026-12-19 08:15:00'
            ]
        );
        DiscountTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Discount Tracker record 2 · Jonas Keller · Civiclane'],
            [
                'counter_name' => 'Discount Tracker record 2 · Jonas Keller · Civiclane',
                'sku_code' => 'Lisbon SKU 2',
                'aisle_code' => 'Lisbon Aisle 2',
                'shelf_price' => 406.00,
                'sold_on' => '2026-12-20',
                'window_end' => '2026-12-20 09:15:00'
            ]
        );
        DiscountTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Discount Tracker record 3 · Ines Lind · Civiclane'],
            [
                'counter_name' => 'Discount Tracker record 3 · Ines Lind · Civiclane',
                'sku_code' => 'Lisbon SKU 3',
                'aisle_code' => 'Lisbon Aisle 3',
                'shelf_price' => 430.00,
                'sold_on' => '2026-12-21',
                'window_end' => '2026-12-21 10:15:00'
            ]
        );
        DiscountTrackerRecord::query()->updateOrCreate(
            ['counter_name' => 'Discount Tracker record 4 · Hugo Keller · Civiclane'],
            [
                'counter_name' => 'Discount Tracker record 4 · Hugo Keller · Civiclane',
                'sku_code' => 'Lisbon SKU 4',
                'aisle_code' => 'Lisbon Aisle 4',
                'shelf_price' => 454.00,
                'sold_on' => '2026-12-22',
                'window_end' => '2026-12-22 11:15:00'
            ]
        );
        DiscountTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Discount Tracker party 1 · Greta Lind · Civiclane'],
            [
                'shopper_name' => 'Discount Tracker party 1 · Greta Lind · Civiclane',
                'loyalty_code' => 'Lisbon Loyalty code 1',
                'visit_count' => 20,
                'lifetime_spend' => 393.00,
                'quantity_count' => 20,
                'window_start' => '2026-12-19 08:15:00'
            ]
        );
        DiscountTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Discount Tracker party 2 · Luca Keller · Civiclane'],
            [
                'shopper_name' => 'Discount Tracker party 2 · Luca Keller · Civiclane',
                'loyalty_code' => 'Lisbon Loyalty code 2',
                'visit_count' => 25,
                'lifetime_spend' => 417.00,
                'quantity_count' => 25,
                'window_start' => '2026-12-20 09:15:00'
            ]
        );
        DiscountTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Discount Tracker party 3 · Freya Lind · Civiclane'],
            [
                'shopper_name' => 'Discount Tracker party 3 · Freya Lind · Civiclane',
                'loyalty_code' => 'Lisbon Loyalty code 3',
                'visit_count' => 30,
                'lifetime_spend' => 441.00,
                'quantity_count' => 30,
                'window_start' => '2026-12-21 10:15:00'
            ]
        );
        DiscountTrackerParty::query()->updateOrCreate(
            ['shopper_name' => 'Discount Tracker party 4 · Mateo Keller · Civiclane'],
            [
                'shopper_name' => 'Discount Tracker party 4 · Mateo Keller · Civiclane',
                'loyalty_code' => 'Lisbon Loyalty code 4',
                'visit_count' => 35,
                'lifetime_spend' => 465.00,
                'quantity_count' => 35,
                'window_start' => '2026-12-22 11:15:00'
            ]
        );
        DiscountTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Discount Tracker cash 1 · Clara Lind · Civiclane'],
            [
                'money_title' => 'Discount Tracker cash 1 · Clara Lind · Civiclane',
                'payer_name' => 'Clara Lind',
                'net_amount' => 404.00,
                'paid_amount' => 404.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        DiscountTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Discount Tracker cash 2 · Soren Keller · Civiclane'],
            [
                'money_title' => 'Discount Tracker cash 2 · Soren Keller · Civiclane',
                'payer_name' => 'Soren Keller',
                'net_amount' => 428.00,
                'paid_amount' => 428.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        DiscountTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Discount Tracker cash 3 · Petra Lind · Civiclane'],
            [
                'money_title' => 'Discount Tracker cash 3 · Petra Lind · Civiclane',
                'payer_name' => 'Petra Lind',
                'net_amount' => 452.00,
                'paid_amount' => 452.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        DiscountTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Discount Tracker cash 4 · Nolan Keller · Civiclane'],
            [
                'money_title' => 'Discount Tracker cash 4 · Nolan Keller · Civiclane',
                'payer_name' => 'Nolan Keller',
                'net_amount' => 476.00,
                'paid_amount' => 476.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        DiscountTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Tracker crew 1 · Elena Lind Civiclane · Civiclane'],
            [
                'crew_name' => 'Discount Tracker crew 1 · Elena Lind Civiclane · Civiclane',
                'role_title' => 'Lisbon Role title 1',
                'hired_on' => '2026-12-19',
                'hours_week' => 20,
                'station_name' => 'Elena Lind Civiclane',
                'badge_code' => 'Lisbon Badge 1'
            ]
        );
        DiscountTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Tracker crew 2 · Jonas Keller Civiclane · Civiclane'],
            [
                'crew_name' => 'Discount Tracker crew 2 · Jonas Keller Civiclane · Civiclane',
                'role_title' => 'Lisbon Role title 2',
                'hired_on' => '2026-12-20',
                'hours_week' => 25,
                'station_name' => 'Jonas Keller Civiclane',
                'badge_code' => 'Lisbon Badge 2'
            ]
        );
        DiscountTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Tracker crew 3 · Ines Lind Civiclane · Civiclane'],
            [
                'crew_name' => 'Discount Tracker crew 3 · Ines Lind Civiclane · Civiclane',
                'role_title' => 'Lisbon Role title 3',
                'hired_on' => '2026-12-21',
                'hours_week' => 30,
                'station_name' => 'Ines Lind Civiclane',
                'badge_code' => 'Lisbon Badge 3'
            ]
        );
        DiscountTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Discount Tracker crew 4 · Hugo Keller Civiclane · Civiclane'],
            [
                'crew_name' => 'Discount Tracker crew 4 · Hugo Keller Civiclane · Civiclane',
                'role_title' => 'Lisbon Role title 4',
                'hired_on' => '2026-12-22',
                'hours_week' => 35,
                'station_name' => 'Hugo Keller Civiclane',
                'badge_code' => 'Lisbon Badge 4'
            ]
        );
        DiscountTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Tracker supply 1 · Greta Lind Civiclane · Civiclane'],
            [
                'supplier_name' => 'Discount Tracker supply 1 · Greta Lind Civiclane · Civiclane',
                'item_name' => 'Greta Lind Civiclane',
                'next_delivery' => '2026-12-19',
                'preferred' => true,
                'warehouse_name' => 'Greta Lind Civiclane',
                'supply_note' => 'Discount Tracker supply 1 · Greta Lind Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 426.00 EUR. It belongs on the Suppliers · Discount Tracker book and is not reused by another application.'
            ]
        );
        DiscountTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Tracker supply 2 · Luca Keller Civiclane · Civiclane'],
            [
                'supplier_name' => 'Discount Tracker supply 2 · Luca Keller Civiclane · Civiclane',
                'item_name' => 'Luca Keller Civiclane',
                'next_delivery' => '2026-12-20',
                'preferred' => false,
                'warehouse_name' => 'Luca Keller Civiclane',
                'supply_note' => 'Discount Tracker supply 2 · Luca Keller Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 450.00 EUR. It belongs on the Suppliers · Discount Tracker book and is not reused by another application.'
            ]
        );
        DiscountTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Tracker supply 3 · Freya Lind Civiclane · Civiclane'],
            [
                'supplier_name' => 'Discount Tracker supply 3 · Freya Lind Civiclane · Civiclane',
                'item_name' => 'Freya Lind Civiclane',
                'next_delivery' => '2026-12-21',
                'preferred' => true,
                'warehouse_name' => 'Freya Lind Civiclane',
                'supply_note' => 'Discount Tracker supply 3 · Freya Lind Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 474.00 EUR. It belongs on the Suppliers · Discount Tracker book and is not reused by another application.'
            ]
        );
        DiscountTrackerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Discount Tracker supply 4 · Mateo Keller Civiclane · Civiclane'],
            [
                'supplier_name' => 'Discount Tracker supply 4 · Mateo Keller Civiclane · Civiclane',
                'item_name' => 'Mateo Keller Civiclane',
                'next_delivery' => '2026-12-22',
                'preferred' => false,
                'warehouse_name' => 'Mateo Keller Civiclane',
                'supply_note' => 'Discount Tracker supply 4 · Mateo Keller Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 498.00 EUR. It belongs on the Suppliers · Discount Tracker book and is not reused by another application.'
            ]
        );
        DiscountTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Tracker diary 1 · Clara Lind Civiclane · Civiclane'],
            [
                'entry_title' => 'Discount Tracker diary 1 · Clara Lind Civiclane · Civiclane',
                'happened_on' => '2026-12-19',
                'severity' => 'info',
                'witness_name' => 'Clara Lind Civiclane',
                'public_flag' => true,
                'diary_note' => 'Discount Tracker diary 1 · Clara Lind Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 437.00 EUR. It belongs on the Diary · Civiclane book and is not reused by another application.'
            ]
        );
        DiscountTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Tracker diary 2 · Soren Keller Civiclane · Civiclane'],
            [
                'entry_title' => 'Discount Tracker diary 2 · Soren Keller Civiclane · Civiclane',
                'happened_on' => '2026-12-20',
                'severity' => 'watch',
                'witness_name' => 'Soren Keller Civiclane',
                'public_flag' => false,
                'diary_note' => 'Discount Tracker diary 2 · Soren Keller Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 461.00 EUR. It belongs on the Diary · Civiclane book and is not reused by another application.'
            ]
        );
        DiscountTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Tracker diary 3 · Petra Lind Civiclane · Civiclane'],
            [
                'entry_title' => 'Discount Tracker diary 3 · Petra Lind Civiclane · Civiclane',
                'happened_on' => '2026-12-21',
                'severity' => 'act',
                'witness_name' => 'Petra Lind Civiclane',
                'public_flag' => true,
                'diary_note' => 'Discount Tracker diary 3 · Petra Lind Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 485.00 EUR. It belongs on the Diary · Civiclane book and is not reused by another application.'
            ]
        );
        DiscountTrackerDiary::query()->updateOrCreate(
            ['entry_title' => 'Discount Tracker diary 4 · Nolan Keller Civiclane · Civiclane'],
            [
                'entry_title' => 'Discount Tracker diary 4 · Nolan Keller Civiclane · Civiclane',
                'happened_on' => '2026-12-22',
                'severity' => 'stop',
                'witness_name' => 'Nolan Keller Civiclane',
                'public_flag' => false,
                'diary_note' => 'Discount Tracker diary 4 · Nolan Keller Civiclane · Civiclane is a retail row for Civiclane in Lisbon, Portugal. The amount on this row is 509.00 EUR. It belongs on the Diary · Civiclane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'discount-tracker-open'],
            [
                'title' => 'How Civiclane opens Discount Tracker',
                'excerpt' => 'In Lisbon, Civiclane runs Discount Tracker as the daily book of the shop, from the first quote to the paid invoice.',
                'body' => 'Civiclane in Lisbon runs Discount Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'discount-tracker-monday'],
            [
                'title' => 'Discount Tracker Monday checklist',
                'category' => 'retail',
                'body' => 'Open Discount Tracker, then Money · Civiclane, then Diary · Civiclane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
