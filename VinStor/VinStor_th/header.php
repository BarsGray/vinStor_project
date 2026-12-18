<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php bloginfo('name'); ?></title>
  <link rel="shortcut icon" href="<?php echo TEMPLATE_URL; ?>/img/fav_logo.png" type="image/x-icon">
  <?php wp_head(); ?>
</head>
<?php
  $phone_main  = get_field('phone',58);
  $tg          = get_field('tg',58);
  $vk          = get_field('vk',58);
?>
<body>
  <header class="header">
    <div class="header_top_row">
      <div class="container">
        <div class="top_row_left">
          <p class="h_location">Воронеж <span class="location_icon"></span></p>
        </div>
        <div class="top_row_right">
          <?php if($tg): ?>
            <a href="<?php echo $tg; ?>" class="h_social_link"><?php echo SVG_TG; ?><span class="text">Telegram</span></a>
            <?php endif; ?>
          <?php if($vk): ?>
            <a href="<?php echo $vk; ?>" class="h_social_link"><?php echo SVG_VK; ?><span class="text">ВКонтакте</span></a>
            <?php endif; ?>
          <?php if($phone_main): ?>
            <a href="tel:<?php echo merge_numbers($phone_main); ?>" class="h_tel_link"><?php echo SVG_PHONE; ?><span class="text"><?php echo $phone_main; ?></span></a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="header_bottom_row">
      <div class="h_nav_row">
        <div class="container">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="h_logo"><img src="<?php echo TEMPLATE_URL ?>/img/logo.svg" alt="logo"></a>
          <div class="h_menu_row">
            <?php wp_nav_menu('menu=Меню в шапке&container=nav&container_class=menu'); ?>
            <a href="#" class="main_btn">Заказать звонок</a>
            <a href="#" class="menu_btn"><?php echo SVG_MENU_BTN; ?></a>
          </div>
        </div>
      </div>
      <?php if (is_front_page()) main_bunner(); ?>
    </div>
  </header>