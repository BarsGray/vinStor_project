<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php bloginfo('name'); ?></title>
  <link rel="shortcut icon" href="<?php echo TEMPLATE_URL; ?>/img/fav_logo.png" type="image/x-icon">
  <?php wp_head(); ?>
</head>
<body>
  <header class="header">
    <div class="header_top_row">
      <div class="container">
        <div class="top_row_left">
          <p class="h_location">Воронеж <span class="location_icon"></span></p>
        </div>
        <div class="top_row_right">
          <a href="#" class="h_social_link"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.89469 7.34283C6.0726 6.00611 8.1915 5.12524 9.2518 4.6994C12.2794 3.48394 12.9084 3.27266 13.3184 3.26567C13.4087 3.26444 13.6101 3.28581 13.7408 3.38817C13.8511 3.47449 13.8814 3.59122 13.8958 3.67302C13.9103 3.75523 13.9286 3.94143 13.9141 4.08735C13.7502 5.75126 13.0404 9.78895 12.6793 11.6526C12.5264 12.4414 12.2253 12.7057 11.9341 12.7316C11.3013 12.7879 10.8205 12.3276 10.2074 11.9395C9.24797 11.3328 8.7059 10.9547 7.77462 10.3624C6.69814 9.67756 7.39607 9.30146 8.00925 8.68653C8.16979 8.52541 10.9589 6.0764 11.013 5.85444C11.0198 5.82648 11.0262 5.7229 10.9623 5.66823C10.8985 5.61356 10.8044 5.63247 10.7367 5.64727C10.6404 5.66823 9.10788 6.64611 6.13862 8.58089C5.70342 8.86945 5.30911 9.00961 4.9561 9.00263C4.5669 8.9944 3.8183 8.79012 3.26175 8.61542C2.57915 8.40127 2.03666 8.28782 2.08393 7.92405C2.10819 7.73455 2.37859 7.54095 2.89469 7.34283Z" fill-rule="evenodd" clip-rule="evenodd" fill="#0055FF"/></svg><span class="text">Telegram</span></a>
          <a href="#" class="h_social_link"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.59109 11.9687C4.0712 11.9687 1.49316 8.98921 1.38574 4.03125H3.64982C3.72419 7.67026 5.39329 9.21168 6.71538 9.5295V4.03125H8.84733V7.1697C10.1529 7.03463 11.5244 5.60445 11.9871 4.03125H14.119C13.7637 5.96994 12.2764 7.40012 11.2187 7.98808C12.2764 8.46481 13.9704 9.71224 14.6149 11.9687H12.2681C11.7641 10.4591 10.5082 9.29113 8.84733 9.13223V11.9687H8.59109Z" fill="#0055FF"/></svg><span class="text">ВКонтакте</span></a>
          <a href="tel:+79991234567" class="h_tel_link"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.00586 3.72587C2.00586 2.77585 2.776 2.00587 3.72587 2.00586H5.38091C6.11008 2.00592 6.76591 2.44983 7.03672 3.12685L7.67124 4.7124C7.9147 5.32106 7.80396 6.01419 7.38495 6.51701L7.04351 6.92643C6.83785 7.17357 6.85461 7.53747 7.08279 7.76566L8.23551 8.91913C8.46322 9.14685 8.82703 9.16328 9.07474 8.9569L9.48416 8.61547C9.98741 8.19608 10.68 8.08684 11.288 8.32993L12.8743 8.96446L12.9982 9.0196C13.605 9.31743 13.9953 9.93655 13.9953 10.6203V12.2753L13.9862 12.4513C13.8981 13.3184 13.1658 13.9952 12.2753 13.9953C6.60382 13.9953 2.0059 9.39746 2.00586 3.72587ZM3.16613 3.72587C3.16617 8.75668 7.24465 12.835 12.2753 12.835C12.5842 12.835 12.835 12.5845 12.835 12.2753V10.6203C12.835 10.3655 12.6801 10.1363 12.4438 10.0416L10.8574 9.40711C10.6449 9.3221 10.4031 9.36059 10.2275 9.50682L9.81804 9.84825C9.15391 10.4017 8.19594 10.3955 7.54131 9.85505L7.41441 9.73948L6.26169 8.58601C5.61001 7.9342 5.56137 6.89211 6.15216 6.18313L6.4936 5.77371C6.62197 5.61961 6.66785 5.41523 6.6205 5.22455L6.59406 5.14372L5.95954 3.55817C5.86493 3.32165 5.63562 3.16619 5.38091 3.16613H3.72587C3.41666 3.16613 3.16613 3.41678 3.16613 3.72587Z" fill="#0055FF"/></svg><span class="text">+7 999 123-45-67</span></a>
        </div>
      </div>
    </div>

    <div class="header_bottom_row">
      <div class="h_nav_row">
        <div class="container">
          <a href="/" class="h_logo"><img src="<?php echo TEMPLATE_URL ?>/img/logo.svg" alt="logo"></a>
          <div class="h_menu_row">
            <?php wp_nav_menu('menu=Меню в шапке&container=nav&container_class=menu'); ?>
            <!-- <nav class="menu">
              <ul class="menu">
                <li><a href="#">Каталог</a></li>
                <li><a href="#">Как это работает</a></li>
                <li><a href="#">Отзывы</a></li>
                <li><a href="#">Контакты</a></li>
              </ul>
            </nav> -->
            <a href="#" class="main_btn">Заказать звонок</a>
            <a href="#" class="menu_btn"><svg class="ham hamRotate ham8" viewBox="0 0 100 100" width="30"><path class="line top" d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20" /><path class="line middle" d="m 30,50 h 40" /><path class="line bottom" d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20" /></svg></a>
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