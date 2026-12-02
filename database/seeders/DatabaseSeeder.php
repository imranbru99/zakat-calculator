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
                'phone' => '(303) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        $this->call(DeskSeeder::class);

        User::query()->updateOrCreate(
            ['email' => 'manager@slatepeakasbestos.com'],
            [
                'name' => 'Elena Vasquez',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@slatepeakasbestos.com'],
            [
                'name' => 'Jonah Pierce',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Slatepeak Asbestos Lab',
            'company_phone' => '(303) 555-0188',
            'company_email' => 'hello@slatepeakasbestos.com',
            'whatsapp' => '13035550188',
            'service_area' => 'Denver, Boulder, Aurora, Fort Collins & Front Range',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'PCM Air Cassette Pack (50)', 'sku' => 'AIR-PCM-50', 'category' => 'sampling', 'unit_cost' => 42, 'unit_price' => 95, 'stock_qty' => 36, 'unit' => 'pack'],
            ['name' => 'Bulk Sample Bag Kit', 'sku' => 'BLK-BAG-25', 'category' => 'sampling', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 60, 'unit' => 'kit'],
            ['name' => 'HEPA Filter Cartridge', 'sku' => 'PPE-HEPA-1', 'category' => 'ppe', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 120, 'unit' => 'each'],
            ['name' => 'Tyvek Coverall (XL)', 'sku' => 'PPE-TYV-XL', 'category' => 'ppe', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 200, 'unit' => 'each'],
            ['name' => 'Respirator Cartridge Pair', 'sku' => 'PPE-RESP-P', 'category' => 'ppe', 'unit_cost' => 9, 'unit_price' => 22, 'stock_qty' => 85, 'unit' => 'pair'],
            ['name' => 'PLM Analysis — Standard', 'sku' => 'LAB-PLM-STD', 'category' => 'lab', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999, 'unit' => 'sample'],
            ['name' => 'PLM Analysis — Rush', 'sku' => 'LAB-PLM-RSH', 'category' => 'lab', 'unit_cost' => 28, 'unit_price' => 85, 'stock_qty' => 999, 'unit' => 'sample'],
            ['name' => 'TEM Air Analysis', 'sku' => 'LAB-TEM-AIR', 'category' => 'lab', 'unit_cost' => 65, 'unit_price' => 165, 'stock_qty' => 999, 'unit' => 'sample'],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@peakviewgc.com', 'phone' => '(303) 555-2201', 'company' => 'Peakview General Contractors', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 17th St'],
            ['name' => 'Tom Bridger', 'email' => 'tom@boulderfacilities.edu', 'phone' => '(303) 555-2210', 'company' => 'Boulder Campus Facilities', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '914 Broadway'],
            ['name' => 'Sara Okonkwo', 'email' => 'sara@auroramuni.gov', 'phone' => '(303) 555-2299', 'company' => 'City of Aurora Public Works', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '15151 E Alameda Pkwy'],
            ['name' => 'Derek Holt', 'email' => 'derek.holt@example.com', 'phone' => '(970) 555-2188', 'company' => null, 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80525', 'address' => '412 W Mountain Ave'],
            ['name' => 'Priya Nair', 'email' => 'priya@ridgewoodmgt.com', 'phone' => '(303) 555-2177', 'company' => 'Ridgewood Property Management', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2855 Welton St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Warehouse pre-demo asbestos survey', 'service_type' => 'pre_demo', 'status' => 'scheduled', 'sq_ft' => 28000, 'quoted_amount' => 4850],
            ['customer' => 1, 'title' => 'Campus lab wing ACM survey', 'service_type' => 'survey', 'status' => 'in_progress', 'sq_ft' => 12000, 'quoted_amount' => 6720],
            ['customer' => 2, 'title' => 'Municipal garage air clearance', 'service_type' => 'air', 'status' => 'quoted', 'sq_ft' => 9000, 'quoted_amount' => 3180],
            ['customer' => 3, 'title' => 'Home popcorn + floor tile sampling', 'service_type' => 'residential', 'status' => 'completed', 'sq_ft' => 1800, 'quoted_amount' => 640, 'final_amount' => 610],
            ['customer' => 4, 'title' => 'Multi-family PLM batch analysis', 'service_type' => 'plm', 'status' => 'invoiced', 'sq_ft' => 45000, 'quoted_amount' => 4120, 'final_amount' => 4285],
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
                    'notes' => 'Seeded demo asbestos testing job for Slatepeak ERP. sq_ft stores surveyed area.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.0831, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * 1.0831, 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * 1.0831, 2) : 0,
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
                        'method' => 'ach',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Survey walk — Peakview warehouse'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'site_walk',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Clearance monitoring — Aurora garage'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'air_clearance',
                'starts_at' => now()->addDays(5)->setTime(7, 0),
                'ends_at' => now()->addDays(5)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When a Denver Remodel Needs an Asbestos Survey First',
                'excerpt' => 'Popcorn ceilings, vinyl tile, and pipe wrap still surprise Front Range rehabs — here is when sampling should happen before demo day.',
                'cover' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=80',
                'body' => "Disturbing suspect materials without testing can create liability and delay permits. Slatepeak starts with a walkthrough that maps homogeneous areas, then samples only what the project will disturb.\n\nOn Denver commercial rehabs, that sequencing keeps abatement scoped tightly and keeps GC schedules honest.",
            ],
            [
                'title' => 'PLM vs TEM: Which Asbestos Lab Method Fits Your Project',
                'excerpt' => 'Most bulk samples start with PLM — TEM steps in when regulations or inconclusive results demand higher resolution.',
                'cover' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1400&q=80',
                'body' => "Polarized light microscopy identifies asbestos type and approximate percentage for most building materials. TEM is slower and costlier but required or preferred for certain flooring matrices and low-level air samples.\n\nAsk your inspector which path matches the material and the authority having jurisdiction.",
            ],
            [
                'title' => 'Air Clearance Explained for Building Owners',
                'excerpt' => 'Clearance monitoring is the last gate before re-occupancy — calibrated pumps, documented locations, and a report you can file.',
                'cover' => 'https://images.unsplash.com/photo-1581093458791-9d42e3eabb1f?auto=format&fit=crop&w=1400&q=80',
                'body' => "Slatepeak places cassettes, verifies pump calibration, and delivers clearance documentation so owners and abatement contractors share the same record. Schedule clearance early so crews are not idle waiting on lab turnaround.",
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
            ['category' => 'issues', 'title' => 'Sample rejected — incomplete chain of custody', 'body' => "1. Stop analysis until labels match the custody form.\n2. Reconcile sample IDs with the field log.\n3. Have the collector re-sign or re-collect if custody broke.\n4. Document the correction in the project notes before releasing results."],
            ['category' => 'issues', 'title' => 'Unexpected positive ACM on remodel day', 'body' => "Stop disturbance of the material. Isolate the area. Contact Slatepeak for confirmatory sampling if needed. Engage a licensed abatement contractor before continuing work. Update the job record and notify the GC/owner."],
            ['category' => 'guides', 'title' => 'How to prepare a property for an asbestos survey', 'body' => "Provide floor plans if available. Unlock mechanical rooms and attic access. Clear clutter from suspect flooring and walls. List planned disturbance areas. Walk Slatepeak through remodel or demo scope before sampling starts."],
            ['category' => 'guides', 'title' => 'Asbestos testing timeline from quote to report', 'body' => "Day 0: Quote and schedule.\nDay 1: Site survey and sampling.\nDays 2–5: Lab analysis (standard PLM).\nCloseout: Written report, invoice, and optional rush TEM if needed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with service type and quote.\n3. Schedule site walks and clearance appointments.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Air pump failed calibration on site', 'body' => "Do not start clearance with an out-of-cal pump. Swap to a backup calibrated unit from inventory. Log the failure on the appointment notes. Recalibrate or service the failed pump before the next job."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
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
