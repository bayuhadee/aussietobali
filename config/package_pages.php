<?php

/*
|--------------------------------------------------------------------------
| Package pages
|--------------------------------------------------------------------------
| The key matches aussietobali.packages, which holds the name and price.
| "slug" is the address under /bali-activities. The gallery needs five
| photos: the first one is shown large.
*/

$photo = fn (string $id, int $width = 900) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$width}&q=75";

return [

    'ubud-atv' => [
        'slug' => 'ubud-atv-adventure',
        'title' => 'Ubud ATV Ride, Jungle Swing & Waterfall | AussieToBali',
        'description' => 'Ride an ATV through Ubud’s mud, caves and rice paddies, then hit the jungle swing and a coffee plantation. Private hotel pickup, from AUD $:price.',
        'h1' => 'Ubud ATV Ride & Jungle Adventure',
        'intro' => 'Get properly muddy in the morning, then slow it down with rice terraces, a jungle swing and a good coffee.',
        'image' => $photo('1582959746698-660400376dd6', 1600),
        'alt' => 'Group riding ATVs through muddy water in Ubud, Bali',
        'gallery' => [
            ['image' => $photo('1559637377-eabfd1b283bc', 1200), 'caption' => 'Swinging over the Tegallalang rice terraces'],
            ['image' => $photo('1575573333701-d644e92a5160'), 'caption' => 'Morning light at Tegenungan Waterfall'],
            ['image' => $photo('1711948699135-779c6ba1f805'), 'caption' => 'Tegallalang terraces from above'],
            ['image' => $photo('1616672500662-86c0867923bb'), 'caption' => 'Picking coffee cherries in Bali’s highlands'],
            ['image' => $photo('1576475706812-822620fc23ba'), 'caption' => 'A jungle swing near Ubud'],
        ],
        'about_heading' => 'Mud first, views after',
        'about' => [
            'Ubud is Bali’s green heart, and an ATV is the most fun way to get into it. The tracks run through jungle, rice paddies, caves and shallow water, so expect to come out wearing a fair bit of it.',
            'Once you’ve washed off, the pace drops. Head to the terraces for the famous swing, then taste local coffee at a plantation. It’s a full day with a bit of everything, and your driver looks after the road in between.',
        ],
        'highlights' => ['Jungle ATV ride with caves, water and rice paddies', 'Stop at an iconic jungle swing', 'Coffee plantation visit', 'Private car from your hotel and back'],
        'plan' => [
            ['time' => '8:00 am', 'title' => 'Hotel pickup', 'text' => 'Your driver collects you and heads inland to Ubud.'],
            ['time' => '9:30 am', 'title' => 'ATV ride', 'text' => 'Safety briefing, helmet on, then out on the tracks.'],
            ['time' => '12:00 pm', 'title' => 'Wash up and lunch', 'text' => 'Dry clothes and a feed around Ubud.'],
            ['time' => '1:30 pm', 'title' => 'Rice terraces and swing', 'text' => 'Photos over the valley, or watch the brave ones go.'],
            ['time' => '3:00 pm', 'title' => 'Coffee plantation', 'text' => 'See how the beans are grown and try a few brews.'],
            ['time' => '4:00 pm', 'title' => 'Head back', 'text' => 'Relax in the car while your driver handles the traffic.'],
        ],
        'included' => ['Private hotel pickup and drop-off', 'ATV ride', 'Swing and coffee plantation stops'],
        'ask' => ['Lunch', 'Swing ticket', 'Tandem or single ATV', 'Extra waterfall stop'],
        'bring' => ['Clothes you don’t mind wrecking', 'Closed shoes that can get wet', 'A towel and dry clothes', 'Sunscreen and insect repellent'],
        'faqs' => [
            ['q' => 'Do I need experience to ride an ATV?', 'a' => 'No. You get a briefing before you start and a guide rides with the group. If you’re not keen on driving, ask about sharing a tandem ATV.'],
            ['q' => 'Does the ATV ride run in the rain?', 'a' => 'Usually, yes, and the mud is half the fun. In heavy rain the operator may delay or change the route for safety.'],
            ['q' => 'Can kids ride?', 'a' => 'Kids often ride as passengers, but minimum ages differ between operators. Send us their ages and we’ll check before you book.'],
        ],
    ],

    'nusa-penida' => [
        'slug' => 'nusa-penida-day-trip',
        'title' => 'Nusa Penida Day Trip from Bali by Fast Boat | AussieToBali',
        'description' => 'See Kelingking Beach, Broken Beach and Angel’s Billabong in one day. Return fast boat and hotel pickup, with optional snorkelling. From AUD $:price.',
        'h1' => 'Nusa Penida Day Trip from Bali',
        'intro' => 'Huge cliffs, impossibly blue water and that famous T-Rex headland, all in a day from your Bali hotel.',
        'image' => $photo('1532253240322-146d5987f692', 1600),
        'alt' => 'Kelingking Beach and its T-Rex shaped cliff on Nusa Penida',
        'gallery' => [
            ['image' => $photo('1668448608398-ec9e6c2dfb1c', 1200), 'caption' => 'The natural rock arch at Broken Beach'],
            ['image' => $photo('1566987827585-6c556cc32848'), 'caption' => 'Turquoise water below the Kelingking cliffs'],
            ['image' => $photo('1656050022079-709dc6130b3d'), 'caption' => 'A manta ray off Nusa Penida'],
            ['image' => $photo('1634337255380-71607bf6aac4'), 'caption' => 'The west coast near Angel’s Billabong'],
            ['image' => $photo('1788776364344-9a84fbbaf9dc'), 'caption' => 'Boats on the water at Nusa Penida'],
        ],
        'about_heading' => 'Bali’s wilder island next door',
        'about' => [
            'Nusa Penida sits off Bali’s south-east coast, a short fast-boat ride away. It’s rougher and quieter than the mainland, with cliffs that drop straight into bright blue sea.',
            'This day covers the west coast’s big three. Kelingking is the one from the photos. Broken Beach is a rock arch with the ocean rushing underneath, and Angel’s Billabong is a natural pool right beside it. Want to see what’s under the surface? Add snorkelling and you may even spot manta rays.',
        ],
        'highlights' => ['Kelingking Beach lookout', 'Broken Beach rock arch', 'Angel’s Billabong natural pool', 'Optional snorkelling, with a chance of manta rays'],
        'plan' => [
            ['time' => '6:30 am', 'title' => 'Hotel pickup', 'text' => 'An early start to reach the harbour for the morning boat.'],
            ['time' => '8:00 am', 'title' => 'Fast boat', 'text' => 'The crossing takes roughly 30 to 45 minutes, depending on the sea.'],
            ['time' => '9:30 am', 'title' => 'Kelingking Beach', 'text' => 'Take in the lookout before the biggest crowds arrive.'],
            ['time' => '11:30 am', 'title' => 'Broken Beach and Angel’s Billabong', 'text' => 'They’re next to each other, so it’s an easy walk between the two.'],
            ['time' => '1:00 pm', 'title' => 'Lunch, then swim or snorkel', 'text' => 'Refuel, then take the snorkelling option or a relaxed beach stop.'],
            ['time' => '4:00 pm', 'title' => 'Boat back to Bali', 'text' => 'Your driver is waiting at the harbour for the ride home.'],
        ],
        'included' => ['Private hotel pickup and drop-off', 'Return fast boat', 'Kelingking, Broken Beach and Angel’s Billabong'],
        'ask' => ['Snorkelling', 'Lunch', 'Island entry fees', 'Private or shared car on the island'],
        'bring' => ['Shoes with grip', 'Swimmers and a towel', 'Hat, sunscreen and water', 'Seasickness tablets if you need them'],
        'faqs' => [
            ['q' => 'Is the boat ride rough?', 'a' => 'It can be, especially in windy months. If you get seasick, take a tablet before you leave and sit towards the back. Trips may be moved if the sea is unsafe.'],
            ['q' => 'Can you walk down to Kelingking Beach?', 'a' => 'There is a path, but it’s long, steep and hard work in the heat. Most day-trippers enjoy it from the top. Currents at the bottom are strong, so swimming isn’t a good idea.'],
            ['q' => 'Will I definitely see manta rays?', 'a' => 'No one can promise that. They’re wild animals, and the sea has to be calm enough to reach them. Tell us you’re keen and we’ll talk through the options.'],
            ['q' => 'Is it suitable for young kids?', 'a' => 'It’s a long day with bumpy roads and unfenced cliff edges in places. It works better with older kids. With little ones, ask us for an easier beach day.'],
        ],
    ],

    'uluwatu-kecak' => [
        'slug' => 'uluwatu-sunset-kecak-dance',
        'title' => 'Uluwatu Temple Sunset & Kecak Fire Dance | AussieToBali',
        'description' => 'Watch the sun drop behind Uluwatu Temple, see the Kecak fire dance and finish on Jimbaran Bay. Private hotel pickup, from AUD $:price.',
        'h1' => 'Uluwatu Sunset & Kecak Fire Dance',
        'intro' => 'A clifftop temple, a fire dance as the sky turns orange, then dinner with your toes in the sand.',
        'image' => $photo('1636619306699-2d27a100605e', 1600),
        'alt' => 'Green cliffs and surf below Uluwatu Temple, Bali',
        'gallery' => [
            ['image' => $photo('1720518816836-e351848c5357', 1200), 'caption' => 'The Kecak dance at sunset, Uluwatu Temple'],
            ['image' => $photo('1604842937136-1648761a6256'), 'caption' => 'The temple on the edge of the cliff'],
            ['image' => $photo('1746932715477-85232fcfedf8'), 'caption' => 'Fire scene from the Kecak performance'],
            ['image' => $photo('1612013581566-21878c8d39a1'), 'caption' => 'One of Uluwatu’s cheeky macaques'],
            ['image' => $photo('1575573331674-f55d59d79086'), 'caption' => 'Sunset at Jimbaran Beach'],
        ],
        'about_heading' => 'The best sunset seat in Bali',
        'about' => [
            'Uluwatu Temple stands on the edge of a sheer cliff at Bali’s south-western tip, with nothing but Indian Ocean in front of it. Late afternoon is the time to go, when the heat eases and the light turns gold.',
            'Then comes the Kecak. There’s no band. Dozens of men sit in a circle and build the rhythm with their voices while dancers act out a story from the Ramayana, ending with fire. Afterwards it’s a short drive to Jimbaran Bay, where the seafood is grilled right by the beach.',
        ],
        'highlights' => ['Clifftop walk at Uluwatu Temple', 'Kecak fire dance at sunset', 'Seafood dinner spot on Jimbaran Bay', 'Afternoon start, so your morning is free'],
        'plan' => [
            ['time' => '3:00 pm', 'title' => 'Hotel pickup', 'text' => 'Head south to the Bukit Peninsula.'],
            ['time' => '4:30 pm', 'title' => 'Uluwatu Temple', 'text' => 'Sarong on, then follow the clifftop path for the views.'],
            ['time' => '6:00 pm', 'title' => 'Kecak fire dance', 'text' => 'Around an hour of chanting, dance and fire as the sun sets.'],
            ['time' => '7:30 pm', 'title' => 'Dinner at Jimbaran Bay', 'text' => 'Fresh seafood at a table on the sand.'],
            ['time' => '9:00 pm', 'title' => 'Back to your hotel', 'text' => 'Full, happy and dropped at the door.'],
        ],
        'included' => ['Private hotel pickup and drop-off', 'Uluwatu Temple visit', 'Kecak dance and Jimbaran Bay stops'],
        'ask' => ['Temple and Kecak tickets', 'Dinner set menu', 'Vegetarian or allergy-friendly meals', 'Beach stop on the way'],
        'bring' => ['Clothes that cover shoulders and knees', 'Comfy walking shoes', 'A secure bag for phone and sunnies', 'A light layer for the evening'],
        'faqs' => [
            ['q' => 'What time does the Kecak dance start?', 'a' => 'It’s usually around 6 pm so it lines up with sunset, but times can change. Seats fill early in busy months, so we plan to arrive well ahead.'],
            ['q' => 'What should I wear to Uluwatu Temple?', 'a' => 'Cover your shoulders and knees. Sarongs and sashes are normally provided at the entrance.'],
            ['q' => 'Are the monkeys a problem?', 'a' => 'They’re quick, and they love sunnies, hats and phones. Put loose items away, don’t feed them and keep some distance.'],
        ],
    ],

    'batur-jeep' => [
        'slug' => 'mount-batur-sunrise-jeep-tour',
        'title' => 'Mount Batur Sunrise Jeep Tour, No Hiking | AussieToBali',
        'description' => 'Watch sunrise over Mount Batur by 4WD jeep, no hike needed. Breakfast with a view, then the black lava fields. Private pickup, from AUD $:price.',
        'h1' => 'Mount Batur Sunrise Jeep Tour',
        'intro' => 'All the sunrise, none of the climb. Ride up in a 4WD, have breakfast with a view and roll through black lava.',
        'image' => $photo('1508591086314-d7deb00cede9', 1600),
        'alt' => 'Sunrise and low cloud seen from Mount Batur, Bali',
        'gallery' => [
            ['image' => $photo('1727335333476-8aa180978ff6', 1200), 'caption' => 'Jumping for joy on a jeep at Mount Batur'],
            ['image' => $photo('1725946687006-e5cf87668fd9'), 'caption' => 'A 4WD crossing the black lava'],
            ['image' => $photo('1693328298047-b6a437ec99d9'), 'caption' => 'First light at a Mount Batur sunrise point'],
            ['image' => $photo('1505203762024-6d9eee62e61a'), 'caption' => 'Dawn colours over the ridge'],
            ['image' => $photo('1694968279302-eaeb987e6126'), 'caption' => 'Mount Batur seen from Kintamani'],
        ],
        'about_heading' => 'A volcano morning without the hike',
        'about' => [
            'Mount Batur is an active volcano in Bali’s cool northern highlands, sitting inside a huge crater beside a lake. Plenty of people climb it in the dark. You can take the comfy seat instead.',
            'A 4WD carries you up to a viewpoint before dawn. On a clear morning the sun comes up beside Mount Agung, with cloud sitting low over the lake. After breakfast the jeep heads down to the black lava fields left by past eruptions, which look like another planet.',
        ],
        'highlights' => ['4WD ride to a sunrise viewpoint', 'Breakfast with a volcano view', 'Black lava fields', 'No hiking needed'],
        'plan' => [
            ['time' => '2:30 am', 'title' => 'Hotel pickup', 'text' => 'Yes, it’s early. Bring a pillow and nap on the way.'],
            ['time' => '4:30 am', 'title' => 'Meet your jeep', 'text' => 'Swap to the 4WD and head up in the dark.'],
            ['time' => '6:00 am', 'title' => 'Sunrise and breakfast', 'text' => 'Find your spot, warm up and watch the sky change.'],
            ['time' => '7:30 am', 'title' => 'Black lava fields', 'text' => 'A bumpy, dusty drive with plenty of photo stops.'],
            ['time' => '9:00 am', 'title' => 'Start the trip back', 'text' => 'Add a coffee or hot spring stop, or go straight to the pool.'],
        ],
        'included' => ['Private hotel pickup and drop-off', '4WD jeep ride', 'Breakfast', 'Black lava fields'],
        'ask' => ['Hot springs', 'Coffee plantation stop', 'Entry fees', 'People per jeep'],
        'bring' => ['A warm jumper or jacket', 'Closed shoes', 'Sunnies and a scarf for the dust', 'A charged phone or camera'],
        'faqs' => [
            ['q' => 'Do I need to hike?', 'a' => 'No. The jeep takes you to the viewpoint. There’s only a little walking on uneven ground.'],
            ['q' => 'How cold is it at the top?', 'a' => 'Colder than you’d expect in Bali, and windy before sunrise. Long pants and a jumper make a big difference.'],
            ['q' => 'What if it’s cloudy?', 'a' => 'Mountain weather changes fast and a clear sunrise can’t be guaranteed. The drier months, from about April to October, give you the best chance.'],
            ['q' => 'Is it okay for kids or older travellers?', 'a' => 'It’s a good option if hiking isn’t. The ride is bumpy, though, so check with us first if anyone is pregnant or has back or neck trouble.'],
        ],
    ],
];
