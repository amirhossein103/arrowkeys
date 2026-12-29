<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php echo get_bloginfo( 'charset' ); ?>">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
</head>
<body id="id="page-top"" <?php body_class('min-h-screen bg-slate-50 text-ink antialiased'); ?>>

<?php wp_body_open(); ?>

<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:right-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-white focus:px-4 focus:py-3 focus:shadow-lg">
    <?php esc_html_e('رفتن به محتوای اصلی', 'arrowkeys'); ?>
</a>

<?php get_template_part('template-parts/header/site-header'); ?>