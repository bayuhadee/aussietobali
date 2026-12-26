<?php

/*
|--------------------------------------------------------------------------
| Service pages
|--------------------------------------------------------------------------
| The key is the page address, for example /bali-activities. Every page here
| is added to the sitemap. "book" is a key from aussietobali.packages, and
| "include" is an optional ready-made section shown on the page.
*/

$photo = fn (string $id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=1600&q=75";

return [

    'bali-activities' => [
        'name' => 'Bali Activities',
        'title' => 'Bali Activities: ATV, Rafting & Surf Lessons | AussieToBali',
        'description' => 'Book Bali activities with a private driver: Ubud ATV rides, rafting, surf lessons, water sports and Mount Batur sunrise trips. Clear prices in AUD.',
        'h1' => 'Bali Activities with a Private Driver',
        'intro' => 'Mud, waves or a volcano at sunrise: pick your fun and we’ll sort the booking and the ride there and back.',
        'image' => $photo('1582959746698-660400376dd6'),
        'alt' => 'Group riding ATVs through muddy water in Ubud, Bali',
        'cta' => ['label' => 'See Prices', 'href' => '#packages'],
        'book' => 'custom',
        'include' => 'sections.packages',
        'heading' => 'Things to do in Bali',
        'text' => 'Bali packs a lot into one small island, but the good bits are spread out. Here’s what each activity is like and where it happens, so you can match it to where you’re staying.',
        'items' => [
            ['icon' => 'fa-motorcycle', 'title' => 'ATV quad bike rides', 'text' => 'Muddy jungle tracks, rice paddies and river crossings around Ubud. Wear clothes you don’t mind wrecking and bring a dry set for the trip home.'],
            ['icon' => 'fa-water', 'title' => 'White water rafting', 'text' => 'The Ayung River near Ubud suits first-timers and families. The Telaga Waja in the east is the faster, bumpier option.'],
            ['icon' => 'fa-person-swimming', 'title' => 'Water sports', 'text' => 'Tanjung Benoa, next to Nusa Dua, is the hub for banana boats, parasailing and jet skis. Mornings are usually calmer.'],
            ['icon' => 'fa-umbrella-beach', 'title' => 'Beginner surf lessons', 'text' => 'Kuta and Legian have sandy bottoms and forgiving waves, which makes them a good spot to stand up for the first time.'],
            ['icon' => 'fa-mountain-sun', 'title' => 'Mount Batur at sunrise', 'text' => 'Hike up in the dark with a guide, or skip the climb and go by 4WD jeep. Either way it’s an early start and chilly at the top, so pack a jumper.'],
            ['icon' => 'fa-fish', 'title' => 'Snorkelling and island days', 'text' => 'Take a fast boat to Nusa Penida for clifftop lookouts and clear water. Seas can be rough, so tell us if anyone gets seasick.'],
        ],
        'faqs' => [
            ['q' => 'What is the best time of year for outdoor activities in Bali?', 'a' => 'The drier months run from about April to October. Activities still go ahead in the wet season, and rain often comes in short bursts, but sunrise views and boat trips are less predictable.'],
            ['q' => 'Can kids join in?', 'a' => 'Often, yes, but age, height and weight limits differ between activities and operators. Tell us the kids’ ages when you message and we’ll suggest what fits.'],
            ['q' => 'Can I do two activities in one day?', 'a' => 'You can if they’re close together. ATV and rafting are both near Ubud, so they pair well. Mount Batur and Uluwatu on the same day means a lot of time in the car.'],
            ['q' => 'Should I check my travel insurance?', 'a' => 'Yes. Many Australian policies have conditions for quad bikes, scooters and water sports. Read the wording before you ride.'],
        ],
    ],

    'custom-bali-tours' => [
        'name' => 'Custom Bali Tours',
        'title' => 'Custom Bali Tours & Private Itineraries | AussieToBali',
        'description' => 'Plan a private Bali tour around your dates, group and pace. Tell us what you love and get a free itinerary and fixed AUD quote on WhatsApp.',
        'h1' => 'Custom Bali Tours, Built Around You',
        'intro' => 'Your own car, your own driver and a plan that suits your crew. Tell us what you’re into and we’ll map the days.',
        'image' => $photo('1518548419970-58e3b4079ab2'),
        'alt' => 'Sea temple on a rock at sunset in Bali',
        'cta' => ['label' => 'Build My Itinerary', 'href' => '#custom-tour'],
        'book' => 'custom',
        'include' => 'sections.custom-tour',
        'heading' => 'Bali day tour ideas to start with',
        'text' => 'Use these as a starting point. Swap stops, slow it down or join a few together over several days.',
        'items' => [
            ['icon' => 'fa-leaf', 'title' => 'Ubud and the rice terraces', 'text' => 'Tegallalang rice terraces, Tirta Empul water temple and the Sacred Monkey Forest, with lunch in Ubud town.'],
            ['icon' => 'fa-umbrella-beach', 'title' => 'Beaches of the south', 'text' => 'Beach-hop the Bukit, from Padang Padang to Melasti, then Uluwatu Temple for sunset and seafood at Jimbaran.'],
            ['icon' => 'fa-gopuram', 'title' => 'East Bali temples', 'text' => 'Lempuyang’s famous gates and the Tirta Gangga water palace. It’s a long drive, so an early start pays off.'],
            ['icon' => 'fa-mountain', 'title' => 'Lakes and waterfalls up north', 'text' => 'Ulun Danu Bratan temple on the lake, the waterfalls near Munduk and the wide rice fields of Jatiluwih. It’s cooler up here.'],
            ['icon' => 'fa-utensils', 'title' => 'Food and markets', 'text' => 'Local warungs, a morning market and a coffee stop. Let us know about allergies and dietary needs.'],
            ['icon' => 'fa-people-roof', 'title' => 'Easy days with kids', 'text' => 'Shorter drives, a pool or beach break and flexible stops, so nobody melts down in the back seat.'],
        ],
        'steps_heading' => 'How it works',
        'steps' => [
            ['title' => 'Tell us the basics', 'text' => 'Dates, group size and what you love. The form below takes about a minute.'],
            ['title' => 'Get your plan', 'text' => 'We reply on WhatsApp with an itinerary and a fixed quote in AUD.'],
            ['title' => 'Tweak it, then go', 'text' => 'Change stops until it’s spot on. On the day, your driver meets you at your hotel.'],
        ],
        'faqs' => [
            ['q' => 'How many days do I need for a Bali tour?', 'a' => 'One day covers one part of the island comfortably. With three to five days you can see Ubud, the south and either the east or the north without rushing.'],
            ['q' => 'Is it a private tour or a group tour?', 'a' => 'It’s private. The car and driver are just for your group.'],
            ['q' => 'Can we change the plan on the day?', 'a' => 'Yes. Tell your driver if you want to skip a stop or stay longer. If a change adds a lot of distance or time, we’ll agree on any extra cost with you first.'],
            ['q' => 'What should we wear to temples?', 'a' => 'Cover your shoulders and knees. You’ll need a sarong at most temples, and many lend or rent them at the entrance.'],
        ],
    ],

    'bali-airport-transfer' => [
        'name' => 'Bali Airport Transfer',
        'title' => 'Bali Airport Transfer & Private Driver | AussieToBali',
        'description' => 'Pre-book a private Bali airport transfer from Ngurah Rai (DPS) to Kuta, Seminyak, Canggu, Ubud and more. Fixed price in AUD, name sign at arrivals.',
        'h1' => 'Bali Airport Transfer & Private Driver',
        'intro' => 'Land, grab your bags and look for your name. Your driver is already there, and the price is already set.',
        'image' => $photo('1691329128075-cde114b99556'),
        'alt' => 'Balinese gate at Ngurah Rai International Airport',
        'cta' => null,
        'book' => 'airport',
        'include' => null,
        'steps_heading' => 'How your airport pickup works',
        'steps' => [
            ['title' => 'Book before you fly', 'text' => 'Send your arrival date and group size, then add your flight number and hotel in the WhatsApp chat.'],
            ['title' => 'Get a fixed price', 'text' => 'We confirm the total in AUD before you leave home. No haggling at the kerb.'],
            ['title' => 'Meet your driver', 'text' => 'Clear customs, walk out to arrivals and look for the sign with your name on it.'],
        ],
        'times_heading' => 'How far is it from Bali airport?',
        'times_text' => 'Rough drive times from Ngurah Rai International Airport (DPS). Bali traffic is unpredictable, so allow extra time in the late afternoon and when you’re heading home.',
        'times' => [
            'Kuta and Legian' => '15 to 25 min',
            'Nusa Dua' => '20 to 35 min',
            'Seminyak' => '25 to 45 min',
            'Uluwatu' => '40 to 60 min',
            'Canggu' => '45 to 75 min',
            'Ubud' => '75 to 105 min',
        ],
        'heading' => 'More than an airport run',
        'text' => 'Keep the car for longer when you need it. It’s handy with kids, boards or a big group.',
        'items' => [
            ['icon' => 'fa-car-side', 'title' => 'Private driver for the day', 'text' => 'Set your own stops and leave your bags in the car. Good for beach-hopping, shopping or a day around Ubud.'],
            ['icon' => 'fa-plane-departure', 'title' => 'Trips back to the airport', 'text' => 'Tell us your departure time and hotel and we’ll suggest a pickup time that leaves room for traffic.'],
            ['icon' => 'fa-right-left', 'title' => 'Hotel to hotel', 'text' => 'Moving from Seminyak to Ubud? Turn the transfer into a day out with a few stops on the way.'],
        ],
        'faqs' => [
            ['q' => 'How much is a Bali airport transfer?', 'a' => 'Transfers start from AUD $:price (about :idr). The final price depends on where you’re staying and how many people and bags you have. We confirm it before you book.'],
            ['q' => 'What if my flight is delayed?', 'a' => 'Send us your flight number when you book, and message us on WhatsApp as soon as you know about a delay so we can adjust your pickup.'],
            ['q' => 'Can you fit surfboards or a pram?', 'a' => 'Tell us what you’re bringing when you book and we’ll match the vehicle to your luggage.'],
            ['q' => 'Can I get a child seat?', 'a' => 'Ask when you book and include your child’s age. We’ll let you know what’s available.'],
        ],
    ],
];
