<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="2mpfUMJmwRUQF5ZE9UEn7dZiskd0XSM3HiLv_0UxQc4" />
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <!-- <meta name='robots' content='noindex,nofollow' /> -->
    <meta name="google-site-verification" content="uCxUnEU1PcI1z19UGqzCIu_Oow3XWENc_dLopscbVwI" />
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-PNMQ8CC2"></script>

    <!-- seo yandex -->
    <meta name="yandex-verification" content="0b8a10ae54bc5c25" />

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-DC4Y65WT4V"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-DC4Y65WT4V');
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,100..700;1,100..700&family=Lexend:wght@100..900&display=swap"
        rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body id="body" <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php do_action('ha_hook_header'); ?>
    <?php do_action('ha_hook_modal_search'); ?>