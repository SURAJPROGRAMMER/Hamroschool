<?php
/**
 * Shared page header. Set before including:
 *   $pageTitle  string  page title (optional)
 */
$pageTitle = $pageTitle ?? '';
$fullTitle = $pageTitle !== '' ? $pageTitle . ' | HaMro ScHooL' : 'HaMro ScHooL';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($fullTitle) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/css/site.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="site-header__inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">HaMro ScHooL</a>
        <nav class="site-nav" aria-label="Main">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <a href="<?= e(url('About/about.html')) ?>">About</a>
            <div class="site-nav__menu">
                <a href="<?= e(url('browse.php')) ?>">Service</a>
                <?php $navBoards = nav_boards(); ?>
                <?php if ($navBoards): ?>
                    <ul class="site-nav__dropdown">
                        <?php foreach ($navBoards as $navBoard): ?>
                            <li><a href="<?= e(url('browse.php', ['board' => $navBoard['id']])) ?>"><?= e($navBoard['name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
            <a href="<?= e(url('profile_login/mo.html')) ?>">Profile</a>
        </nav>
    </div>
</header>
