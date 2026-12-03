<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PayrollManufacturingRecord;
use App\Models\PayrollManufacturingParty;
use App\Models\PayrollManufacturingCash;
use App\Models\PayrollManufacturingCrew;
use App\Models\PayrollManufacturingSupply;
use App\Models\PayrollManufacturingDiary;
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
                'name' => 'Anchorhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000177',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payroll-manufacturing.test'],
            [
                'name' => 'Hana Tran Anchorhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000001771',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payroll-manufacturing.test'],
            [
                'name' => 'Kenji Nguyen Anchorhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000001772',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Anchorhouse',
            'legal_name' => 'Anchorhouse Payroll Manufacturing',
            'tagline' => 'Payroll Manufacturing in Singapore',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '277 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000177',
            'company_email' => 'hello@payroll-manufacturing.test',
            'whatsapp' => '6500000177',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'ANCH-0177',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PayrollManufacturingRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Manufacturing record 1 · Hana Tran Anchorhouse · Anchorhouse'],
            [
                'pay_period' => 'Payroll Manufacturing record 1 · Hana Tran Anchorhouse · Anchorhouse',
                'worker_name' => 'Hana Tran Anchorhouse',
                'hours_worked' => 3403.00,
                'machine_code' => 'Singapore Machine 1',
                'owner_name' => 'Hana Tran Anchorhouse',
                'handler_name' => 'Hana Tran Anchorhouse'
            ]
        );
        PayrollManufacturingRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Manufacturing record 2 · Kenji Nguyen Anchorhouse · Anchorhouse'],
            [
                'pay_period' => 'Payroll Manufacturing record 2 · Kenji Nguyen Anchorhouse · Anchorhouse',
                'worker_name' => 'Kenji Nguyen Anchorhouse',
                'hours_worked' => 3427.00,
                'machine_code' => 'Singapore Machine 2',
                'owner_name' => 'Kenji Nguyen Anchorhouse',
                'handler_name' => 'Kenji Nguyen Anchorhouse'
            ]
        );
        PayrollManufacturingRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Manufacturing record 3 · Mei Tran Anchorhouse · Anchorhouse'],
            [
                'pay_period' => 'Payroll Manufacturing record 3 · Mei Tran Anchorhouse · Anchorhouse',
                'worker_name' => 'Mei Tran Anchorhouse',
                'hours_worked' => 3451.00,
                'machine_code' => 'Singapore Machine 3',
                'owner_name' => 'Mei Tran Anchorhouse',
                'handler_name' => 'Mei Tran Anchorhouse'
            ]
        );
        PayrollManufacturingRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Manufacturing record 4 · Sora Nguyen Anchorhouse · Anchorhouse'],
            [
                'pay_period' => 'Payroll Manufacturing record 4 · Sora Nguyen Anchorhouse · Anchorhouse',
                'worker_name' => 'Sora Nguyen Anchorhouse',
                'hours_worked' => 3475.00,
                'machine_code' => 'Singapore Machine 4',
                'owner_name' => 'Sora Nguyen Anchorhouse',
                'handler_name' => 'Sora Nguyen Anchorhouse'
            ]
        );
        PayrollManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Manufacturing party 1 · Minh Tran Anchorhouse · Anchorhouse'],
            [
                'account_name' => 'Payroll Manufacturing party 1 · Minh Tran Anchorhouse · Anchorhouse',
                'contact_name' => 'Minh Tran Anchorhouse',
                'city_name' => 'Minh Tran Anchorhouse',
                'account_note' => 'Payroll Manufacturing party 1 · Minh Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3414.00 SGD. It belongs on the Accounts · Payroll Manufacturing book and is not reused by another application.',
                'money_amount' => 3414.00,
                'approved_flag' => true
            ]
        );
        PayrollManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Manufacturing party 2 · Aya Nguyen Anchorhouse · Anchorhouse'],
            [
                'account_name' => 'Payroll Manufacturing party 2 · Aya Nguyen Anchorhouse · Anchorhouse',
                'contact_name' => 'Aya Nguyen Anchorhouse',
                'city_name' => 'Aya Nguyen Anchorhouse',
                'account_note' => 'Payroll Manufacturing party 2 · Aya Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3438.00 SGD. It belongs on the Accounts · Payroll Manufacturing book and is not reused by another application.',
                'money_amount' => 3438.00,
                'approved_flag' => false
            ]
        );
        PayrollManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Manufacturing party 3 · Wei Tran Anchorhouse · Anchorhouse'],
            [
                'account_name' => 'Payroll Manufacturing party 3 · Wei Tran Anchorhouse · Anchorhouse',
                'contact_name' => 'Wei Tran Anchorhouse',
                'city_name' => 'Wei Tran Anchorhouse',
                'account_note' => 'Payroll Manufacturing party 3 · Wei Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3462.00 SGD. It belongs on the Accounts · Payroll Manufacturing book and is not reused by another application.',
                'money_amount' => 3462.00,
                'approved_flag' => true
            ]
        );
        PayrollManufacturingParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Manufacturing party 4 · Haruto Nguyen Anchorhouse · Anchorhouse'],
            [
                'account_name' => 'Payroll Manufacturing party 4 · Haruto Nguyen Anchorhouse · Anchorhouse',
                'contact_name' => 'Haruto Nguyen Anchorhouse',
                'city_name' => 'Haruto Nguyen Anchorhouse',
                'account_note' => 'Payroll Manufacturing party 4 · Haruto Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3486.00 SGD. It belongs on the Accounts · Payroll Manufacturing book and is not reused by another application.',
                'money_amount' => 3486.00,
                'approved_flag' => false
            ]
        );
        PayrollManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Payroll Manufacturing cash 1 · Linh Tran Anchorhouse · Anchorhouse'],
            [
                'payer_name' => 'Payroll Manufacturing cash 1 · Linh Tran Anchorhouse · Anchorhouse',
                'issued_on' => '2026-12-16',
                'net_amount' => 3425.00,
                'tax_amount' => 3425.00,
                'chase_on' => '2026-12-16',
                'currency_code' => 'Singapore Currency 1'
            ]
        );
        PayrollManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Payroll Manufacturing cash 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse'],
            [
                'payer_name' => 'Payroll Manufacturing cash 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse',
                'issued_on' => '2026-12-17',
                'net_amount' => 3449.00,
                'tax_amount' => 3449.00,
                'chase_on' => '2026-12-17',
                'currency_code' => 'Singapore Currency 2'
            ]
        );
        PayrollManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Payroll Manufacturing cash 3 · An Tran Anchorhouse · Anchorhouse'],
            [
                'payer_name' => 'Payroll Manufacturing cash 3 · An Tran Anchorhouse · Anchorhouse',
                'issued_on' => '2026-12-18',
                'net_amount' => 3473.00,
                'tax_amount' => 3473.00,
                'chase_on' => '2026-12-18',
                'currency_code' => 'Singapore Currency 3'
            ]
        );
        PayrollManufacturingCash::query()->updateOrCreate(
            ['payer_name' => 'Payroll Manufacturing cash 4 · Riku Nguyen Anchorhouse · Anchorhouse'],
            [
                'payer_name' => 'Payroll Manufacturing cash 4 · Riku Nguyen Anchorhouse · Anchorhouse',
                'issued_on' => '2026-12-19',
                'net_amount' => 3497.00,
                'tax_amount' => 3497.00,
                'chase_on' => '2026-12-19',
                'currency_code' => 'Singapore Currency 4'
            ]
        );
        PayrollManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Payroll Manufacturing crew 1 · Hana Tran Anchorhouse · Anchorhouse'],
            [
                'role_title' => 'Payroll Manufacturing crew 1 · Hana Tran Anchorhouse · Anchorhouse',
                'shift_name' => 'open',
                'phone_no' => 'Singapore Phone 1',
                'badge_code' => 'Singapore Badge 1',
                'crew_note' => 'Payroll Manufacturing crew 1 · Hana Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3436.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'language_name' => 'Hana Tran Anchorhouse'
            ]
        );
        PayrollManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Payroll Manufacturing crew 2 · Kenji Nguyen Anchorhouse · Anchorhouse'],
            [
                'role_title' => 'Payroll Manufacturing crew 2 · Kenji Nguyen Anchorhouse · Anchorhouse',
                'shift_name' => 'mid',
                'phone_no' => 'Singapore Phone 2',
                'badge_code' => 'Singapore Badge 2',
                'crew_note' => 'Payroll Manufacturing crew 2 · Kenji Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3460.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'language_name' => 'Kenji Nguyen Anchorhouse'
            ]
        );
        PayrollManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Payroll Manufacturing crew 3 · Mei Tran Anchorhouse · Anchorhouse'],
            [
                'role_title' => 'Payroll Manufacturing crew 3 · Mei Tran Anchorhouse · Anchorhouse',
                'shift_name' => 'close',
                'phone_no' => 'Singapore Phone 3',
                'badge_code' => 'Singapore Badge 3',
                'crew_note' => 'Payroll Manufacturing crew 3 · Mei Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3484.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'language_name' => 'Mei Tran Anchorhouse'
            ]
        );
        PayrollManufacturingCrew::query()->updateOrCreate(
            ['role_title' => 'Payroll Manufacturing crew 4 · Sora Nguyen Anchorhouse · Anchorhouse'],
            [
                'role_title' => 'Payroll Manufacturing crew 4 · Sora Nguyen Anchorhouse · Anchorhouse',
                'shift_name' => 'night',
                'phone_no' => 'Singapore Phone 4',
                'badge_code' => 'Singapore Badge 4',
                'crew_note' => 'Payroll Manufacturing crew 4 · Sora Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3508.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'language_name' => 'Sora Nguyen Anchorhouse'
            ]
        );
        PayrollManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Payroll Manufacturing supply 1 · Minh Tran Anchorhouse · Anchorhouse'],
            [
                'item_name' => 'Payroll Manufacturing supply 1 · Minh Tran Anchorhouse · Anchorhouse',
                'sku_code' => 'Singapore Supplier SKU 1',
                'next_delivery' => '2026-12-16',
                'preferred' => true,
                'min_order' => 89,
                'quality_ok' => true
            ]
        );
        PayrollManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Payroll Manufacturing supply 2 · Aya Nguyen Anchorhouse · Anchorhouse'],
            [
                'item_name' => 'Payroll Manufacturing supply 2 · Aya Nguyen Anchorhouse · Anchorhouse',
                'sku_code' => 'Singapore Supplier SKU 2',
                'next_delivery' => '2026-12-17',
                'preferred' => false,
                'min_order' => 4,
                'quality_ok' => false
            ]
        );
        PayrollManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Payroll Manufacturing supply 3 · Wei Tran Anchorhouse · Anchorhouse'],
            [
                'item_name' => 'Payroll Manufacturing supply 3 · Wei Tran Anchorhouse · Anchorhouse',
                'sku_code' => 'Singapore Supplier SKU 3',
                'next_delivery' => '2026-12-18',
                'preferred' => true,
                'min_order' => 9,
                'quality_ok' => true
            ]
        );
        PayrollManufacturingSupply::query()->updateOrCreate(
            ['item_name' => 'Payroll Manufacturing supply 4 · Haruto Nguyen Anchorhouse · Anchorhouse'],
            [
                'item_name' => 'Payroll Manufacturing supply 4 · Haruto Nguyen Anchorhouse · Anchorhouse',
                'sku_code' => 'Singapore Supplier SKU 4',
                'next_delivery' => '2026-12-19',
                'preferred' => false,
                'min_order' => 14,
                'quality_ok' => false
            ]
        );
        PayrollManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Payroll Manufacturing diary 1 · Linh Tran Anchorhouse · Anchorhouse'],
            [
                'next_step' => 'Payroll Manufacturing diary 1 · Linh Tran Anchorhouse · Anchorhouse',
                'diary_note' => 'Payroll Manufacturing diary 1 · Linh Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3458.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'happened_on' => '2026-12-16',
                'happened_at' => '2026-12-16 08:15:00',
                'entry_body' => 'Payroll Manufacturing diary 1 · Linh Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3458.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'public_flag' => true
            ]
        );
        PayrollManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Payroll Manufacturing diary 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse'],
            [
                'next_step' => 'Payroll Manufacturing diary 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse',
                'diary_note' => 'Payroll Manufacturing diary 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3482.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'happened_on' => '2026-12-17',
                'happened_at' => '2026-12-17 09:15:00',
                'entry_body' => 'Payroll Manufacturing diary 2 · Jiwoo Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3482.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'public_flag' => false
            ]
        );
        PayrollManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Payroll Manufacturing diary 3 · An Tran Anchorhouse · Anchorhouse'],
            [
                'next_step' => 'Payroll Manufacturing diary 3 · An Tran Anchorhouse · Anchorhouse',
                'diary_note' => 'Payroll Manufacturing diary 3 · An Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3506.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'happened_on' => '2026-12-18',
                'happened_at' => '2026-12-18 10:15:00',
                'entry_body' => 'Payroll Manufacturing diary 3 · An Tran Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3506.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'public_flag' => true
            ]
        );
        PayrollManufacturingDiary::query()->updateOrCreate(
            ['next_step' => 'Payroll Manufacturing diary 4 · Riku Nguyen Anchorhouse · Anchorhouse'],
            [
                'next_step' => 'Payroll Manufacturing diary 4 · Riku Nguyen Anchorhouse · Anchorhouse',
                'diary_note' => 'Payroll Manufacturing diary 4 · Riku Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3530.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 11:15:00',
                'entry_body' => 'Payroll Manufacturing diary 4 · Riku Nguyen Anchorhouse · Anchorhouse is a manufacturing row for Anchorhouse in Singapore, Singapore. The amount on this row is 3530.00 SGD. It belongs on the Diary · Anchorhouse book and is not reused by another application.',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payroll-manufacturing-open'],
            [
                'title' => 'How Anchorhouse opens Payroll Manufacturing',
                'excerpt' => 'Payroll Manufacturing is the operating desk Anchorhouse uses in Singapore for manufacturing work: customers, stock, money, and the people on the plant.',
                'body' => 'Anchorhouse in Singapore runs Payroll Manufacturing from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payroll-manufacturing-monday'],
            [
                'title' => 'Payroll Manufacturing Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Payroll Manufacturing, then Money · Anchorhouse, then Diary · Anchorhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
