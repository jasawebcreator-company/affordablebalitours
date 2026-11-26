<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?= $func->redirectToHTTPS() ?>

    <?= $func->favicon() ?>

    <title><?= $func->title_bar() ?></title>

    <?php if ($data->site_position == 'home'): ?>
        <meta name="description" content="<?= $data->web->site_desc ?>">
        <meta name="keywords" content="<?= $data->web->site_keyword ?>">
        <meta name="title" content="<?= $data->web->site_name ?>">
    <?php elseif ($data->site_position == 'view_blog'): ?>
        <meta name="description" content="<?= $data->result->seo_content ?>">
        <meta name="keywords" content="<?= $data->result->seo_keyword ?>">
        <meta name="title" content="<?= $data->result->seo_title ?>">
    <?php endif ?>

    <?= $func->meta_tag() ?>

    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0, shrink-to-fit=no">

    <?php include "functions.php" ?>
    <?php include "header_metadata.php" ?>
    <?php include "format_style.php" ?>

    <?= $func->xview_header() ?>
</head>
<body>
    <div class="body">
        <?php include "header_component.php" ?>
        <div role="main" class="main" id="main-content">
