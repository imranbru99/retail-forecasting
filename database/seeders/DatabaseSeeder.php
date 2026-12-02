<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailForecastingRecord;
use App\Models\RetailForecastingParty;
use App\Models\RetailForecastingCash;
use App\Models\RetailForecastingCrew;
use App\Models\RetailForecastingSupply;
use App\Models\RetailForecastingDiary;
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
                'name' => 'Anchorlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000027',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-forecasting.test'],
            [
                'name' => 'Omar Rahal Anchorlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000000271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-forecasting.test'],
            [
                'name' => 'Layla Farouk Anchorlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000000272',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorlane',
            'legal_name' => 'Anchorlane Retail Forecasting',
            'tagline' => 'Retail Forecasting in Doha',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '127 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000027',
            'company_email' => 'hello@retail-forecasting.test',
            'whatsapp' => '97400000027',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'ANCH-0027',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailForecastingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Forecasting record 1 · Omar Rahal · Anchorlane'],
            [
                'counter_name' => 'Retail Forecasting record 1 · Omar Rahal · Anchorlane',
                'sku_code' => 'Doha SKU 1',
                'aisle_code' => 'Doha Aisle 1',
                'shelf_price' => 553.00,
                'location_name' => 'Omar Rahal',
                'window_end' => '2026-12-01 08:15:00'
            ]
        );
        RetailForecastingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Forecasting record 2 · Layla Farouk · Anchorlane'],
            [
                'counter_name' => 'Retail Forecasting record 2 · Layla Farouk · Anchorlane',
                'sku_code' => 'Doha SKU 2',
                'aisle_code' => 'Doha Aisle 2',
                'shelf_price' => 577.00,
                'location_name' => 'Layla Farouk',
                'window_end' => '2026-12-02 09:15:00'
            ]
        );
        RetailForecastingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Forecasting record 3 · Hassan Rahal · Anchorlane'],
            [
                'counter_name' => 'Retail Forecasting record 3 · Hassan Rahal · Anchorlane',
                'sku_code' => 'Doha SKU 3',
                'aisle_code' => 'Doha Aisle 3',
                'shelf_price' => 601.00,
                'location_name' => 'Hassan Rahal',
                'window_end' => '2026-12-03 10:15:00'
            ]
        );
        RetailForecastingRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Forecasting record 4 · Yara Farouk · Anchorlane'],
            [
                'counter_name' => 'Retail Forecasting record 4 · Yara Farouk · Anchorlane',
                'sku_code' => 'Doha SKU 4',
                'aisle_code' => 'Doha Aisle 4',
                'shelf_price' => 625.00,
                'location_name' => 'Yara Farouk',
                'window_end' => '2026-12-04 11:15:00'
            ]
        );
        RetailForecastingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Forecasting party 1 · Karim Rahal · Anchorlane'],
            [
                'shopper_name' => 'Retail Forecasting party 1 · Karim Rahal · Anchorlane',
                'loyalty_code' => 'Doha Loyalty code 1',
                'visit_count' => 29,
                'preferred_aisle' => 'Doha Preferred aisle 1',
                'shopper_note' => 'Retail Forecasting party 1 · Karim Rahal · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 564.00 QAR. It belongs on the Accounts · Retail Forecasting book and is not reused by another application.',
                'window_start' => '2026-12-01 08:15:00'
            ]
        );
        RetailForecastingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Forecasting party 2 · Hiba Farouk · Anchorlane'],
            [
                'shopper_name' => 'Retail Forecasting party 2 · Hiba Farouk · Anchorlane',
                'loyalty_code' => 'Doha Loyalty code 2',
                'visit_count' => 34,
                'preferred_aisle' => 'Doha Preferred aisle 2',
                'shopper_note' => 'Retail Forecasting party 2 · Hiba Farouk · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 588.00 QAR. It belongs on the Accounts · Retail Forecasting book and is not reused by another application.',
                'window_start' => '2026-12-02 09:15:00'
            ]
        );
        RetailForecastingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Forecasting party 3 · Samir Rahal · Anchorlane'],
            [
                'shopper_name' => 'Retail Forecasting party 3 · Samir Rahal · Anchorlane',
                'loyalty_code' => 'Doha Loyalty code 3',
                'visit_count' => 39,
                'preferred_aisle' => 'Doha Preferred aisle 3',
                'shopper_note' => 'Retail Forecasting party 3 · Samir Rahal · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 612.00 QAR. It belongs on the Accounts · Retail Forecasting book and is not reused by another application.',
                'window_start' => '2026-12-03 10:15:00'
            ]
        );
        RetailForecastingParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Forecasting party 4 · Dina Farouk · Anchorlane'],
            [
                'shopper_name' => 'Retail Forecasting party 4 · Dina Farouk · Anchorlane',
                'loyalty_code' => 'Doha Loyalty code 4',
                'visit_count' => 44,
                'preferred_aisle' => 'Doha Preferred aisle 4',
                'shopper_note' => 'Retail Forecasting party 4 · Dina Farouk · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 636.00 QAR. It belongs on the Accounts · Retail Forecasting book and is not reused by another application.',
                'window_start' => '2026-12-04 11:15:00'
            ]
        );
        RetailForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Forecasting cash 1 · Rashid Rahal · Anchorlane'],
            [
                'money_title' => 'Retail Forecasting cash 1 · Rashid Rahal · Anchorlane',
                'payer_name' => 'Rashid Rahal',
                'tax_amount' => 575.00,
                'paid_amount' => 575.00,
                'late_fee' => 575.00,
                'approved_flag' => true
            ]
        );
        RetailForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Forecasting cash 2 · Salma Farouk · Anchorlane'],
            [
                'money_title' => 'Retail Forecasting cash 2 · Salma Farouk · Anchorlane',
                'payer_name' => 'Salma Farouk',
                'tax_amount' => 599.00,
                'paid_amount' => 599.00,
                'late_fee' => 599.00,
                'approved_flag' => false
            ]
        );
        RetailForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Forecasting cash 3 · Farid Rahal · Anchorlane'],
            [
                'money_title' => 'Retail Forecasting cash 3 · Farid Rahal · Anchorlane',
                'payer_name' => 'Farid Rahal',
                'tax_amount' => 623.00,
                'paid_amount' => 623.00,
                'late_fee' => 623.00,
                'approved_flag' => true
            ]
        );
        RetailForecastingCash::query()->updateOrCreate(
            ['money_title' => 'Retail Forecasting cash 4 · Amira Farouk · Anchorlane'],
            [
                'money_title' => 'Retail Forecasting cash 4 · Amira Farouk · Anchorlane',
                'payer_name' => 'Amira Farouk',
                'tax_amount' => 647.00,
                'paid_amount' => 647.00,
                'late_fee' => 647.00,
                'approved_flag' => false
            ]
        );
        RetailForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Forecasting crew 1 · Omar Rahal Anchorlane · Anchorlane'],
            [
                'crew_name' => 'Retail Forecasting crew 1 · Omar Rahal Anchorlane · Anchorlane',
                'role_title' => 'Doha Role title 1',
                'hours_week' => 29,
                'station_name' => 'Omar Rahal Anchorlane',
                'badge_code' => 'Doha Badge 1',
                'emergency_name' => 'Omar Rahal Anchorlane'
            ]
        );
        RetailForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Forecasting crew 2 · Layla Farouk Anchorlane · Anchorlane'],
            [
                'crew_name' => 'Retail Forecasting crew 2 · Layla Farouk Anchorlane · Anchorlane',
                'role_title' => 'Doha Role title 2',
                'hours_week' => 34,
                'station_name' => 'Layla Farouk Anchorlane',
                'badge_code' => 'Doha Badge 2',
                'emergency_name' => 'Layla Farouk Anchorlane'
            ]
        );
        RetailForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Forecasting crew 3 · Hassan Rahal Anchorlane · Anchorlane'],
            [
                'crew_name' => 'Retail Forecasting crew 3 · Hassan Rahal Anchorlane · Anchorlane',
                'role_title' => 'Doha Role title 3',
                'hours_week' => 39,
                'station_name' => 'Hassan Rahal Anchorlane',
                'badge_code' => 'Doha Badge 3',
                'emergency_name' => 'Hassan Rahal Anchorlane'
            ]
        );
        RetailForecastingCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Forecasting crew 4 · Yara Farouk Anchorlane · Anchorlane'],
            [
                'crew_name' => 'Retail Forecasting crew 4 · Yara Farouk Anchorlane · Anchorlane',
                'role_title' => 'Doha Role title 4',
                'hours_week' => 44,
                'station_name' => 'Yara Farouk Anchorlane',
                'badge_code' => 'Doha Badge 4',
                'emergency_name' => 'Yara Farouk Anchorlane'
            ]
        );
        RetailForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Forecasting supply 1 · Karim Rahal Anchorlane · Anchorlane'],
            [
                'supplier_name' => 'Retail Forecasting supply 1 · Karim Rahal Anchorlane · Anchorlane',
                'item_name' => 'Karim Rahal Anchorlane',
                'min_order' => 29,
                'contract_until' => '2026-12-01',
                'quality_ok' => true,
                'warehouse_name' => 'Karim Rahal Anchorlane'
            ]
        );
        RetailForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Forecasting supply 2 · Hiba Farouk Anchorlane · Anchorlane'],
            [
                'supplier_name' => 'Retail Forecasting supply 2 · Hiba Farouk Anchorlane · Anchorlane',
                'item_name' => 'Hiba Farouk Anchorlane',
                'min_order' => 34,
                'contract_until' => '2026-12-02',
                'quality_ok' => false,
                'warehouse_name' => 'Hiba Farouk Anchorlane'
            ]
        );
        RetailForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Forecasting supply 3 · Samir Rahal Anchorlane · Anchorlane'],
            [
                'supplier_name' => 'Retail Forecasting supply 3 · Samir Rahal Anchorlane · Anchorlane',
                'item_name' => 'Samir Rahal Anchorlane',
                'min_order' => 39,
                'contract_until' => '2026-12-03',
                'quality_ok' => true,
                'warehouse_name' => 'Samir Rahal Anchorlane'
            ]
        );
        RetailForecastingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Forecasting supply 4 · Dina Farouk Anchorlane · Anchorlane'],
            [
                'supplier_name' => 'Retail Forecasting supply 4 · Dina Farouk Anchorlane · Anchorlane',
                'item_name' => 'Dina Farouk Anchorlane',
                'min_order' => 44,
                'contract_until' => '2026-12-04',
                'quality_ok' => false,
                'warehouse_name' => 'Dina Farouk Anchorlane'
            ]
        );
        RetailForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Forecasting diary 1 · Rashid Rahal Anchorlane · Anchorlane'],
            [
                'entry_title' => 'Retail Forecasting diary 1 · Rashid Rahal Anchorlane · Anchorlane',
                'happened_at' => '2026-12-01 08:15:00',
                'owner_name' => 'Rashid Rahal Anchorlane',
                'follow_up_on' => '2026-12-01',
                'cost_impact' => 608.00,
                'diary_note' => 'Retail Forecasting diary 1 · Rashid Rahal Anchorlane · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 608.00 QAR. It belongs on the Diary · Anchorlane book and is not reused by another application.'
            ]
        );
        RetailForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Forecasting diary 2 · Salma Farouk Anchorlane · Anchorlane'],
            [
                'entry_title' => 'Retail Forecasting diary 2 · Salma Farouk Anchorlane · Anchorlane',
                'happened_at' => '2026-12-02 09:15:00',
                'owner_name' => 'Salma Farouk Anchorlane',
                'follow_up_on' => '2026-12-02',
                'cost_impact' => 632.00,
                'diary_note' => 'Retail Forecasting diary 2 · Salma Farouk Anchorlane · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 632.00 QAR. It belongs on the Diary · Anchorlane book and is not reused by another application.'
            ]
        );
        RetailForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Forecasting diary 3 · Farid Rahal Anchorlane · Anchorlane'],
            [
                'entry_title' => 'Retail Forecasting diary 3 · Farid Rahal Anchorlane · Anchorlane',
                'happened_at' => '2026-12-03 10:15:00',
                'owner_name' => 'Farid Rahal Anchorlane',
                'follow_up_on' => '2026-12-03',
                'cost_impact' => 656.00,
                'diary_note' => 'Retail Forecasting diary 3 · Farid Rahal Anchorlane · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 656.00 QAR. It belongs on the Diary · Anchorlane book and is not reused by another application.'
            ]
        );
        RetailForecastingDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Forecasting diary 4 · Amira Farouk Anchorlane · Anchorlane'],
            [
                'entry_title' => 'Retail Forecasting diary 4 · Amira Farouk Anchorlane · Anchorlane',
                'happened_at' => '2026-12-04 11:15:00',
                'owner_name' => 'Amira Farouk Anchorlane',
                'follow_up_on' => '2026-12-04',
                'cost_impact' => 680.00,
                'diary_note' => 'Retail Forecasting diary 4 · Amira Farouk Anchorlane · Anchorlane is a retail row for Anchorlane in Doha, Qatar. The amount on this row is 680.00 QAR. It belongs on the Diary · Anchorlane book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-forecasting-open'],
            [
                'title' => 'How Anchorlane opens Retail Forecasting',
                'excerpt' => 'Anchorlane keeps Retail Forecasting on one screen so a retail team in Doha can see jobs, stock, and cash together.',
                'body' => 'Anchorlane in Doha runs Retail Forecasting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-forecasting-monday'],
            [
                'title' => 'Retail Forecasting Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Forecasting, then Money · Anchorlane, then Diary · Anchorlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
