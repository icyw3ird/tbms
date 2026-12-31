<?php
// Destinations use the same search terms as the package catalogue.
return [
    'destinations' => [
        'everest' => ['Everest region', 'Solukhumbu', 'everest.jpg'],
        'annapurna' => ['Annapurna', 'Kaski', 'annapurna-sunrise.jpg'],
        'langtang' => ['Langtang', 'Langtang', 'langtang.jpg'],
        'rara' => ['Rara Lake', 'Rara Lake', 'rara.jpg'],
        'pokhara' => ['Pokhara', 'Pokhara', 'pokhara.jpg'],
        'chitwan' => ['Chitwan', 'Chitwan', 'chitwan.jpg'],
        'lumbini' => ['Lumbini', 'Lumbini', 'lumbini.jpg'],
        'kathmandu' => ['Kathmandu', 'Kathmandu', 'kathmandu.jpg'],
        'mustang' => ['Mustang', 'Mustang', 'mustang.jpg']
    ],
    'moods' => [
        'adventure' => ['Adventure', ['everest', 'annapurna', 'langtang', 'rara']],
        'relaxing' => ['Relaxing', ['pokhara', 'rara', 'lumbini', 'chitwan']],
        'romantic' => ['Romantic', ['pokhara', 'rara', 'mustang', 'kathmandu']],
        'cultural' => ['Cultural', ['kathmandu', 'lumbini', 'mustang', 'chitwan']]
    ]
];
