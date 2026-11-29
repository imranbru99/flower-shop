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
                'phone' => '(843) 555-0324',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bloomwrightflorist.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(843) 555-0324',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@bloomwrightflorist.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(843) 555-0324',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bloomwright Florist',
            'company_phone' => '(843) 555-0324',
            'company_email' => 'hello@bloomwrightflorist.example',
            'whatsapp' => '18435550324',
            'service_area' => 'Charleston, Mount Pleasant, James Island, Folly Beach & greater Lowcountry',
            'tax_rate' => '9.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Classic Bouquet', 'sku' => 'FL-BQ-01', 'category' => 'retail', 'unit_cost' => 18, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Wedding Consult Deposit', 'sku' => 'FL-WED-DEP', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Office Subscription (4 wk)', 'sku' => 'FL-SUB-4', 'category' => 'package', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 30],
            ['name' => 'Sympathy Standing Spray', 'sku' => 'FL-SYM-1', 'category' => 'retail', 'unit_cost' => 45, 'unit_price' => 145, 'stock_qty' => 20],
            ['name' => 'Event Centerpiece Pack', 'sku' => 'FL-EVT-6', 'category' => 'package', 'unit_cost' => 90, 'unit_price' => 320, 'stock_qty' => 15],
            ['name' => 'Same-Day Delivery Fee', 'sku' => 'FL-DEL', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Vase Rental Credit', 'sku' => 'FL-VASE', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 80],
            ['name' => 'Premium Bridal Bouquet', 'sku' => 'FL-BRD-1', 'category' => 'retail', 'unit_cost' => 60, 'unit_price' => 220, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Avery Collins', 'email' => 'avery@kingstreetweddings.example', 'phone' => '(843) 555-3501', 'company' => 'King Street Weddings', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29401', 'address' => '200 Meeting St'],
            ['name' => 'Jordan Lee', 'email' => 'jordan.lee@example.com', 'phone' => '(843) 555-3510', 'company' => null, 'city' => 'Mount Pleasant', 'state' => 'SC', 'zip' => '29464', 'address' => '900 Houston Northcutt'],
            ['name' => 'Samira Haddad', 'email' => 'samira@harboroffice.example', 'phone' => '(843) 555-3599', 'company' => 'Harbor Office Collective', 'city' => 'Charleston', 'state' => 'SC', 'zip' => '29403', 'address' => '75 Calhoun St'],
            ['name' => 'Riley Chen', 'email' => 'riley.chen@example.com', 'phone' => '(843) 555-3188', 'company' => null, 'city' => 'James Island', 'state' => 'SC', 'zip' => '29412', 'address' => '1500 Fort Johnson'],
            ['name' => 'Morgan Blake', 'email' => 'morgan@follyevents.example', 'phone' => '(843) 555-3177', 'company' => 'Folly Events Co', 'city' => 'Folly Beach', 'state' => 'SC', 'zip' => '29439', 'address' => '50 Center St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding install — Collins', 'service_type' => 'wedding', 'status' => 'scheduled', 'sq_ft' => 120, 'quoted_amount' => 4800],
            ['customer' => 1, 'title' => 'Subscription — Harbor Office', 'service_type' => 'subscription', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 220],
            ['customer' => 2, 'title' => 'Daily bouquet — Lee', 'service_type' => 'daily', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 55],
            ['customer' => 3, 'title' => 'Sympathy — Chen family', 'service_type' => 'funeral', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 290, 'final_amount' => 285],
            ['customer' => 4, 'title' => 'Event install — Folly Events', 'service_type' => 'event', 'status' => 'invoiced', 'sq_ft' => 24, 'quoted_amount' => 1600, 'final_amount' => 1600],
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
                    'notes' => 'Seeded demo job for Bloomwright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.00/100), 2) : 0,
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
            ['title' => 'Wedding consult — Collins'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install call time — Folly'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Stem Budgets That Survive Venue Changes',
                'excerpt' => 'Counts before deposits.',
                'cover' => 'https://images.unsplash.com/photo-1490750967868-88aa4486c946?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bloomwright attaches stem lists to every wedding job so substitutions are planned, not panicked.",
            ],
            [
                'title' => 'Subscription Pauses Without Lost Cooler Space',
                'excerpt' => 'Pause rules in writing.',
                'cover' => 'https://images.unsplash.com/photo-1487530811176-3780da1762ab?auto=format&fit=crop&w=1200&q=80',
                'body' => "We check capacity before the next pull so offices are not surprised by empty vases.",
            ],
            [
                'title' => 'Same-Day Routes With Photo Proof',
                'excerpt' => 'Drivers confirm drop-off.',
                'cover' => 'https://images.unsplash.com/photo-1563241527-3004b7be0ffd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Delivery runs store time blocks and door photos on the order.",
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
            ['category' => 'issues', 'title' => 'Wedding palette changed after deposit', 'body' => "1. Review the signed stem budget.
2. Price the delta.
3. Confirm substitutions in writing.
4. Update the job record."],
            ['category' => 'issues', 'title' => 'Subscription delivered wilting stems', 'body' => "Check cooler logs, replace per policy, and note the cooler temp reading on the ticket."],
            ['category' => 'guides', 'title' => 'Wedding consult prep checklist', 'body' => "1. Share venue photos.
2. Bring palette references.
3. Confirm guest count.
4. Note install access hours."],
            ['category' => 'guides', 'title' => 'From order to doorstep', 'body' => "Confirm address.
Pull stems.
Assign driver.
Photo drop-off.
Close ticket."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a floral order.
3. Schedule installs.
4. Track cooler inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: events, inventory, invoices, scheduling.
Staff: pulls, deliveries, and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Cooler stock shows zero mid-morning', 'body' => "Recount buckets, receive wholesale invoices, and adjust SKUs before the next pull."],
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
