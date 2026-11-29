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
                'phone' => '(928) 555-2604',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@askmere.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(928) 555-2604',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@askmere.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(928) 555-2604',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Askmere Proposal Journeys',
            'company_phone' => '(928) 555-2604',
            'company_email' => 'hello@askmere.example',
            'whatsapp' => '19285552604',
            'service_area' => 'Sedona, Verde Valley & northern Arizona proposal trip corridors',
            'tax_rate' => '8.05',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Secrecy Brief', 'sku' => 'AM-BRIEF', 'category' => 'service', 'unit_cost' => 32, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Overlook Match Desk', 'sku' => 'AM-OVER', 'category' => 'service', 'unit_cost' => 26, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Moment Stack', 'sku' => 'AM-MOM', 'category' => 'service', 'unit_cost' => 36, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Kit Routing', 'sku' => 'AM-KIT', 'category' => 'service', 'unit_cost' => 44, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Lodging Logistics', 'sku' => 'AM-LODGE', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Proposal Credit Pack', 'sku' => 'AM-PROP', 'category' => 'supplies', 'unit_cost' => 70, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Private Planner Add-On', 'sku' => 'AM-PRIV', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Proposal-Day Support Block', 'sku' => 'AM-SUP', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 110, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(928) 555-3601', 'company' => null, 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86336', 'address' => '336 State Route 179'],
            ['name' => 'Marcus Hale', 'email' => 'marcus@redrockclub.example', 'phone' => '(928) 555-3610', 'company' => 'Red Rock Club', 'city' => 'Flagstaff', 'state' => 'AZ', 'zip' => '86001', 'address' => '101 N Leroux St'],
            ['name' => 'Priya Chen', 'email' => 'ops@canyonserve.example', 'phone' => '(928) 555-3699', 'company' => 'Canyon Serve Collective', 'city' => 'Cottonwood', 'state' => 'AZ', 'zip' => '86326', 'address' => '200 Main St'],
            ['name' => 'Daniel Ortiz', 'email' => 'daniel.ortiz@example.com', 'phone' => '(928) 555-3188', 'company' => null, 'city' => 'Prescott', 'state' => 'AZ', 'zip' => '86301', 'address' => '222 S Cortez St'],
            ['name' => 'Aya Brooks', 'email' => 'aya@askmerenet.example', 'phone' => '(928) 555-3177', 'company' => 'Askmere Network', 'city' => 'Sedona', 'state' => 'AZ', 'zip' => '86351', 'address' => '70 Bell Rock Plaza'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Vargas', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 275],
            ['customer' => 1, 'title' => 'Overlook - Red Rock', 'service_type' => 'overlook', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 450],
            ['customer' => 2, 'title' => 'Moment - Canyon Serve', 'service_type' => 'moment', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 210],
            ['customer' => 3, 'title' => 'Kit - Ortiz', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Lodge - Askmere Net', 'service_type' => 'lodge', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 160, 'final_amount' => 160],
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
                    'notes' => 'Seeded demo job for Askmere ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.05/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.05/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.05/100), 2) : 0,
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
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Overlook - Red Rock'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'overlook',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Secrecy Briefs Need Overlook Windows on Day One',
                'excerpt' => 'A vague trail list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=1200&q=80',
                'body' => "Askmere keeps ring holds and kit counts on one Sedona board.",
            ],
            [
                'title' => 'Moment Stacks Fail Without Backup Overlooks',
                'excerpt' => 'A pin alone is not a proposal plan.',
                'cover' => 'https://images.unsplash.com/photo-1532330393423-21c55b2767c6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Moment jobs attach photographer notes before tickets lock.",
            ],
            [
                'title' => 'Kit Routing Needs Inventory Credits',
                'excerpt' => 'Group chats lose ring-box staging.',
                'cover' => 'https://images.unsplash.com/photo-1445307806294-bff7f67ff645?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs publish credits per trip.",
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
            ['category' => 'issues', 'title' => 'Overlook crowded after lodging locked', 'body' => "Open the overlook desk, hold lodging, then update the trip with alternate spots."],
            ['category' => 'issues', 'title' => 'Proposal kit short mid-day', 'body' => "Pull the kit board, reissue kit notes, then confirm with the field desk."],
            ['category' => 'guides', 'title' => 'First proposal brief checklist', 'body' => "1. List dates and cover story.
2. Note partner preferences.
3. Share overlook windows.
4. Flag kit budget band."],
            ['category' => 'guides', 'title' => 'From brief to last ring moment', 'body' => "Brief.
Overlook match.
Moment stack.
Kit routing.
Lodging logistics.
Proposal-day support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add proposers.
2. Create proposal trips.
3. Schedule briefs.
4. Track kit packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and proposer updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-proposal', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
