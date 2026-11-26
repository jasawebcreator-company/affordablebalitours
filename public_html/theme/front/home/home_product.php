<?php
$title = $item->setting->title ?? '';
$subtitle = $item->setting->subtitle ?? '';
$subtitle_2 = $item->setting->subtitle2 ?? '';
$grid = (string) ($item->setting->grid ?? '1');
$route = ROUTE_PRODUCT_VIEW;
$products = isset($item->data) && is_array($item->data) ? $item->data : [];
$product_all_cars = !empty($products) && count(array_filter($products, function ($row) use ($data) {
    return abt_is_car($row, $data);
})) === count($products);
$product_section_id = 'product-' . ($item->setting->id ?? uniqid());
?>

<?php if (in_array($grid, ['2', '4'], true) || $product_all_cars): ?>
    <?php $products = abt_sort_cars($products); ?>
    <?php include __DIR__ . '/wrapper/cars.php'; ?>
<?php else: ?>
    <?php $products = abt_sort_products($products); ?>
    <?php include __DIR__ . '/wrapper/tours.php'; ?>
<?php endif; ?>
