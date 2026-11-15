<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

/**
 * FAQs for the home page and the /faq page. The admin panel manages this table,
 * so entries edited there replace these with no code change.
 *
 * Written for this site specifically: the answers describe how THIS app behaves
 * (tracking at /order without an account, one reference across legs, email
 * updates), not generic template copy. Rows carry ref_key='sample' so they can
 * be swept in one query if the client rewrites them:
 *
 *   DELETE FROM faqs WHERE ref_key = 'sample';
 *
 *   php artisan db:seed --class=Database\\Seeders\\SampleFaqSeeder
 */
class SampleFaqSeeder extends Seeder
{
    public const REF_KEY = 'sample';

    public function run(): void
    {
        $now = Carbon::now();

        $rows = [
            ['question' => 'How do I track my shipment?',
             'answer'   => 'Enter your tracking number on the home page or the tracking page. No account is needed, and the result shows every recorded stop from pickup to delivery along with the current status.'],
            ['question' => 'Do you handle international shipments?',
             'answer'   => 'Yes. We move freight by air, ocean, road and rail across international lanes, and one tracking number follows the shipment across every leg, including customs clearance.'],
            ['question' => 'How do I get a quote?',
             'answer'   => 'Use the Get a quote button anywhere on the site and tell us what you are shipping, where from and where to. We come back to you with pricing and a recommended service.'],
            ['question' => 'Will I be told when my shipment moves?',
             'answer'   => 'Every status change is recorded against your tracking number, and email updates can be sent at each step so you do not have to keep checking the page.'],
            ['question' => 'What if my shipment is held at customs?',
             'answer'   => 'Customs stops appear on your tracking timeline as their own status, so you can see the hold and when it clears. Our team handles the paperwork and contacts you only if something is needed from you.'],
        ];

        // Rebuild rather than append, so re-running cannot duplicate them.
        DB::table('faqs')->where('ref_key', self::REF_KEY)->delete();

        foreach ($rows as $i => $row) {
            DB::table('faqs')->insert($row + [
                'ref_key'    => self::REF_KEY,
                'created_at' => $now->copy()->addSeconds($i),   // keeps display order stable
                'updated_at' => $now,
            ]);
        }

        $this->command?->warn('Seeded ' . count($rows) . ' sample FAQs (ref_key=' . self::REF_KEY . '). Review the wording before launch.');
    }
}
