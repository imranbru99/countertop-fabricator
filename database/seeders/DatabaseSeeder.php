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
                'phone' => '(512) 555-0421',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@slabforge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0421',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@slabforge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0421',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Slabforge Countertops',
            'company_phone' => '(512) 555-0421',
            'company_email' => 'hello@slabforge.example',
            'whatsapp' => '15125550421',
            'service_area' => 'Austin, Round Rock, Cedar Park, Georgetown & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Template Visit', 'sku' => 'CT-TMP', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Quartz Fabrication Day', 'sku' => 'CT-QZ', 'category' => 'service', 'unit_cost' => 480, 'unit_price' => 2200, 'stock_qty' => 999],
            ['name' => 'Granite Fabrication Day', 'sku' => 'CT-GR', 'category' => 'service', 'unit_cost' => 520, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Quartz Remnant Credit', 'sku' => 'SUP-QZ', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'Edge Polish Kit', 'sku' => 'SUP-EDGE', 'category' => 'supplies', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Seam Adhesive Kit', 'sku' => 'SUP-SEAM', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Sink Cutout Labor', 'sku' => 'CT-SINK', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Install Crew Half-Day', 'sku' => 'CT-INST', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 980, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Voss', 'email' => 'elena@hillcountrygc.example', 'phone' => '(512) 555-4401', 'company' => 'Hill Country GC', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1400 S Lamar'],
            ['name' => 'Marcus Chen', 'email' => 'marcus.chen@example.com', 'phone' => '(512) 555-4410', 'company' => null, 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '200 E Main'],
            ['name' => 'Priya Shah', 'email' => 'ops@cedarparkpm.example', 'phone' => '(512) 555-4499', 'company' => 'Cedar Park PM', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '100 Park St'],
            ['name' => 'Jonah Blake', 'email' => 'jonah.blake@example.com', 'phone' => '(512) 555-4188', 'company' => null, 'city' => 'Georgetown', 'state' => 'TX', 'zip' => '78626', 'address' => '500 Scenic Dr'],
            ['name' => 'Ava Ortega', 'email' => 'ava@austinrenov.example', 'phone' => '(512) 555-4177', 'company' => 'Austin Renov', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 S Congress'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Quartz island + perimeter — Hill Country GC', 'service_type' => 'quartz', 'status' => 'scheduled', 'sq_ft' => 68, 'quoted_amount' => 8400],
            ['customer' => 1, 'title' => 'Granite kitchen — Chen residence', 'service_type' => 'granite', 'status' => 'in_progress', 'sq_ft' => 52, 'quoted_amount' => 6200],
            ['customer' => 2, 'title' => 'Sintered outdoor bar — Cedar Park PM', 'service_type' => 'sintered', 'status' => 'quoted', 'sq_ft' => 24, 'quoted_amount' => 4800],
            ['customer' => 3, 'title' => 'Waterfall edge upgrade — Blake', 'service_type' => 'edge', 'status' => 'completed', 'sq_ft' => 18, 'quoted_amount' => 2100, 'final_amount' => 2050],
            ['customer' => 4, 'title' => 'Template + install — Austin Renov', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 44, 'quoted_amount' => 7200, 'final_amount' => 7100],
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
                    'notes' => 'Seeded demo job for Slabforge ERP.',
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
            ['title' => 'Template — Hill Country island'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'template',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install — Chen granite'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Seam Maps Belong on Every Island Quote',
                'excerpt' => 'Guesswork shows under afternoon light.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Slabforge sketches seams before the saw so Austin islands do not get a surprise joint.",
            ],
            [
                'title' => 'Quartz Lot Numbers Save Remodel Callbacks',
                'excerpt' => 'Matching a remnant later is luck.',
                'cover' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We store slab lots on the job so repairs and add-ons match.",
            ],
            [
                'title' => 'Template Days That Protect Cabinet Tops',
                'excerpt' => 'Measure twice, cut once — digitally.',
                'cover' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1200&q=80',
                'body' => "Templates capture appliance models and overhangs before fabrication.",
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
            ['category' => 'issues', 'title' => 'Seam visible after install', 'body' => "1. Check lighting angles.
2. Review approved seam map.
3. Recolor or re-set if needed.
4. Photograph punch fix."],
            ['category' => 'issues', 'title' => 'Sink cutout too tight', 'body' => "Verify template vs sink model. Adjust cutout and polish edges before final set."],
            ['category' => 'guides', 'title' => 'Homeowner prep for template day', 'body' => "1. Cabinets set and level.
2. Sink/faucet models known.
3. Clear counter area.
4. Share gate codes."],
            ['category' => 'guides', 'title' => 'From template to install', 'body' => "Template.
Material select.
Fabricate.
Polish.
Install.
Punch.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a slab job.
3. Schedule template/install.
4. Track material lots.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Quartz remnant stock shows zero', 'body' => "Recount shop remnants. Adjust inventory. Link lots to open jobs."],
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
