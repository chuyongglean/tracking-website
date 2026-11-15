<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

/**
 * Creates the demo consignment the home page's transportation section reads from.
 *
 * This app stores a shipment as a row in `users` carrying a trackingnumber, and
 * its history as `tp__transactions` rows keyed by that row's id. That is the
 * existing shape; nothing here changes it.
 *
 * Idempotent: re-running updates the same shipment and rebuilds its history
 * rather than stacking duplicates.
 *
 *   php artisan db:seed --class=Database\\Seeders\\SampleShipmentSeeder
 */
class SampleShipmentSeeder extends Seeder
{
    /** Deliberately prefixed so it is obviously a sample, not a live consignment. */
    public const TRACKING_NUMBER = 'LO-SAMPLE-88729534';

    public function run(): void
    {
        $now = Carbon::now();

        // The journey runs start to finish, so the demo shows a completed
        // delivery rather than a shipment frozen mid-route.
        $shipment = [
            // users.email and users.name are NOT NULL with no default, so a
            // shipment row has to carry them even though it is not a person.
            // The address is unroutable on purpose: nothing should ever mail it.
            'email'             => 'sample-shipment@logisticsexpertsmail.invalid',
            'name'              => 'Sample consignment',
            'sname'             => 'Grace Okonkwo',
            'semail'            => 'sample.receiver@logisticsexpertsmail.invalid',
            'sphone'            => '+852 5555 0142',
            'scountry'          => 'Hong Kong',
            'saddress'          => 'Harbour Building, 38 Pier Road, Tsim Sha Tsui, Hong Kong',
            'address'           => '410 Terminal Way, Long Beach, CA 90802',
            'country'           => 'United States',
            'take_off_point'    => 'Hong Kong',
            'final_destination' => 'Los Angeles',
            'freight_type'      => 'Ocean freight',
            'shipment_type'     => 'FCL container',
            'description'       => '20ft container, general cargo',
            'weight'            => '18,400 kg',
            'qty'               => 1,
            'location'          => 'Port of Los Angeles',
            'status'            => 'Delivered',
            'date_shipped'      => $now->copy()->subDays(24)->toDateString(),
            'expected_delivery' => $now->copy()->subDays(2)->toDateString(),
            'updated_at'        => $now,
        ];

        DB::table('users')->updateOrInsert(
            ['trackingnumber' => self::TRACKING_NUMBER],
            $shipment + ['created_at' => $now->copy()->subDays(24)]
        );

        $id = DB::table('users')->where('trackingnumber', self::TRACKING_NUMBER)->value('id');

        // Rebuild rather than append, so re-running cannot duplicate the history.
        DB::table('tp__transactions')->where('user', $id)->delete();

        // Oldest first. The section numbers these 1..n and reveals them top down,
        // so the reader follows the journey in the order it happened.
        $legs = [
            ['days' => 24, 'status' => 'Picked by Courier', 'city' => 'Tsim Sha Tsui',   'country' => 'Hong Kong',
             'address' => 'Harbour Building, 38 Pier Road', 'comment' => 'Collected from shipper and sealed'],
            ['days' => 22, 'status' => 'On The Way',   'city' => 'Kwai Tsing',      'country' => 'Hong Kong',
             'address' => 'Kwai Tsing Container Terminal', 'comment' => 'Loaded and departed origin port'],
            ['days' => 12, 'status' => 'Custom Hold',  'city' => 'Dubai',           'country' => 'United Arab Emirates',
             'address' => 'Port Jebel Ali', 'comment' => 'Transhipment and customs clearance completed'],
            ['days' => 4,  'status' => 'On The Way',   'city' => 'Los Angeles',     'country' => 'United States',
             'address' => 'Port of Los Angeles', 'comment' => 'Arrived at destination port, awaiting dispatch'],
            ['days' => 2,  'status' => 'Delivered',    'city' => 'Long Beach',      'country' => 'United States',
             'address' => '410 Terminal Way', 'comment' => 'Delivered and signed for by receiver'],
        ];

        foreach ($legs as $leg) {
            $at = $now->copy()->subDays($leg['days']);
            DB::table('tp__transactions')->insert([
                'user'       => $id,
                'type'       => 'shipment',
                'status'     => $leg['status'],
                'address'    => $leg['address'],
                'city'       => $leg['city'],
                'country'    => $leg['country'],
                'comment'    => $leg['comment'],
                'created_at' => $at,
                'updated_at' => $at,
            ]);
        }

        $this->command?->info('Sample shipment ' . self::TRACKING_NUMBER . ' seeded with ' . count($legs) . ' legs.');
    }
}
