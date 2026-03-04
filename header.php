<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class("bg-gray-50"); ?>>

<header class="bg-white shadow">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">
      <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
    </h1>
    <?php
    wp_nav_menu([
        'theme_location' => 'primary',
        'menu_class' => 'flex space-x-6'
    ]);
    ?>
  </div>
</header>