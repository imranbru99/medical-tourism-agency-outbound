<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(713) 555-1504',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@crosscareoutbound.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-1504',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cases@crosscareoutbound.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-1504',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Crosscare Outbound Medical Travel',
            'company_phone' => '(713) 555-1504',
            'company_email' => 'hello@crosscareoutbound.example',
            'whatsapp' => '17135551504',
            'service_area' => 'Houston metro outbound cases & partner hospital corridors abroad',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Case Brief', 'sku' => 'CC-BRIEF', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Hospital Match Desk', 'sku' => 'CC-MATCH', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Travel Itinerary Stack', 'sku' => 'CC-TRAV', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Records Packet Routing', 'sku' => 'CC-REC', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Companion Logistics', 'sku' => 'CC-COMP', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Document Credit Pack', 'sku' => 'CC-DOC', 'category' => 'supplies', 'unit_cost' => 80, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Interpreter Add-On', 'sku' => 'CC-INT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'CC-SUP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Daniel Ruiz', 'email' => 'daniel@example.com', 'phone' => '(713) 555-3301', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '1200 Smith St'],
            ['name' => 'Sofia Patel', 'email' => 'sofia@bayoucare.example', 'phone' => '(713) 555-3310', 'company' => 'Bayou Care Club', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77098', 'address' => '4200 Westheimer Rd'],
            ['name' => 'Omar Hassan', 'email' => 'ops@energycorridor.example', 'phone' => '(713) 555-3399', 'company' => 'Energy Corridor Collective', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77077', 'address' => '14701 St Marys Ln'],
            ['name' => 'Grace Lee', 'email' => 'grace.lee@example.com', 'phone' => '(713) 555-3188', 'company' => null, 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77478', 'address' => '2245 Texas Dr'],
            ['name' => 'Ben Carter', 'email' => 'ben@gulfmedical.example', 'phone' => '(713) 555-3177', 'company' => 'Gulf Medical Network', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77030', 'address' => '6550 Fannin St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Ruiz', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 450],
            ['customer' => 1, 'title' => 'Match - Bayou Care', 'service_type' => 'match', 'status' => 'in_progress', 'sq_ft' => 14, 'quoted_amount' => 680],
            ['customer' => 2, 'title' => 'Travel - Energy Corridor', 'service_type' => 'travel', 'status' => 'quoted', 'sq_ft' => 16, 'quoted_amount' => 520],
            ['customer' => 3, 'title' => 'Records - Lee', 'service_type' => 'records', 'status' => 'completed', 'sq_ft' => 5, 'quoted_amount' => 180, 'final_amount' => 180],
            ['customer' => 4, 'title' => 'Companion - Gulf Medical', 'service_type' => 'companion', 'status' => 'invoiced', 'sq_ft' => 10, 'quoted_amount' => 240, 'final_amount' => 240],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Crosscare ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Brief - Ruiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Match - Bayou Care'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Case Briefs Need Hospital Windows on Day One',
                'excerpt' => 'A vague destination list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1515542622106-78bda8ba0e5d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Crosscare keeps clearance notes and flight holds on one Houston board.",
            ],
            [
                'title' => 'Travel Itineraries Fail Without Recovery Buffers',
                'excerpt' => 'A flight alone is not a medical trip plan.',
                'cover' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1200&q=80',
                'body' => "Travel jobs attach visa notes before tickets lock.",
            ],
            [
                'title' => 'Records Routing Needs Courier Credits',
                'excerpt' => 'Group chats lose imaging discs.',
                'cover' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Records jobs publish credits per case.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Hospital clearance delayed after flights booked', 'body' => "Open the match desk, hold travel, then update the case with alternate facilities."],
            ['category' => 'issues', 'title' => 'Records packet missing mid-trip', 'body' => "Pull the records routing board, reissue courier notes, then confirm with the hospital."],
            ['category' => 'guides', 'title' => 'First outbound case brief checklist', 'body' => "1. List procedure and destinations.
2. Note companion count.
3. Share hospital windows.
4. Flag travel budget band."],
            ['category' => 'guides', 'title' => 'From brief to return flight', 'body' => "Brief.
Hospital match.
Travel itinerary.
Records packets.
Companion logistics.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create outbound cases.
3. Schedule briefs.
4. Track document packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: case status and patient updates."],
            ['category' => 'troubleshoot', 'title' => 'Document inventory shows zero mid-case', 'body' => "Reconcile issued packs against open cases, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
