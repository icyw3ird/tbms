<?php
// Local photographs are credited in assets/image-credits.html.
function package_image_info($package) {
    $custom = $package['image_filename'] ?? '';
    if (preg_match('/^[a-f0-9]{32}\.jpg$/D', $custom) &&
        is_file(__DIR__ . '/../assets/images/packages/' . $custom)) {
        return ['packages/' . $custom, $package['package_name'] ?? 'Package image'];
    }
    $package_photos = [
        'Bardia National Park Safari' => ['bardia-national-park.jpg', 'Bardia National Park, Nepal'],
        'Phoksundo Lake Trek' => ['phoksundo-lake.jpg', 'Phoksundo Lake, Nepal'],
        'Mardi Himal Trek' => ['mardi-himal-trek.jpg', 'Mardi Himal, Nepal'],

        'Poon Hill Sunrise Trek' => ['poon-hill-sunrise.jpg', 'Poon Hill in Nepal'],
        'Gosaikunda Lake Trek' => ['gosaikunda-lake.jpg', 'Gosaikunda in Nepal'],
        'Bhaktapur Heritage Walk' => ['bhaktapur-heritage.jpg', 'Bhaktapur in Nepal'],
        'Ilam Tea Gardens Escape' => ['ilam-tea-gardens.jpg', 'Ilam in Nepal'],
        'Janakpur Temple Visit' => ['janakpur-mandir.jpg', 'Janakpur in Nepal'],
        'Boudhanath Evening Walk' => ['boudhanath-walk.jpg', 'Boudhanath in Nepal'],
    ];
    if (isset($package_photos[$package['package_name'] ?? ''])) return $package_photos[$package['package_name']];
    $text = strtolower(($package['package_name'] ?? '') . ' ' . ($package['destination'] ?? ''));
    $locations = [
        ['everest', 'everest.jpg', 'Mount Everest, Nepal'],
        ['solukhumbu', 'everest.jpg', 'Mount Everest, Nepal'],
        ['langtang', 'langtang.jpg', 'Langtang Valley, Nepal'],
        ['rara', 'rara.jpg', 'Rara Lake, Nepal'],
        ['lumbini', 'lumbini.jpg', 'Maya Devi Temple, Lumbini'],
        ['kathmandu', 'kathmandu.jpg', 'Kathmandu Durbar Square'],
        ['mustang', 'mustang.jpg', 'Upper Mustang, Nepal'],
        ['chitwan', 'chitwan.jpg', 'Wildlife in Chitwan National Park'],
        ['pokhara', 'pokhara.jpg', 'Phewa Lake in Pokhara'],
        ['phewa', 'pokhara.jpg', 'Phewa Lake in Pokhara'],
        ['annapurna', 'annapurna-sunrise.jpg', 'Annapurna at sunrise'],
        ['kaski', 'annapurna-sunrise.jpg', 'Annapurna at sunrise'],
    ];
    foreach ($locations as $location) {
        if (strpos($text, $location[0]) !== false) {
            return [$location[1], $location[2]];
        }
    }
    return ['annapurna-panorama.jpg', 'Annapurna massif near Manang, Nepal'];
}
