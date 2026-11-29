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
                'phone' => '(512) 555-0187',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@apexiumvet.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0187',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'intake@apexiumvet.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0187',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Apexium Specialty Vet',
            'company_phone' => '(512) 555-0187',
            'company_email' => 'hello@apexiumvet.example',
            'whatsapp' => '15125550187',
            'service_area' => 'Austin, Round Rock, Cedar Park & Central Texas referrals',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Specialty Consult Hour', 'sku' => 'SP-CONSULT', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Soft-Tissue Surgery Block', 'sku' => 'SP-SX', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Ultrasound Slot', 'sku' => 'SP-US', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Anesthesia Pack', 'sku' => 'SUP-ANES', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'OR Instrument Tray (day)', 'sku' => 'EQ-OR', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 12],
            ['name' => 'Discharge Care Kit', 'sku' => 'SUP-DIS', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 38, 'stock_qty' => 80],
            ['name' => 'Imaging Contrast Kit', 'sku' => 'SUP-IMG', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Referral Admin Pack', 'sku' => 'DOC-REF', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2100 S Lamar Blvd'],
            ['name' => 'Dr. Priya Shah', 'email' => 'priya@southpawgp.com', 'phone' => '(512) 555-3310', 'company' => 'Southpaw GP Clinic', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4420 Manchaca Rd'],
            ['name' => 'Eli Vargas', 'email' => 'ops@roundrockanimal.com', 'phone' => '(512) 555-3399', 'company' => 'Round Rock Animal Hospital', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Main St'],
            ['name' => 'Sam Ortega', 'email' => 'sam.ortega@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '500 Discovery Blvd'],
            ['name' => 'Kim Lee', 'email' => 'kim@hillcountryvet.org', 'phone' => '(512) 555-3177', 'company' => 'Hill Country Vet Group', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78746', 'address' => '1200 Bee Cave Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Internal medicine — chronic GI', 'service_type' => 'internal', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 2100],
            ['customer' => 1, 'title' => 'Soft-tissue surgery — mass removal', 'service_type' => 'surgery', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Imaging — abdominal ultrasound', 'service_type' => 'imaging', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 780],
            ['customer' => 3, 'title' => 'Oncology consult — staging', 'service_type' => 'oncology', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 950, 'final_amount' => 930],
            ['customer' => 4, 'title' => 'Cardiology workup — murmur', 'service_type' => 'cardio', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 1400, 'final_amount' => 1360],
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
                    'notes' => 'Seeded demo job for Apexium ERP.',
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
            ['title' => 'Consult — Nora Hale GI case'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'OR block — Southpaw referral'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'surgery',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Referring Clinics Need in a Discharge Note',
                'excerpt' => 'Usable plans beat jargon dumps.',
                'cover' => 'https://images.unsplash.com/photo-1628009363072-b4428ed2f1f8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Apexium writes meds, monitoring, and recheck timing so GPs can continue care without a scavenger hunt.",
            ],
            [
                'title' => 'When Imaging Should Come Before Surgery',
                'excerpt' => 'Clinical questions first — then the scanner.',
                'cover' => 'https://images.unsplash.com/photo-1576201836106-db1758fd1c97?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach the question to every imaging request so reads are decision-ready.",
            ],
            [
                'title' => 'Talking Owners Through Specialty Cost Ranges',
                'excerpt' => 'Transparency reduces abandoned plans mid-workup.',
                'cover' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Estimates live on the case so finance surprises do not appear after anesthesia.",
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
            ['category' => 'issues', 'title' => 'Referring GP missing discharge packet', 'body' => "1. Resend packet from the case record.
2. Confirm email on the referral.
3. Add a callback note.
4. Verify med list matches label."],
            ['category' => 'issues', 'title' => 'OR delay due to incomplete labs', 'body' => "Hold the block, request missing labs, update the case timeline, and notify the owner with a new window."],
            ['category' => 'guides', 'title' => 'Owner prep for specialty consult', 'body' => "1. Bring prior records.
2. List current meds.
3. Fast if instructed.
4. Arrive 15 minutes early for intake."],
            ['category' => 'guides', 'title' => 'From referral to discharge', 'body' => "Referral received.
Intake.
Diagnostics.
Procedure if needed.
Discharge notes to GP.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients and referring clinics.
2. Create a specialty case.
3. Schedule consults and OR blocks.
4. Track inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'OR tray shows checked out after surgery', 'body' => "Return trays on completed cases. Adjust stock after count. Close open equipment holds."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
