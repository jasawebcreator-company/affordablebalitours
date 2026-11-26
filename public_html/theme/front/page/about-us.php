<?php
$page_hero = [
    'kicker' => 'About Us',
    'title' => 'More than a tour.',
    'accent' => 'Your kind of Bali.',
    'desc' => 'Private Bali tours, thoughtful travel experiences and flexible itineraries created for the way you want to explore.',
    'image' => !empty($data->result->img_cover_url) ? $data->result->img_cover_url : 'https://jwc.gotra-resources.my.id/web-upload/1747990040-23-05-2025-VW2zJXqGENg4n9AC0aomIR65rSUHckf3.webp',
    'breadcrumb' => [
        ['link' => base_url(), 'label' => 'Home'],
        ['link' => '', 'label' => 'About Us'],
    ],
];
?>

<?php include __DIR__ . '/../partials/page_hero.php'; ?>

<?php $func->load('home/home_profile'); ?>
