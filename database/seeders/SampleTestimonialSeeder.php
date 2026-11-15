<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

/**
 * Sample testimonials for the home page's testimonial section.
 *
 * These are PLACEHOLDERS. The names, roles and quotes are written, not collected
 * from real customers, and they are marked with a ref_key so they can be found
 * and removed in one query once genuine ones exist:
 *
 *   DELETE FROM testimonies WHERE ref_key = 'sample';
 *
 * The section reads this table, which the admin panel already manages, so real
 * entries added there replace these without any code change.
 *
 *   php artisan db:seed --class=Database\\Seeders\\SampleTestimonialSeeder
 */
class SampleTestimonialSeeder extends Seeder
{
    public const REF_KEY = 'sample';

    public function run(): void
    {
        $now = Carbon::now();

        // No picture is set on purpose: the section falls back to an initials
        // monogram. A stock headshot here would present a real, identifiable
        // person as a customer who said words they never said.
        // Order matters: the section pairs row N with the bundled portrait
        // avatar-N, so these are sequenced to match the photographs rather than
        // leaving a woman's name under a man's picture.
        $rows = [
            ['name' => 'David Chen', 'position' => 'Head of procurement',
             'what_is_said' => 'Customs clearance used to be where our shipments stalled. Since moving to Logistics Experts Mail it is handled before we have to ask.'],
            ['name' => 'Emily Rodriguez', 'position' => 'Supply chain director',
             'what_is_said' => 'They have been our go-to partner for freight. Reliable warehousing and forwarding, and our supply chain keeps running without a hitch.'],
            ['name' => 'Tom Whitfield', 'position' => 'Logistics lead',
             'what_is_said' => 'Ocean, road and last mile all under one reference number. It sounds small until you have managed three carriers yourself.'],
            ['name' => 'Daniel Williams', 'position' => 'Operations manager',
             'what_is_said' => 'Every consignment is trackable from pickup to delivery, so we stop chasing updates and just get on with the work.'],
            ['name' => 'Priya Raman', 'position' => 'Founder',
             'what_is_said' => 'We ship to four continents and a real person answers when plans change. That is the part other forwarders keep getting wrong.'],
        ];

        // Rebuild rather than append, so re-running cannot duplicate them.
        DB::table('testimonies')->where('ref_key', self::REF_KEY)->delete();

        foreach ($rows as $i => $row) {
            DB::table('testimonies')->insert($row + [
                'ref_key'    => self::REF_KEY,
                'picture'    => null,
                'created_at' => $now->copy()->addSeconds($i),   // keeps insertion order stable
                'updated_at' => $now,
            ]);
        }

        $this->command?->warn('Seeded ' . count($rows) . ' PLACEHOLDER testimonials (ref_key=' . self::REF_KEY . '). Replace with real ones before launch.');
    }
}
