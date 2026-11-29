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
                'phone' => '(828) 555-2904',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stillwire.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-2904',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@stillwire.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-2904',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stillwire Detox Travel',
            'company_phone' => '(828) 555-2904',
            'company_email' => 'hello@stillwire.example',
            'whatsapp' => '18285552904',
            'service_area' => 'Asheville, Blue Ridge & Southeast digital detox travel corridors',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Unplug Brief', 'sku' => 'SW-BRIEF', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 265, 'stock_qty' => 999],
            ['name' => 'Lodging Match Desk', 'sku' => 'SW-LODGE', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Retreat Stack', 'sku' => 'SW-RET', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'SW-KIT', 'category' => 'service', 'unit_cost' => 36, 'unit_price' => 80, 'stock_qty' => 999],
            ['name' => 'Transfer Logistics', 'sku' => 'SW-XFER', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 130, 'stock_qty' => 999],
            ['name' => 'Detox Credit Pack', 'sku' => 'SW-DETOX', 'category' => 'supplies', 'unit_cost' => 70, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Private Planner Add-On', 'sku' => 'SW-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 200, 'stock_qty' => 999],
            ['name' => 'Trip-Week Support Day', 'sku' => 'SW-SUP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 90, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Vargas', 'email' => 'helen@example.com', 'phone' => '(828) 555-3901', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '22 S Pack Square'],
            ['name' => 'Robert Hale', 'email' => 'robert@blueridgequiet.example', 'phone' => '(828) 555-3910', 'company' => 'Blue Ridge Quiet Collective', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 Cherry St'],
            ['name' => 'Patricia Chen', 'email' => 'ops@ridgeunplug.example', 'phone' => '(828) 555-3999', 'company' => 'Ridge Unplug Collective', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '200 Main St'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(828) 555-3188', 'company' => null, 'city' => 'Weaverville', 'state' => 'NC', 'zip' => '28787', 'address' => '222 Main St'],
            ['name' => 'Margaret Brooks', 'email' => 'margaret@stillwirenet.example', 'phone' => '(828) 555-3177', 'company' => 'Stillwire Network', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '300 Biltmore Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 265],
            ['customer' => 1, 'title' => 'Lodge - Blue Ridge', 'service_type' => 'lodge', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 450],
            ['customer' => 2, 'title' => 'Retreat - Ridge Unplug', 'service_type' => 'retreat', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 185],
            ['customer' => 3, 'title' => 'Kit - Ortiz', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 80, 'final_amount' => 80],
            ['customer' => 4, 'title' => 'Transfer - Stillwire Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 130, 'final_amount' => 130],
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
                    'notes' => 'Seeded demo job for Stillwire ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Brief - Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lodge - Blue Ridge'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lodge',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Unplug Briefs Need Lodging Windows on Day One',
                'excerpt' => 'A vague signal limit creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1448375240586-654809631973?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stillwire keeps retreat holds and kit counts on one Asheville board.",
            ],
            [
                'title' => 'Retreat Stacks Fail Without Quieter Backups',
                'excerpt' => 'A pin alone is not a detox plan.',
                'cover' => 'https://images.unsplash.com/photo-1518505052926-efa7a7a06ba5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Retreat jobs attach activity notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose analog kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per retreat.",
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
            ['category' => 'issues', 'title' => 'Lodging cancelled after retreat days locked', 'body' => "Open the lodging desk, hold retreat days, then update the trip with alternate cabins."],
            ['category' => 'issues', 'title' => 'Analog kit short mid-retreat', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First detox brief checklist', 'body' => "1. List signal limits and companions.
2. Note rest preferences.
3. Share lodging windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last screen-free evening', 'body' => "Brief.
Lodging match.
Retreat stack.
Kit routing.
Transfer logistics.
Trip-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create detox retreats.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-retreat', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
