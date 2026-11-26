<?php

function flattenMenu($menu)
{
    $result = [];

    foreach ($menu as $item) {
        $result[] = [
            'id'       => $item->id,
            'label'    => $item->label,
            'link'     => $item->link,
            'parent'   => $item->parent,
            'language' => $item->language,
        ];

        if (isset($item->child) && is_object($item->child)) {
            $childItems = flattenMenu($item->child);
            $result = array_merge($result, $childItems);
        }
    }

    return $result;
}

function simplify_menu($menu)
{
    $result = [];
    foreach ($menu as $item) {
        $new_item = [
            'label' => $item->label ?? '',
            'link'  => $item->link ?? '',
        ];
        if (!empty($item->child)) {
            $new_item['child'] = simplify_menu($item->child);
        }
        $result[] = $new_item;
    }
    return $result;
}

function wa_message($webname = "", $whatsapp = "", $package = "", $lang = "en")
{
    $waText = "Hello {$webname}, I'd like to ask about {$package}.";
    return "https://wa.me/" . $whatsapp . "?text=" . rawurlencode($waText);
}

function abt_brand($data)
{
    $name = trim((string) ($data->web->site_name ?? ''));
    return $name !== '' ? $name : 'Affordable Bali Tours';
}

function abt_wa_number($data)
{
    $number = preg_replace('/\D/', '', $data->social->whatsapp ?? '');
    if ($number === '') {
        $number = preg_replace('/\D/', '', $data->company->company_phone ?? '');
    }
    if (strpos($number, '0') === 0) {
        $number = '62' . substr($number, 1);
    }
    return $number;
}

function abt_wa_link($data, $text = '')
{
    $number = abt_wa_number($data);
    if ($number === '') {
        return base_url('contact');
    }
    return 'https://wa.me/' . $number . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

function abt_phone_label($value = '')
{
    $digits = preg_replace('/\D/', '', (string) $value);
    if ($digits === '') {
        return trim((string) $value);
    }
    if (strpos($digits, '0') === 0) {
        $digits = '62' . substr($digits, 1);
    }
    if (strpos($digits, '62') === 0 && strlen($digits) >= 11) {
        $rest = substr($digits, 2);
        return '+62 ' . substr($rest, 0, 3) . ' ' . substr($rest, 3, 4) . ' ' . substr($rest, 7);
    }
    return '+' . $digits;
}

function abt_heading($text = '', $fallback = '')
{
    $text = trim((string) $text);
    if ($text === '') {
        $text = $fallback;
    }
    if (preg_match('/<[a-z][\s\S]*>/i', $text)) {
        return $text;
    }
    if (strpos($text, '|') === false) {
        return htmlspecialchars($text);
    }
    $parts = array_map('trim', explode('|', $text, 2));
    return htmlspecialchars($parts[0]) . ' <em>' . htmlspecialchars($parts[1]) . '</em>';
}

function abt_heading_break($text = '', $fallback = '')
{
    $text = trim((string) $text);
    if ($text === '') {
        $text = $fallback;
    }
    if (preg_match('/<[a-z][\s\S]*>/i', $text) || strpos($text, '|') === false) {
        return abt_heading($text);
    }
    $parts = array_map('trim', explode('|', $text, 2));
    return htmlspecialchars($parts[0]) . '<br><em>' . htmlspecialchars($parts[1]) . '</em>';
}

function abt_plain($text = '')
{
    return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('|', ' ', (string) $text)), ENT_QUOTES, 'UTF-8')));
}

function abt_excerpt($html = '', $limit = 150)
{
    $text = abt_plain($html);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    $cut = mb_substr($text, 0, $limit);
    $space = mb_strrpos($cut, ' ');
    if ($space !== false && $space > $limit * 0.6) {
        $cut = mb_substr($cut, 0, $space);
    }
    return rtrim($cut, " \t\n\r\0\x0B,.;:-—") . '...';
}

