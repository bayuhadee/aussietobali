<?php

$photo = fn (string $id, int $width) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=80";

return [

    /*
    |--------------------------------------------------------------------------
    | Contact details
    |--------------------------------------------------------------------------
    | The WhatsApp number uses international format, digits only.
    | A social link set to null is hidden from the footer.
    */

    'whatsapp' => env('AUSSIETOBALI_WHATSAPP', '6281350908676'),
    'whatsapp_display' => env('AUSSIETOBALI_WHATSAPP_DISPLAY', '+62 813-5090-8676'),
    'email' => env('AUSSIETOBALI_EMAIL', 'hello@aussietobali.com'),
    'address' => env('AUSSIETOBALI_ADDRESS', 'Jl. Sunset Road No. 88, Seminyak, Bali, Indonesia'),

    'socials' => [
        'instagram' => 'https://www.instagram.com/aussietobali',
        'facebook' => 'https://www.facebook.com/aussietobali',
        'tiktok' => null,
    ],

    /*
    | Set to true once the email and address above are real. Until then they
    | are left out of the business data that Google reads.
    */
    'contact_confirmed' => env('AUSSIETOBALI_CONTACT_CONFIRMED', false),

    'seo' => [
        'title' => 'Bali Tours & Private Drivers for Aussies | AussieToBali',
        'description' => 'Custom Bali tours, activities, airport transfers and private drivers for Aussie travellers. Fixed AUD prices, no hidden fees. Book on WhatsApp.',
    ],

    'hero_image' => $photo('1537996194471-e657df975ab4', 1920),
    'why_image' => $photo('1539367628448-4bc5c9d171c8', 1000),

    // Visitor totals shown in the footer. Delete the file to start again from 0.
    'visitors_file' => storage_path('app/private/visitors.json'),

    /*
    | Rupiah for one Australian dollar. The IDR prices on the site are worked
    | out from the AUD prices with this rate, so update it when the rate moves.
    */
    'idr_rate' => (int) env('AUSSIETOBALI_IDR_RATE', 12000),

    /*
    |--------------------------------------------------------------------------
    | Bookable items
    |--------------------------------------------------------------------------
    | The key is sent by the booking form. Prices are "from" prices in AUD, and
    | null means a custom quote. Items with "card" => true appear in the
    | Popular Activities & Packages grid.
    */

    'packages' => [
        'ubud-atv' => [
            'card' => true,
            'name' => 'Ubud Jungle & ATV Adventure',
            'price' => 65,
            'duration' => 'Full Day',
            'description' => 'Ride through caves, waterfalls, and rice paddies, plus a stop at the iconic jungle swing and coffee plantation.',
            'image' => $photo('1582959746698-660400376dd6', 600),
            'alt' => 'Couple riding an ATV through muddy water in Ubud, Bali',
        ],
        'nusa-penida' => [
            'card' => true,
            'name' => 'Nusa Penida Day Trip',
            'price' => 85,
            'duration' => 'Day Trip',
            'description' => 'Return fast boat, visit Kelingking Beach, Angel’s Billabong, Broken Beach & optional snorkelling with manta rays.',
            'image' => $photo('1573790387438-4da905039392', 600),
            'alt' => 'Beach below limestone cliffs on Nusa Penida, Bali',
        ],
        'uluwatu-kecak' => [
            'card' => true,
            'name' => 'Uluwatu Sunset & Kecak Dance',
            'price' => 55,
            'duration' => 'Half Day',
            'description' => 'Clifftop temple views, famous Kecak Fire Dance at sunset, followed by fresh seafood dinner right on Jimbaran Bay.',
            'image' => $photo('1720518816836-e351848c5357', 600),
            'alt' => 'Kecak dance at sunset at Uluwatu Temple, Bali',
        ],
        'batur-jeep' => [
            'card' => true,
            'name' => 'Mount Batur Sunrise Jeep Tour',
            'price' => 75,
            'duration' => 'Early Start',
            'description' => 'No hiking required! Cruise up the volcano in a 4WD Jeep for golden sunrise, breakfast & black lava fields.',
            'image' => $photo('1712078953326-346a472bddb0', 600),
            'alt' => 'Sunrise above the clouds at Mount Batur, Bali',
        ],
        'airport' => [
            'card' => false,
            'name' => 'Airport Pickup (Ngurah Rai)',
            'price' => 25,
        ],
        'custom' => [
            'card' => false,
            'name' => 'Custom Bali Trip',
            'price' => null,
        ],
    ],

    'services' => [
        [
            'id' => 'activities',
            'title' => 'Thrilling Activities',
            'badge' => 'Most Popular',
            'badge_class' => 'bg-navy',
            'icon' => 'fa-person-hiking',
            'text' => 'Get your heart pumping with muddy ATV quad bike rides, Tanjung Benoa water sports, Mount Batur sunrise treks, rafting, and beginner surf lessons.',
            'image' => $photo('1555400038-63f5ba517a47', 800),
            'alt' => 'Green rice terraces and palm trees in Bali',
            'cta' => 'Explore Activities',
            'page' => 'bali-activities',
        ],
        [
            'id' => 'tour-packages',
            'title' => 'Custom Tour Packages',
            'badge' => 'Tailor-Made',
            'badge_class' => 'bg-aussiered',
            'icon' => 'fa-map-location-dot',
            'text' => 'Your holiday, your pace. We build flexible itineraries for couples, families with kids, or a group of mates heading out for a big weekend.',
            'image' => $photo('1518548419970-58e3b4079ab2', 800),
            'alt' => 'Sea temple on a rock at sunset in Bali',
            'cta' => 'Plan a Custom Tour',
            'page' => 'custom-bali-tours',
        ],
        [
            'id' => 'airport',
            'title' => 'Airport Transfer & Transport',
            'badge' => 'Stress-Free',
            'badge_class' => 'bg-navy',
            'icon' => 'fa-car-side',
            'text' => 'Skip the airport taxi hassle! On-time Ngurah Rai pickup with your name sign, plus clean air-conditioned private daily car & driver hire.',
            'image' => $photo('1691329128075-cde114b99556', 800),
            'alt' => 'Balinese gate at Ngurah Rai International Airport',
            'cta' => 'See Airport Transfers',
            'page' => 'bali-airport-transfer',
        ],
    ],

    'trust' => [
        ['icon' => 'fa-comments', 'title' => 'English-Speaking', 'text' => 'Friendly Local Drivers'],
        ['icon' => 'fa-tag', 'title' => 'Fixed Price (AUD/IDR)', 'text' => 'Zero Hidden Costs'],
        ['icon' => 'fa-calendar-check', 'title' => 'Flexible Cancellation', 'text' => 'Easy Date Changes'],
        ['icon' => 'fa-headset', 'title' => '24/7 Support', 'text' => 'Aussie-Friendly Team', 'highlight' => true],
    ],

    'reasons' => [
        ['icon' => 'fa-user-group', 'title' => 'One Local Team, Start to Finish', 'text' => 'Airport pickup, day trips and activities, all sorted in one chat. No chasing different operators.'],
        ['icon' => 'fa-tag', 'title' => 'Prices in Aussie Dollars', 'text' => 'We confirm your price in AUD before you go, so there’s no haggling and no surprise charges.'],
        ['icon' => 'fa-plane-arrival', 'title' => 'Sorted Before You Land', 'text' => 'Message us on WhatsApp from home. Your driver will be at arrivals holding a sign with your name.'],
        ['icon' => 'fa-clock-rotate-left', 'title' => 'Your Day, Your Pace', 'text' => 'Spotted a cool cafe, ATM or local market? Tell your driver and stop. No rushing, no meter ticking.'],
        ['icon' => 'fa-gem', 'title' => 'Local Know-How', 'text' => 'Your driver knows when to beat the crowds, where to find a real warung, and how to take a cracking photo.'],
        ['icon' => 'fa-snowflake', 'title' => 'Clean, Air-Conditioned Cars', 'text' => 'Modern SUVs and vans with icy-cold AC, bottled water, and room for surfboards and luggage.'],
    ],

    'interests' => [
        'beaches' => ['label' => '🏖️ Beaches', 'value' => 'Beaches & Clubs'],
        'temples' => ['label' => '🛕 Temples', 'value' => 'Temples & Culture'],
        'adrenaline' => ['label' => '🏍️ Adrenaline', 'value' => 'Adrenaline & ATV'],
        'food' => ['label' => '🍜 Food & Cafes', 'value' => 'Local Food & Cafes'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Social proof
    |--------------------------------------------------------------------------
    | Entries with "verified" => false show only when APP_ENV=local, with a
    | "Sample" label. Set it to true once the claim or review is genuine and
    | the guest has agreed to be quoted.
    */

    'guest_count' => ['verified' => false, 'number' => '1,200+', 'cities' => 'Sydney, Melbourne & Brisbane'],

    'reviews' => [
        [
            'verified' => false,
            'name' => 'Sarah M.',
            'initials' => 'SM',
            'city' => 'Melbourne, VIC',
            'text' => 'AussieToBali made our family trip so effortless! Our driver Wayan was waiting right at Denpasar airport with a cold drink and looked after our two kids all week. Will definitely book again next year!',
        ],
        [
            'verified' => false,
            'name' => 'Liam & Jake',
            'initials' => 'LJ',
            'city' => 'Sydney, NSW',
            'text' => 'Did the Ubud ATV and Mount Batur Sunrise Jeep tour with the boys—unreal day out! Fixed price in AUD meant no awkward haggling. Absolute legends.',
        ],
        [
            'verified' => false,
            'name' => 'Chloe T.',
            'initials' => 'CT',
            'city' => 'Brisbane, QLD',
            'text' => 'Loved how flexible they were. We wanted to skip a temple and stop at a beach club in Uluwatu instead, and our driver sorted it with a smile. Best tour crew in Bali.',
        ],
    ],
];
