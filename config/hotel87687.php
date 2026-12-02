<?php

return [
    'name'     => 'Hotel Marigold',
    'headline' => 'Your room is ready when you are.',
    'intro'    => 'Clean rooms, warm service and a hot breakfast, close to the market, station and business district. Stay a night or a month.',
    'plate'    => '204', // number shown on the hero room plate

    'phone'       => '+910000000000',
    'phone_label' => '+91 00000 00000',
    'whatsapp'    => '910000000000',
    'email'       => 'stay@example.com',
    'address'     => 'Your street address, City, State, PIN',
    'check_in'    => '12:00 pm',
    'check_out'   => '11:00 am',

    'highlights' => ['Free breakfast', 'Free Wi-Fi', '24-hour reception', 'Free parking'],

    'rooms' => [
        ['no' => '101', 'name' => 'Standard Room', 'text' => 'Queen bed and a city view. Good for solo travellers and couples.', 'price' => 1800],
        ['no' => '204', 'name' => 'Deluxe Room',   'text' => 'More space, a sofa corner and a bathtub. Good for longer stays.', 'price' => 2800],
        ['no' => '301', 'name' => 'Family Suite',  'text' => 'Two bedrooms and a living area. Sleeps four comfortably.', 'price' => 4500],
    ],

    'day' => [
        ['time' => '12:00 pm', 'title' => 'Check in',  'text' => 'Your room is ready. Early arrival? We hold your bags.'],
        ['time' => '7–10 am',  'title' => 'Breakfast', 'text' => 'Hot buffet with local and continental dishes, included in every rate.'],
        ['time' => 'Any hour', 'title' => 'Ask us',    'text' => 'Reception, room service and laundry are available around the clock.'],
        ['time' => '11:00 am', 'title' => 'Check out', 'text' => 'We can book your cab to the station or airport.'],
    ],

    'amenities' => [
        'Restaurant and room service', 'Airport and station pickup', 'Banquet hall for events',
        'Laundry and housekeeping', 'CCTV and safe lockers', 'Free parking',
    ],

    'offer' => [
        'title' => 'Book direct and save 15%',
        'text'  => 'For stays of two nights or more. Mention code DIRECT15 when you call.',
    ],
];
