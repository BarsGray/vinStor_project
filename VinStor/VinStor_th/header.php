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
  $adress_main = get_field('adress');
  $phone_main  = get_field('phone');
  $email_main  = get_field('email');
  $work_time   = get_field('work_time');
  $tg          = get_field('tg');
  $vk          = get_field('vk');
?>
<body>
  <header class="header">
    <div class="header_top_row">
      <div class="container">
        <div class="top_row_left">
          <p class="h_location">Воронеж <span class="location_icon"></span></p>
        </div>
        <div class="top_row_right">
          <?php if($tg): ?><a href="<?php echo $tg; ?>" class="h_social_link"><?php echo SVG_TG; ?><span class="text">Telegram</span></a><?php endif; ?>
          <?php if($vk): ?><a href="<?php echo $vk; ?>" class="h_social_link"><?php echo SVG_VK; ?><span class="text">ВКонтакте</span></a><?php endif; ?>
          <?php if($phone_main): ?><a href="tel:<?php echo merge_numbers($phone_main); ?>" class="h_tel_link"><?php echo SVG_PHONE; ?><span class="text"><?php echo $phone_main; ?></span></a><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="header_bottom_row">
      <div class="h_nav_row">
        <div class="container">
          <a href="/" class="h_logo"><img src="<?php echo TEMPLATE_URL ?>/img/logo.svg" alt="logo"></a>
          <div class="h_menu_row">
            <?php wp_nav_menu('menu=Меню в шапке&container=nav&container_class=menu'); ?>
            <a href="#" class="main_btn">Заказать звонок</a>
            <a href="#" class="menu_btn"><?php echo SVG_MENU_BTN; ?></a>
          </div>
        </div>
      </div>
      <div class="main_bunner">
        <div class="container">
          <div class="main_bunner_cont">
            <p class="main_bunner_title">Авто из Китая, Кореи и Европы под ключ</p>
            <p class="main_bunner_desc">Подберем, проверим и привезём авто под ваш бюджет. Берём на себя таможню, логистику и оформление документов.</p>
            <div class="main_bunner_cats">
              <a class="bunner_cat xit" href="#">ХИТЫ</a>
              <a class="bunner_cat eu" href="#">Европа</a>
              <a class="bunner_cat ch" href="#">Китай</a>
              <a class="bunner_cat kr" href="#">Корея</a>
            </div>
          </div>
          <div class="bunner_slider swiper">
            <div class="swiper-wrapper">
              <div class="bunner_slider_slide swiper-slide">
                <a href="#">
                  <div class="bunner_info">
                    <p class="bunner_info_name">Mazda RX-8</p>
                    <p class="bunner_info_price">от 2 400 000 ₽</p>
                  </div>
                  <img src="<?php echo TEMPLATE_URL ?>/img/bun_slider/img_bg_car.png" alt="">
                </a>
              </div>
              <div class="bunner_slider_slide swiper-slide">
                <a href="#">
                  <div class="bunner_info">
                    <p class="bunner_info_name">Mazda RX-8</p>
                    <p class="bunner_info_price">от 2 400 000 ₽</p>
                  </div>
                  <img src="<?php echo TEMPLATE_URL ?>/img/bun_slider/img_bg_car.png" alt="">
                </a>
              </div>
              <div class="bunner_slider_slide swiper-slide">
                <a href="#">
                  <div class="bunner_info">
                    <p class="bunner_info_name">Mazda RX-8</p>
                    <p class="bunner_info_price">от 2 400 000 ₽</p>
                  </div>
                  <img src="<?php echo TEMPLATE_URL ?>/img/bun_slider/img_bg_car.png" alt="">
                </a>
              </div>
              <div class="bunner_slider_slide swiper-slide">
                <a href="#">
                  <div class="bunner_info">
                    <p class="bunner_info_name">Mazda RX-8</p>
                    <p class="bunner_info_price">от 2 400 000 ₽</p>
                  </div>
                  <img src="<?php echo TEMPLATE_URL ?>/img/bun_slider/img_bg_car.png" alt="">
                </a>
              </div>
            </div>
            <div class="bunner_pagination"></div>
          </div>
        </div>
      </div>
    </div>
  </header>