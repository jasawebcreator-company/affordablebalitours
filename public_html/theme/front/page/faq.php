<?php
$page_hero = [
    'kicker' => 'Frequently Asked Questions',
    'title' => 'Good to know',
    'accent' => 'before you go.',
    'desc' => 'A few answers to help you start planning a Bali experience that fits you.',
    'image' => 'https://jwc.gotra-resources.my.id/web-upload/1747990040-23-05-2025-VW2zJXqGENg4n9AC0aomIR65rSUHckf3.webp',
    'breadcrumb' => [
        ['link' => base_url(), 'label' => 'Home'],
        ['link' => '', 'label' => 'FAQ'],
    ],
];
?>

<?php include __DIR__ . '/../partials/page_hero.php'; ?>

<?php $func->load('home/home_faq'); ?>
