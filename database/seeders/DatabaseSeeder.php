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
                'phone' => '(512) 555-0974',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightspinekids.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0974',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@brightspinekids.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0974',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightspine Children\'s Specialty',
            'company_phone' => '(512) 555-0974',
            'company_email' => 'hello@brightspinekids.example',
            'whatsapp' => '15125550974',
            'service_area' => 'Austin, Round Rock, Cedar Park & Greater Austin',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Specialty Consult', 'sku' => 'BS-CON', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 310, 'stock_qty' => 999],
            ['name' => 'Infusion Therapy', 'sku' => 'BS-INF', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 1450, 'stock_qty' => 999],
            ['name' => 'Diagnostic Coord', 'sku' => 'BS-DXC', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 190, 'stock_qty' => 999],
            ['name' => 'Allergy / Immunology Visit', 'sku' => 'BS-ALG', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'GI Specialty Clinic', 'sku' => 'BS-GI', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Sibling Scheduling Block', 'sku' => 'BS-SIB', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Infusion Chair Kit', 'sku' => 'BS-ICK', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 55],
            ['name' => 'Allergy Vial Tray', 'sku' => 'BS-AVT', 'category' => 'supplies', 'unit_cost' => 45, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Ellis', 'email' => 'jordan@example.com', 'phone' => '(512) 555-8101', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78723', 'address' => '4900 Mueller Blvd'],
            ['name' => 'Mei Lin', 'email' => 'mei@roundrockpeds.example', 'phone' => '(512) 555-8110', 'company' => 'Round Rock Peds Specialty', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '2000 S Interstate 35'],
            ['name' => 'Carlos Mendoza', 'email' => 'ops@cedarparkchild.org', 'phone' => '(512) 555-8199', 'company' => 'Cedar Park Child Network', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '1401 Medical Parkway'],
            ['name' => 'Amelia Foster', 'email' => 'amelia.foster@example.com', 'phone' => '(737) 555-4188', 'company' => null, 'city' => 'Pflugerville', 'state' => 'TX', 'zip' => '78660', 'address' => '1601 E Pecan St'],
            ['name' => 'Noah Patel', 'email' => 'noah@austinspecialtykids.example', 'phone' => '(512) 555-4177', 'company' => 'Austin Specialty Kids Group', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2028 S Lamar Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Infusion — Ellis', 'service_type' => 'infusion', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 1450],
            ['customer' => 1, 'title' => 'Specialty consult — Round Rock Peds', 'service_type' => 'consult', 'status' => 'in_progress', 'sq_ft' => 45, 'quoted_amount' => 310],
            ['customer' => 2, 'title' => 'Allergy pathway — Cedar Park Child', 'service_type' => 'allergy', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'GI clinic — Foster', 'service_type' => 'gi', 'status' => 'completed', 'sq_ft' => 50, 'quoted_amount' => 360, 'final_amount' => 360],
            ['customer' => 4, 'title' => 'Sibling block — Austin Specialty Kids', 'service_type' => 'sibling', 'status' => 'invoiced', 'sq_ft' => 90, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Brightspine ERP.',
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
            ['title' => 'Infusion — Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'infusion',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Sibling block — Austin Specialty Kids'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'sibling',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Infusion Lot Checks Belong on the Chair Board',
                'excerpt' => 'Missing lots cancel therapy.',
                'cover' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightspine verifies inventory before start.",
            ],
            [
                'title' => 'Sibling Scheduling Without Chaos',
                'excerpt' => 'Multi-child days need one board.',
                'cover' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish prep tips for each child.",
            ],
            [
                'title' => 'Diagnostic Prep Families Can Trust',
                'excerpt' => 'NPO notes prevent remakes.',
                'cover' => 'https://images.unsplash.com/photo-1478144592103-22e98bdde893?auto=format&fit=crop&w=1200&q=80',
                'body' => "Diagnostic jobs attach arrival windows.",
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
            ['category' => 'issues', 'title' => 'Infusion chair kit stock zero', 'body' => "1. Pause non-urgent infusions.
2. Confirm open chairs holding kits.
3. Restock after count.
4. Adjust inventory."],
            ['category' => 'issues', 'title' => 'Allergy vial tray low', 'body' => "Check open immunotherapy visits. Restock after count. Note on supply board."],
            ['category' => 'guides', 'title' => 'First specialty consult checklist', 'body' => "1. Bring referral and growth chart.
2. List medications and allergies.
3. Note sibling needs.
4. Arrive 15 minutes early."],
            ['category' => 'guides', 'title' => 'From consult to infusion', 'body' => "Referral.
Consult.
Diagnostics.
Infusion.
Follow-up.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/families.
2. Create specialty cases.
3. Schedule infusions/sibling blocks.
4. Track kits and vials.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Infusion chair double-booked', 'body' => "Check appointment board for overlapping chairs. Move elective infusions."],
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
