<?php

/*
|--------------------------------------------------------------------------
| New home page (draft to compare with the current one, at /home-new)
|--------------------------------------------------------------------------
| Name, price and duration come from the package named in "package". A tour
| without a package has no confirmed price yet, so it shows "Price on request".
*/

$photo = fn (string $id, int $width) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=75";

return [

    'seo' => [
        'title' => 'Private Bali Tours & Airport Transfers | Aussie to Bali',
        'description' => 'Private Bali tours, airport transfers and custom day trips for Australian travellers, arranged by a local Bali team. Book easily on WhatsApp.',
    ],

    'hero_image' => $photo('1559628233-100c798642d4', 1920),
    'airport_image' => $photo('1691329128075-cde114b99556', 1000),
    'plan_image' => $photo('1623042392888-1f87e36a5b64', 1200),

    'features' => [
        ['icon' => 'fa-map-location-dot', 'title' => 'Local Knowledge', 'text' => 'Discover Bali with a team who knows the island and its hidden gems.'],
        ['icon' => 'fa-car-side', 'title' => 'Private & Comfortable', 'text' => 'Enjoy personalised transportation for couples, families, and small groups.'],
        ['icon' => 'fa-route', 'title' => 'Flexible Experiences', 'text' => 'Choose from our tours or customise your itinerary to suit your holiday.'],
        ['icon' => 'fa-comments', 'title' => 'Easy Communication', 'text' => 'Contact our team directly to discuss your travel plans and booking.'],
    ],

    'tours' => [
        [
            'title' => 'Ubud Highlights Tour',
            'package' => null,
            'text' => 'Rice terraces, waterfalls and the heart of Ubud in one easy day.',
            'highlights' => ['Tegallalang rice terraces', 'Waterfalls near Ubud', 'Ubud town and market'],
            'image' => $photo('1672837919448-3f03e0b04992', 700),
            'alt' => 'Curved green rice terraces at Tegallalang, Bali',
        ],
        [
            'title' => 'East Bali / Gate of Heaven Tour',
            'package' => null,
            'text' => 'Temple gates, royal water gardens and quieter roads out east.',
            'highlights' => ['Lempuyang Temple gates', 'Tirta Gangga water garden', 'Taman Ujung water palace'],
            'image' => $photo('1530080338378-25af8876ae2e', 700),
            'alt' => 'The split gate at Lempuyang Temple, known as the Gate of Heaven',
        ],
        [
            'title' => 'Uluwatu Sunset Tour',
            'package' => 'uluwatu-kecak',
            'text' => 'Clifftop temple views, then the Kecak fire dance as the sun goes down.',
            'highlights' => ['Uluwatu Temple clifftop', 'Kecak fire dance', 'Jimbaran Bay'],
            'image' => $photo('1720518816836-e351848c5357', 700),
            'alt' => 'Kecak fire dance at sunset beside Uluwatu Temple',
        ],
        [
            'title' => 'Nusa Penida Island Tour',
            'package' => 'nusa-penida',
            'text' => 'Take the fast boat to Bali’s wilder neighbour for huge cliffs and clear water.',
            'highlights' => ['Kelingking Beach lookout', 'Broken Beach', 'Angel’s Billabong'],
            'image' => $photo('1532253240322-146d5987f692', 700),
            'alt' => 'Kelingking Beach and its headland on Nusa Penida',
        ],
    ],

    'airport' => ['Airport pickup', 'Private transportation', 'Hotel and villa transfers', 'Advance booking', 'Direct WhatsApp communication'],

    /*
    | Real people only: name, role, languages, intro, photo (a file in public/images).
    | The section stays hidden on the live site while this list is empty.
    */
    'team' => [],

    /*
    | Real vehicles only: type, passengers, luggage, amenities (a list), photo.
    | The section stays hidden on the live site while this list is empty.
    */
    'vehicles' => [],

    'steps' => [
        ['title' => 'Choose Your Tour', 'text' => 'Pick a tour, an airport transfer, or tell us your own idea.'],
        ['title' => 'Send Your Booking Enquiry', 'text' => 'Message us on WhatsApp with your dates and group size.'],
        ['title' => 'Confirm Your Travel Details', 'text' => 'We confirm availability, the final price and how to book.'],
        ['title' => 'Enjoy Your Bali Experience', 'text' => 'Meet your driver and enjoy the day.'],
    ],
];