function abt_initials($name = '')
{
    $words = preg_split('/[\s&]+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
    $initials = '';
    foreach (array_slice($words, 0, 2) as $word) {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
    }
    return $initials !== '' ? $initials : 'AB';
}

function abt_category($data, $package_id = '')
{
    foreach ($data->category ?? [] as $category) {
        if ((string) ($category->id ?? '') === (string) $package_id) {
            return $category;
        }
    }
    return null;
}

function abt_category_name($data, $product)
{
    $category = abt_category($data, $product->package_id ?? '');
    return $category && !empty($category->name) ? $category->name : 'Bali Tour';
}

function abt_is_car($product, $data = null)
{
    $tags = strtolower((string) ($product->tags ?? ''));
    if (preg_match('/(^|[\s,])car([\s,]|$)/', $tags)) {
        return true;
    }
    if ($data) {
        $category = abt_category($data, $product->package_id ?? '');
        if ($category && (strpos(strtolower($category->slug ?? ''), 'driver') !== false || strpos(strtolower($category->slug ?? ''), 'car') !== false)) {
            return true;
        }
    }
    return false;
}

function abt_currency($amount = 0)
{
    return (float) $amount > 1000 ? 'IDR' : 'USD';
}

function abt_format_price($amount = 0)
{
    $amount = (float) $amount;
    if ($amount <= 0) {
        return '';
    }
    return abt_currency($amount) . ' ' . number_format($amount, 0, '.', ',');
}

function abt_price($product, $data = null)
{
    return abt_format_price($product->price ?? 0);
}

function abt_show_price($product, $data = null)
{
    if (!empty($data->web->hide_price) && $data->web->hide_price !== '0') {
        return false;
    }
    if (!empty($product->hide_price) && $product->hide_price !== '0') {
        return false;
    }
    return abt_price($product, $data) !== '';
}

function abt_car_passengers($product)
{
    $text = abt_plain($product->content ?? '');
    if (preg_match('/recommended\s+(?:for\s+)?(\d+)\s*(?:passengers|guests|pax|people)/i', $text, $match)) {
        return (int) $match[1];
    }
    return 0;
}

function abt_car_hours($product)
{
    $text = abt_plain($product->content ?? '');
    if (preg_match('/(\d+)\s*hours?/i', $text, $match)) {
        return (int) $match[1];
    }
    return 10;
}

function abt_custom_fields($product, $type = '')
{
    $fields = $product->custom_fields ?? '[]';
    if (is_string($fields)) {
        $fields = json_decode($fields);
    }
    $fields = is_array($fields) ? $fields : [];
    usort($fields, function ($a, $b) {
        return ((int) ($a->sort ?? 0)) <=> ((int) ($b->sort ?? 0));
    });
    $result = [];
    foreach ($fields as $field) {
        $cells = [];
        foreach ($field->cells ?? [] as $cell) {
            $cells[strtolower(trim((string) ($cell->label ?? '')))] = trim((string) ($cell->value ?? ''));
        }
        $field_type = strtolower($cells['type'] ?? trim((string) ($field->name ?? '')));
        if ($type !== '' && $field_type !== strtolower($type)) {
            continue;
        }
        $label = $cells['name'] ?? trim((string) ($field->value ?? ''));
        if ($label === '') {
            continue;
        }
        $result[] = (object) ['type' => $field_type, 'label' => $label, 'cells' => (object) $cells];
    }
    return $result;
}

function abt_car_max_guests($product)
{
    $text = abt_plain($product->content ?? '');
    if (preg_match('/maximum\s+(\d+)\s*(?:guests|passengers|pax|people)?\s*without\s+luggage/i', $text, $match)) {
        return (int) $match[1];
    }
    return 0;
}

function abt_car_pill($product)
{
    $custom = trim((string) ($product->custom_field_1 ?? ''));
    if ($custom !== '') {
        return $custom;
    }
    $passengers = abt_car_passengers($product);
    if ($passengers >= 8) {
        return 'For larger groups';
    }
    return 'Ideal for couples & families';
}

function abt_sort_products($items)
{
    $items = is_array($items) ? $items : (array) $items;
    usort($items, function ($a, $b) {
        $sort = ((int) ($b->sort ?? 0)) <=> ((int) ($a->sort ?? 0));
        if ($sort !== 0) {
            return $sort;
        }
        return ((int) ($b->id ?? 0)) <=> ((int) ($a->id ?? 0));
    });
    return $items;
}

function abt_sort_cars($items)
{
    $items = is_array($items) ? $items : (array) $items;
    usort($items, function ($a, $b) {
        return ((float) ($a->price ?? 0)) <=> ((float) ($b->price ?? 0));
    });
    return $items;
}

function abt_collection_link($data, $products, $fallback = 'all')
{
    $ids = [];
    foreach ($products as $product) {
        $ids[(string) ($product->package_id ?? '')] = true;
    }
    if (count($ids) === 1) {
        $category = abt_category($data, array_keys($ids)[0]);
        if ($category && !empty($category->slug)) {
            return base_url(ROUTE_PRODUCT . $category->slug);
        }
    }
    return base_url(ROUTE_PRODUCT . $fallback);
}

function abt_date($value = '')
{
    $value = trim((string) $value);
    if ($value === '' || strpos($value, '0000') === 0) {
        return '';
    }
    $time = strtotime($value);
    return $time ? date('M Y', $time) : '';
}

function abt_faqs()
{
    return json_decode(json_encode([
        ['question' => 'Can I create my own Bali tour itinerary?', 'answer' => 'Yes. Tell us your travel dates, preferred destinations, interests and group size. Our team can discuss a private itinerary based on your preferences and practical travel times.'],
        ['question' => 'How much does a custom Bali tour cost?', 'answer' => 'Custom tour pricing depends on the itinerary, trip length, group size, vehicle and requested experiences. Contact us for a personalized quote with confirmed inclusions.'],
        ['question' => 'Are your tours private or shared?', 'answer' => 'Our custom tours are planned as private journeys for your own group. The exact transport, guides and included services will be specified in your booking details.'],
        ['question' => 'Can I book a private driver without a tour package?', 'answer' => 'Yes. We offer private car and driver services, including Toyota Avanza, Mitsubishi XPander and Toyota Hiace options. Ask our team to confirm availability and applicable terms.'],
        ['question' => 'Can you plan trips for families and small groups?', 'answer' => 'Yes. Share the number of adults and children, preferred pace and any special travel needs. We can discuss a suitable vehicle and itinerary.'],
        ['question' => 'How do I start planning my trip?', 'answer' => 'Send us a message on WhatsApp with your travel date, group size, pickup area and the places you would love to see. We will help you shape the route and send a personalized quote.'],
    ]));
}
