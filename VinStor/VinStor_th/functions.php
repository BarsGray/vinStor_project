<?php
function main_bunner() { ?>
  <div class="main_bunner">
    <div class="container">
      <div class="main_bunner_cont">
        <?php if ($bunner_title = get_field('bunner_title',58)): ?>
          <p class="main_bunner_title"><?php echo $bunner_title; ?></p>
        <?php endif; ?>
        <?php if ($bunner_subtext = get_field('bunner_subtext',58)): ?>
          <p class="main_bunner_desc"><?php echo $bunner_subtext; ?></p>
        <?php endif;
          show_cat_links();
        ?>
      </div>
      <?php
        $bunner_slider = get_field('bunner_slider',58);
        if ($bunner_slider): ?>
          <div class="bunner_slider swiper">
            <div class="swiper-wrapper">
              <?php foreach($bunner_slider as $item): ?>
                <div class="bunner_slider_slide swiper-slide">
                  <a <?php echo $item['bun_avto_link'] ? 'href="'.$item['bun_avto_link'].'"': ''  ?>>
                    <?php if ($item['bun_avto_name'] || $item['bun_avto_price']): ?>
                      <div class="bunner_info">
                        <p class="bunner_info_name"><?php echo $item['bun_avto_name']; ?></p>
                        <p class="bunner_info_price"><?php echo $item['bun_avto_price']; ?></p>
                      </div>
                    <?php endif; ?>
                    <?php if($item['bun_avto_foto']): ?>
                      <img src="<?php echo $item['bun_avto_foto']['url']; ?>" alt="<?php echo $item['bun_avto_foto']['alt']; ?>">
                    <?php endif; ?>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
            <div class="bunner_pagination"></div>
          </div>
      <?php endif; ?>
    </div>
  </div>
<?php }
function show_cat_links() {
  $cat_pages = [24 => ['eu','Европа'], 26 => ['ch','Китай'],21 => ['kr','Корея']];
  $cat_links = '';
  foreach($cat_pages as $k => $v) if ($link = get_permalink($k)) $cat_links .= "<a class=\"bunner_cat {$v[0]}\" href=\"{$link}\">{$v[1]}</a>";
  if ($cat_links): ?><div class="main_bunner_cats"><a class="bunner_cat xit" href="#">ХИТЫ</a><?php echo $cat_links; ?></div><?php endif; ?>
<?php }
function show_contacts() { ?>
  <div class="section_contacts">
    <div class="container">
      <?php
        show_map();

        $phone_main  = get_field('phone',58);
        $adress_main = get_field('adress',58);
        $email_main  = get_field('email',58);
        $work_time   = get_field('work_time',58);
      ?>
      <ul class="contacts_list">
        <?php if ($phone_main): ?>
        <li class="contacts_item">
          <a href="tel:<?php echo merge_numbers($phone_main); ?>" class="contacts_link cont_phone">
            <div class="contacts_icon"></div>
            <p class="contacts_name">Телефон</p>
            <p class="contacts_value"><?php echo $phone_main; ?></p>
          </a>
        </li>
        <?php endif; ?>
        <?php if ($email_main): ?>
        <li class="contacts_item">
          <a href="mailto:<?php echo $email_main; ?>" class="contacts_link cont_email">
            <div class="contacts_icon"></div>
            <p class="contacts_name">Email</p>
            <p class="contacts_value"><?php echo $email_main; ?></p>
          </a>
        </li>
        <?php endif; ?>
        <?php if ($work_time): ?>
        <li class="contacts_item">
          <div class="contacts_link contacts_time">
            <div class="contacts_icon"></div>
            <p class="contacts_name">Режим работы</p>
            <p class="contacts_value"><?php echo $work_time; ?></p>
          </div>
        </li>
        <?php endif; ?>
        <?php if ($adress_main): ?>
        <li class="contacts_item">
          <div class="contacts_link cont_adress">
            <div class="contacts_icon"></div>
            <p class="contacts_name">Адрес</p>
            <p class="contacts_value"><?php echo $adress_main; ?></p>
          </div>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
<?php }
function show_map() { if ($map = get_field('map',58)): ?><p class="map"><?php echo $map; ?></p><?php endif; }
function show_form() { ?>
  <div class="section_form">
    <div class="container">
      <div class="form_box">
        <div class="action_box">
          <p class="action_title">Не знаете, с чего начать?</p>
          <p class="action_text">Оставьте заявку, и мы подберем автомобиль под ваш бюджет, вкусы и технические требования.</p>
          <ul>
            <li>Найдем редкую комплектацию или цвет под заказ</li>
            <li>Предложим 3-5 выгодных вариантов с ценами под ключ</li>
            <li>Проверим юридическую чистоту и техническое состояние</li>
          </ul>
        </div>
        <div class="wpcf7 js" id="wpcf7-f6-o1" lang="ru-RU" dir="ltr" data-wpcf7-id="6">
          <form action="/o-kompanii/#wpcf7-f6-o1" method="post" class="wpcf7-form init" aria-label="Контактная форма" novalidate="novalidate" data-status="init">
            <p><span class="wpcf7-form-control-wrap" data-name="your-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" autocomplete="name" aria-required="true" aria-invalid="false" placeholder="Ваше имя" value="" type="text" name="your-name"></span></p>
            <p><span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" autocomplete="tel" aria-required="true" aria-invalid="false" placeholder="Номер телефона" value="" type="tel" name="your-email"></span></p>
            <p><span class="wpcf7-form-control-wrap" data-name="acceptance-999"><span class="wpcf7-form-control wpcf7-acceptance"><span class="wpcf7-list-item"><label><input type="checkbox" name="acceptance-999" value="1" aria-invalid="false"><span class="wpcf7-list-item-label">Нажимая на кнопку, вы даете <a href="/soglasie-na-obrabotku-personalnyh-dannyh/">согласие на обработку своих персональных данных</a> и соглашаетесь с <a href="/privacy-policy/">политикой конфиденциальности</a>.</span></label></span></span></span></p>
            <p><button type="submit" disabled="">Отправить<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"></path></svg></button></p>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php }
function show_rewiews() { ?>
<?php
  $query = new WP_Query(['post_type' => 'rewiews', 'posts_per_page' => -1]);
  if($query->have_posts()): ?>
    <div class="section_title"><div class="container"><p class="main_title">Отзывы</p></div></div>
    <div class="section_reviews">
      <div class="container">
        <ul class="reviews_list">
          <?php while($query->have_posts()): $query->the_post(); ?>
          <?php $avto_name = get_field('avto_name'); ?>
            <li class="reviews_item">
              <p class="rewiews_item_name"><?php the_title(); ?></p>
              <div class="rewiews_item_text"><?php the_content(); ?></div>
              <div class="reviews_item_bottom_row">
                <?php if ($avto_name): ?>
                  <p class="rewiews_item_name_car"><?php echo $avto_name; ?></p>
                <?php endif; ?>
                <p class="rewiews_item_date"><?php echo get_the_date('d.m.Y'); ?></p>
              </div>
            </li>
          <?php endwhile; ?>
        </ul>
      </div>
    </div>
  <?php wp_reset_postdata();
endif; }




function show_carusel() { ?>
  <div class="section_carusel">
    <div class="container">
      <div class="carusel_top_row">
        <p class="carusel_title"><svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><use xlink:href="#stroke0_172_10851" fill="url(#paint0_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint1_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint2_linear_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint3_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint4_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint5_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint6_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint7_radial_172_10851)"/><g filter="url(#filter0_i_172_10851)"><use xlink:href="#stroke1_172_10851" fill="url(#paint8_radial_172_10851)"/><use xlink:href="#stroke1_172_10851" fill="url(#paint9_radial_172_10851)"/><use xlink:href="#stroke1_172_10851" fill="url(#paint10_radial_172_10851)"/></g><use xlink:href="#stroke2_172_10851" fill="url(#paint11_linear_172_10851)"/><use xlink:href="#stroke2_172_10851" fill="url(#paint12_radial_172_10851)"/><g filter="url(#filter1_f_172_10851)"><path d="M16.2722 16.4301C19.4559 11.7689 21.3178 6.72666 21.8863 5.48242C21.0572 11.8553 18.641 16.5211 14.0929 22.5298C10.4545 27.3367 9.79752 31.4518 9.82911 32.4533C8.69209 24.8059 12.2927 22.2567 16.2722 16.4301Z" fill="url(#paint13_linear_172_10851)"/></g><g filter="url(#filter2_f_172_10851)"><path d="M13.5244 11.3901C11.7369 13.6089 8.18372 19.7633 8.2717 26.6305C10.0337 19.5872 14.1508 17.3676 13.5244 11.3901Z" fill="url(#paint14_linear_172_10851)"/></g><defs><filter id="filter0_i_172_10851" x="13.0771" y="16.502" width="20.6914" height="25.3047" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="1.40625"/><feGaussianBlur stdDeviation="0.703125"/><feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/><feColorMatrix type="matrix" values="0 0 0 0 0.952941 0 0 0 0 0.615686 0 0 0 0 0.364706 0 0 0 1 0"/><feBlend mode="normal" in2="shape" result="effect1_innerShadow_172_10851"/></filter><filter id="filter1_f_172_10851" x="6.10059" y="1.9668" width="19.3018" height="34.002" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feGaussianBlur stdDeviation="1.75781" result="effect1_foregroundBlur_172_10851"/></filter><filter id="filter2_f_172_10851" x="4.05176" y="7.17188" width="13.7559" height="23.6777" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feGaussianBlur stdDeviation="2.10938" result="effect1_foregroundBlur_172_10851"/></filter><radialGradient id="paint0_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(32.9198 27.5885) rotate(-179.474) scale(23.5108 35.4559)"><stop stop-color="#FF953D"/><stop offset="1" stop-color="#FF5141"/></radialGradient><radialGradient id="paint1_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(14.1788 21.999) rotate(-157.937) scale(14.2232 24.543)"><stop stop-color="#CE5327"/><stop offset="1" stop-color="#CE5327" stop-opacity="0"/></radialGradient><linearGradient id="paint2_linear_172_10851" x1="25.1292" y1="41.6465" x2="25.1292" y2="34.6361" gradientUnits="userSpaceOnUse"><stop stop-color="#FF7583"/><stop offset="1" stop-color="#FF7583" stop-opacity="0"/></linearGradient><radialGradient id="paint3_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(6.73279 20.2617) rotate(24.0149) scale(4.2689 35.3362)"><stop stop-color="#FFAA7B"/><stop offset="1" stop-color="#FFAA7B" stop-opacity="0"/></radialGradient><radialGradient id="paint4_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(12.7184 9.06858) rotate(77.3196) scale(5.28049 6.58883)"><stop stop-color="#FF5E47"/><stop offset="1" stop-color="#FF5E47" stop-opacity="0"/></radialGradient><radialGradient id="paint5_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(22.5066 2.35156) rotate(87.8819) scale(13.9389 12.9019)"><stop stop-color="#FF2F3C"/><stop offset="1" stop-color="#FF2F3C" stop-opacity="0"/></radialGradient><radialGradient id="paint6_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(19.0292 7.0723) rotate(25.3285) scale(3.16105 6.34359)"><stop stop-color="#FF846C"/><stop offset="1" stop-color="#FF846C" stop-opacity="0"/></radialGradient><radialGradient id="paint7_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.046 11.7617) rotate(113.224) scale(3.13276 0.717909)"><stop stop-color="#FFA682"/><stop offset="1" stop-color="#FFA682" stop-opacity="0"/></radialGradient><radialGradient id="paint8_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(29.1849 34.0817) rotate(-168.558) scale(13.79 17.1725)"><stop stop-color="#FFDA2F"/><stop offset="1" stop-color="#FF8E41"/></radialGradient><radialGradient id="paint9_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.0804 12.3794) rotate(69.0442) scale(19.4459 16.8959)"><stop stop-color="#FD5639"/><stop offset="1" stop-color="#FE5533" stop-opacity="0"/></radialGradient><radialGradient id="paint10_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(26.4823 28.9292) rotate(174.239) scale(13.4732 32.9881)"><stop offset="0.627719" stop-color="#D7812D" stop-opacity="0"/><stop offset="1" stop-color="#D7812D"/></radialGradient><linearGradient id="paint11_linear_172_10851" x1="22.7197" y1="15.1562" x2="22.7197" y2="20.1713" gradientUnits="userSpaceOnUse"><stop stop-color="#F95131"/><stop offset="1" stop-color="#F95131" stop-opacity="0"/></linearGradient><radialGradient id="paint12_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(31.634 26.4177) rotate(143.063) scale(22.075 15.9739)"><stop offset="0.772305" stop-color="#F18A52" stop-opacity="0"/><stop offset="1" stop-color="#F18A52"/></radialGradient><linearGradient id="paint13_linear_172_10851" x1="20.6476" y1="6.41558" x2="10.5548" y2="31.821" gradientUnits="userSpaceOnUse"><stop stop-color="#FF7558"/><stop offset="1" stop-color="#F38758"/></linearGradient><linearGradient id="paint14_linear_172_10851" x1="13.1495" y1="11.7606" x2="7.70602" y2="27.347" gradientUnits="userSpaceOnUse"><stop stop-color="#FF815B"/><stop offset="1" stop-color="#FF9C6D"/></linearGradient><path id="stroke0_172_10851" d="M17.3853 12.4362C18.8127 10.1604 19.8289 8.01604 20.5223 6.21714C21.1564 4.57195 23.3611 3.88698 24.6134 5.12814C32.9077 13.3484 35.7016 19.8372 36.2845 27.2734C36.7356 34.8789 32.9974 41.6465 22.9642 41.6465C13.5444 41.6465 6.59295 35.0723 7.53821 24.6523C7.99636 19.6021 9.67522 15.5273 11.3259 12.661C12.4136 10.7724 14.9802 10.7374 16.4001 12.3908L16.4934 12.4994C16.7374 12.7836 17.1863 12.7535 17.3853 12.4362Z"/><path id="stroke1_172_10851" d="M14.0236 27.8952C15.5356 24.2971 18.3904 20.3751 20.7361 17.7014C22.0945 16.1532 24.422 16.095 25.8481 17.5812C29.5821 21.4725 30.8556 25.1065 31.9525 29.2702C33.2173 34.0713 31.9525 41.807 22.4354 41.807C14.2393 41.807 11.4001 34.1385 14.0236 27.8952Z"/><path id="stroke2_172_10851" d="M14.0236 27.8952C15.5356 24.2971 18.3904 20.3751 20.7361 17.7014C22.0945 16.1532 24.422 16.095 25.8481 17.5812C29.5821 21.4725 30.8556 25.1065 31.9525 29.2702C33.2173 34.0713 31.9525 41.807 22.4354 41.807C14.2393 41.807 11.4001 34.1385 14.0236 27.8952Z"/></defs></svg>Выбор покупателей</p>
        <div class="carusel_nav_box">
          <div class="carusel_btn_left"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.1992 4.80078L8.70633 11.2937C8.3158 11.6842 8.3158 12.3174 8.70633 12.7079L15.1992 19.2008" stroke-width="2" stroke="#383838"/></svg></div>
          <div class="carusel_btn_right"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.7998 4.80078L15.2927 11.2937C15.6832 11.6842 15.6832 12.3174 15.2927 12.7079L8.7998 19.2008" stroke-width="2" stroke="#383838"/></svg></div>
        </div>
        <a class="carusel_btn_more" href="#">Смотреть всё<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"/></svg></a>
      </div>
      <div class="carusel swiper">
        <div class="carusel_wrapper swiper-wrapper">
          <div class="car_item swiper-slide">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo TEMPLATE_URL ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
              <div class="xit_mark"><svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><use xlink:href="#stroke0_172_10851" fill="url(#paint0_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint1_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint2_linear_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint3_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint4_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint5_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint6_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint7_radial_172_10851)"/><g filter="url(#filter0_i_172_10851)"><use xlink:href="#stroke1_172_10851" fill="url(#paint8_radial_172_10851)"/><use xlink:href="#stroke1_172_10851" fill="url(#paint9_radial_172_10851)"/><use xlink:href="#stroke1_172_10851" fill="url(#paint10_radial_172_10851)"/></g><use xlink:href="#stroke2_172_10851" fill="url(#paint11_linear_172_10851)"/><use xlink:href="#stroke2_172_10851" fill="url(#paint12_radial_172_10851)"/><g filter="url(#filter1_f_172_10851)"><path d="M16.2722 16.4301C19.4559 11.7689 21.3178 6.72666 21.8863 5.48242C21.0572 11.8553 18.641 16.5211 14.0929 22.5298C10.4545 27.3367 9.79752 31.4518 9.82911 32.4533C8.69209 24.8059 12.2927 22.2567 16.2722 16.4301Z" fill="url(#paint13_linear_172_10851)"/></g><g filter="url(#filter2_f_172_10851)"><path d="M13.5244 11.3901C11.7369 13.6089 8.18372 19.7633 8.2717 26.6305C10.0337 19.5872 14.1508 17.3676 13.5244 11.3901Z" fill="url(#paint14_linear_172_10851)"/></g><defs><filter id="filter0_i_172_10851" x="13.0771" y="16.502" width="20.6914" height="25.3047" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="1.40625"/><feGaussianBlur stdDeviation="0.703125"/><feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/><feColorMatrix type="matrix" values="0 0 0 0 0.952941 0 0 0 0 0.615686 0 0 0 0 0.364706 0 0 0 1 0"/><feBlend mode="normal" in2="shape" result="effect1_innerShadow_172_10851"/></filter><filter id="filter1_f_172_10851" x="6.10059" y="1.9668" width="19.3018" height="34.002" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feGaussianBlur stdDeviation="1.75781" result="effect1_foregroundBlur_172_10851"/></filter><filter id="filter2_f_172_10851" x="4.05176" y="7.17188" width="13.7559" height="23.6777" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feGaussianBlur stdDeviation="2.10938" result="effect1_foregroundBlur_172_10851"/></filter><radialGradient id="paint0_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(32.9198 27.5885) rotate(-179.474) scale(23.5108 35.4559)"><stop stop-color="#FF953D"/><stop offset="1" stop-color="#FF5141"/></radialGradient><radialGradient id="paint1_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(14.1788 21.999) rotate(-157.937) scale(14.2232 24.543)"><stop stop-color="#CE5327"/><stop offset="1" stop-color="#CE5327" stop-opacity="0"/></radialGradient><linearGradient id="paint2_linear_172_10851" x1="25.1292" y1="41.6465" x2="25.1292" y2="34.6361" gradientUnits="userSpaceOnUse"><stop stop-color="#FF7583"/><stop offset="1" stop-color="#FF7583" stop-opacity="0"/></linearGradient><radialGradient id="paint3_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(6.73279 20.2617) rotate(24.0149) scale(4.2689 35.3362)"><stop stop-color="#FFAA7B"/><stop offset="1" stop-color="#FFAA7B" stop-opacity="0"/></radialGradient><radialGradient id="paint4_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(12.7184 9.06858) rotate(77.3196) scale(5.28049 6.58883)"><stop stop-color="#FF5E47"/><stop offset="1" stop-color="#FF5E47" stop-opacity="0"/></radialGradient><radialGradient id="paint5_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(22.5066 2.35156) rotate(87.8819) scale(13.9389 12.9019)"><stop stop-color="#FF2F3C"/><stop offset="1" stop-color="#FF2F3C" stop-opacity="0"/></radialGradient><radialGradient id="paint6_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(19.0292 7.0723) rotate(25.3285) scale(3.16105 6.34359)"><stop stop-color="#FF846C"/><stop offset="1" stop-color="#FF846C" stop-opacity="0"/></radialGradient><radialGradient id="paint7_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.046 11.7617) rotate(113.224) scale(3.13276 0.717909)"><stop stop-color="#FFA682"/><stop offset="1" stop-color="#FFA682" stop-opacity="0"/></radialGradient><radialGradient id="paint8_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(29.1849 34.0817) rotate(-168.558) scale(13.79 17.1725)"><stop stop-color="#FFDA2F"/><stop offset="1" stop-color="#FF8E41"/></radialGradient><radialGradient id="paint9_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.0804 12.3794) rotate(69.0442) scale(19.4459 16.8959)"><stop stop-color="#FD5639"/><stop offset="1" stop-color="#FE5533" stop-opacity="0"/></radialGradient><radialGradient id="paint10_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(26.4823 28.9292) rotate(174.239) scale(13.4732 32.9881)"><stop offset="0.627719" stop-color="#D7812D" stop-opacity="0"/><stop offset="1" stop-color="#D7812D"/></radialGradient><linearGradient id="paint11_linear_172_10851" x1="22.7197" y1="15.1562" x2="22.7197" y2="20.1713" gradientUnits="userSpaceOnUse"><stop stop-color="#F95131"/><stop offset="1" stop-color="#F95131" stop-opacity="0"/></linearGradient><radialGradient id="paint12_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(31.634 26.4177) rotate(143.063) scale(22.075 15.9739)"><stop offset="0.772305" stop-color="#F18A52" stop-opacity="0"/><stop offset="1" stop-color="#F18A52"/></radialGradient><linearGradient id="paint13_linear_172_10851" x1="20.6476" y1="6.41558" x2="10.5548" y2="31.821" gradientUnits="userSpaceOnUse"><stop stop-color="#FF7558"/><stop offset="1" stop-color="#F38758"/></linearGradient><linearGradient id="paint14_linear_172_10851" x1="13.1495" y1="11.7606" x2="7.70602" y2="27.347" gradientUnits="userSpaceOnUse"><stop stop-color="#FF815B"/><stop offset="1" stop-color="#FF9C6D"/></linearGradient><path id="stroke0_172_10851" d="M17.3853 12.4362C18.8127 10.1604 19.8289 8.01604 20.5223 6.21714C21.1564 4.57195 23.3611 3.88698 24.6134 5.12814C32.9077 13.3484 35.7016 19.8372 36.2845 27.2734C36.7356 34.8789 32.9974 41.6465 22.9642 41.6465C13.5444 41.6465 6.59295 35.0723 7.53821 24.6523C7.99636 19.6021 9.67522 15.5273 11.3259 12.661C12.4136 10.7724 14.9802 10.7374 16.4001 12.3908L16.4934 12.4994C16.7374 12.7836 17.1863 12.7535 17.3853 12.4362Z"/><path id="stroke1_172_10851" d="M14.0236 27.8952C15.5356 24.2971 18.3904 20.3751 20.7361 17.7014C22.0945 16.1532 24.422 16.095 25.8481 17.5812C29.5821 21.4725 30.8556 25.1065 31.9525 29.2702C33.2173 34.0713 31.9525 41.807 22.4354 41.807C14.2393 41.807 11.4001 34.1385 14.0236 27.8952Z"/><path id="stroke2_172_10851" d="M14.0236 27.8952C15.5356 24.2971 18.3904 20.3751 20.7361 17.7014C22.0945 16.1532 24.422 16.095 25.8481 17.5812C29.5821 21.4725 30.8556 25.1065 31.9525 29.2702C33.2173 34.0713 31.9525 41.807 22.4354 41.807C14.2393 41.807 11.4001 34.1385 14.0236 27.8952Z"/></defs></svg><span>ХИТ</span></div>
            </a>
          </div>
        </div>
        <div class="swiper-scrollbar"></div>
        <a class="carusel_mobile_btn_more main_btn" href="#">Смотреть всё<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"/></svg></a>
      </div>
    </div>
  </div>
<?php }




function show_car_item() {
  $engines = get_car_param_tax('cars_engine'); ?>
  <div class="car_item">
    <a class="car_item_link" href="<?php the_permalink(); ?>">
      <div class="car_item_foto"><?php the_post_thumbnail('size_600_600'); ?></div>
      <p class="car_item_title"><?php the_title(); ?></p>
      <p class="car_item_desc"><?php echo ($equipment_name = get_field('equipment_name')) ? 'Комплектация '.$equipment_name :''; ?></p>
      <div class="car_item_specs">
        <?php if ($year = get_field('year')): ?>
          <div class="car_item_spec year"><?php echo $year; ?></div>
        <?php endif; ?>
        <?php if ($mileage = get_field('mileage')): ?>
          <div class="car_item_spec mileage"><?php echo number_format((int) $mileage, 0, '', ' '); ?></div>
        <?php endif; ?>
        <?php if ($engines): ?>
          <div class="car_item_spec engin"><?php echo $engines; ?></div>
        <?php endif; ?>
      </div>
      <?php if ($price = get_field('price')): ?>
        <div class="car_item_price"><?php echo number_format((int) $price, 0, '', ' '); ?> ₽</div>
      <?php endif; ?>
    </a>
  </div>
<?php }
function show_prod_params() {
  $option_types = ['comfort','safety','salon','equipment'];
  foreach($option_types as $option_type) {
    $options = get_field($option_type);
    if (empty($options)) continue;
    $option_type_names = ['comfort' => 'Комфорт','safety' => 'Безопасность','salon' => 'Салон','equipment' => 'Оснащение']; ?>
    <div class="prod_params">
      <p class="prod_params_title comfort"><?php echo $option_type_names[$option_type]; ?></p>
      <ul class="prod_params_list">
        <?php foreach($options as $option): ?>
          <li class="prod_params_list_item"><?php echo $option[$option_type.'_item']; ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php }
}
function create_filter_range_field($field) {
  global $wpdb;
  $values = '';
  $step = 1;
  $min = 0;
  $max = 0;
  $prefix = '';

  $check_values_min = isset($_GET[$field.'_min']) ? $_GET[$field.'_min'] : '';
  $check_values_max = isset($_GET[$field.'_max']) ? $_GET[$field.'_max'] : '';

  if ($field === 'year') {
    $values = $wpdb->get_row("SELECT MIN(CAST(pm.meta_value AS UNSIGNED)) AS min, MAX(CAST(pm.meta_value AS UNSIGNED)) AS max FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '{$field}' AND pm.meta_value REGEXP '^[0-9]+$' AND p.post_type = 'cars' AND p.post_status = 'publish'");
    $min = (int) $values->min;
    $max = (int) $values->max;
  }
  elseif ($field === 'volume') {
    $values = $wpdb->get_row("SELECT MIN(CAST(REPLACE(pm.meta_value, ',', '.') AS DECIMAL(10,2))) AS min, MAX(CAST(REPLACE(pm.meta_value, ',', '.') AS DECIMAL(10,2))) AS max FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '{$field}' AND pm.meta_value REGEXP '^[0-9]+([,.][0-9]+)?$' AND p.post_type = 'cars' AND p.post_status = 'publish'");
    $step = 0.1;
    $prefix = ' л';
    $min = (float) $values->min;
    $max = (float) $values->max;
  } ?>
  
  <div class="multi_select_elem_grup">
    <?php for ($i = 0; $i < 2; $i++):
        $full = '';
        if ($i === 0 && $check_values_min) $full = 'full';
        elseif ($i === 1 && $check_values_max) $full = 'full';
      ?>

      <div class="multi_select_elem <?php echo $field; ?>">
        <?php if ($field === 'year'): ?>
          <div class="multi_select_input <?php echo $full;?>"><span class="select_input_name"><?php echo ($i === 0) ? 'Год <span>выпуска</span> от' : 'до'; ?></span><input class="select_input_field" type="text" <?php echo ($i === 0) ? "placeholder=\"{$check_values_min}\"":"placeholder=\"{$check_values_max}\""; ?>></div>
        <?php endif; ?>
        <?php if ($field === 'volume'): ?>
          <div class="multi_select_input <?php echo $full;?>"><span class="select_input_name"><?php echo ($i === 0) ? 'Объём от, л' : 'до'; ?></span><input class="select_input_field" type="text" <?php echo ($i === 0) ? "placeholder=\"{$check_values_min}{$prefix}\"":"placeholder=\"{$check_values_max}{$prefix}\""; ?>></div>
        <?php endif; ?>
        <div class="multi_select_list_wrap">
          <div class="multi_select_list_head">
            <div class="multi_select_list_close"></div>
            <?php if ($field === 'year'): ?>
              <p class="multi_select_list_title"><?php echo ($i === 0) ? 'Год от' : 'Год до'; ?></p>
            <?php endif; ?>
            <?php if ($field === 'volume'): ?>
              <p class="multi_select_list_title"><?php echo ($i === 0) ? 'Объём от' : 'Объём до'; ?></p>
            <?php endif; ?>
            <div class="multi_select_list_clear">Сбросить</div>
            <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
          </div>
          <ul class="multi_select_list">
            <li class="select_input_clear">Сбросить</li>
            <?php
              $from_get_value = ($i === 0) ? $check_values_min : $check_values_max;
              for ($value = $min; $value <= $max; $value += $step) echo '<li class="multi_select_option'.((string) $from_get_value === (string) $value ? ' active' :'').'" data-value="'.$value.'">'.$value.$prefix.'</li>';
            ?>
          </ul>
        </div>
        <input type="hidden" name="<?php echo ($i === 0) ? "{$field}_min" : "{$field}_max"; ?>" <?php echo ($i === 0) ? "value=\"{$check_values_min}\"":"value=\"{$check_values_max}\""; ?>>
      </div>
    <?php endfor; ?>
  </div>
<?php }
function create_filter_cat_field($params = []) {
  $params = array_merge(['taxonomy' => '','mod_class' => '','name_field' => '','name_input' => ''], $params);
  $terms = get_terms(['taxonomy' => $params['taxonomy'],'hide_empty' => true,'parent' => 0]);
  
  $arr_values = [];
  if (isset($_GET[$params['name_input']])) $arr_values = array_filter(array_map('trim', explode(',', $_GET[$params['name_input']])));

  $is_model = $params['name_input'] === 'model';
  $marka_is_checked = $is_model && isset($_GET['marka']) && $_GET['marka'] !== '';
  $check_values = isset($_GET[$params['name_input']]) ? $_GET[$params['name_input']] : '';

?>
  <div class="multi_select_elem <?php  echo $params['mod_class']; echo ($is_model && !$marka_is_checked) ? ' disabled' : ''; ?>">
    <div class="multi_select_input <?php echo $check_values ? 'full' : '';?>"><span class="select_input_name"><?php echo $params['name_field']; ?></span><input class="select_input_field" type="text" <?php // echo $check_values ? "placeholder=\"{$check_values}\"":''; ?>></div>
    <div class="multi_select_list_wrap">
      <div class="multi_select_list_head">
        <div class="multi_select_list_close"></div>
        <p class="multi_select_list_title"><?php echo $params['name_field']; ?></p>
        <div class="multi_select_list_clear">Сбросить</div>
        <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
      </div>
      <ul class="multi_select_list">
        <li class="select_input_clear">Сбросить</li>
        <?php
          if ($is_model) {
            $check_marka = isset($_GET['marka']) ? $_GET['marka'] : '';
            foreach($terms as $term) {
              $models = get_terms(['taxonomy' => 'cars_marka_model','hide_empty' => true,'parent' => $term->term_id,]);
              foreach($models as $model) { ?>
                <li class="multi_select_option <?php echo in_array($model->name, $arr_values) ? 'active':''; ?>" data-value="<?php echo $model->name; ?>" data-brand="<?php echo $term->term_id; ?>" <?php echo ($check_marka !== $term->name) ? ' hidden ':''; ?>><?php echo $model->name; ?></li>
              <?php }
            }
          } else {
            foreach($terms as $term) { ?>
              <li class="multi_select_option <?php echo in_array($term->name, $arr_values) ? 'active':''; ?>" <?php echo ($params['name_input'] === 'marka') ? "data-brand=\"{$term->term_id}\"":''; ?> data-value="<?php echo $term->name; ?>"><?php echo $term->name; ?></li>
          <?php }
          } ?>
      </ul>
    </div>
    <input type="hidden" name="<?php echo $params['name_input']; ?>" <?php echo $check_values ? "value=\"{$check_values}\"":''; ?>>
  </div>
<?php }

function show_catalog() { ?>
  <div class="section_title"><div class="container"><p class="main_title">Продажа автомобилей</p></div></div>
  <div class="section_catalog">
    <div class="container">
    <?php
      // sh_print($_GET);
      // Получение одного значения
      function cars_get_filter_value($key, $default = '') {
        if (!isset($_GET[$key])) return $default;
        return sanitize_text_field(wp_unslash($_GET[$key]));
      }
      // Получение списка значений через запятую
      function cars_get_filter_array($key) {
        $value = cars_get_filter_value($key);
        if ($value === '') return [];
        return array_filter(array_map('trim', explode(',', $value)));
      }

      // Марка и модель
      $marka = cars_get_filter_value('marka'); // Марка — одна
      $model = cars_get_filter_array('model'); // Модели — несколько
      // Состояние
      $condition = cars_get_filter_value('condition', 'all');
      // Списки значений
      $engine       = cars_get_filter_array('engine');
      $transmission = cars_get_filter_array('transmission');
      $body         = cars_get_filter_array('body');
      // Числовые диапазоны
      $volume_min  = cars_get_filter_value('volume_min');
      $volume_max  = cars_get_filter_value('volume_max');
      $price_min   = cars_get_filter_value('price_min');
      $price_max   = cars_get_filter_value('price_max');
      $year_min    = cars_get_filter_value('year_min');
      $year_max    = cars_get_filter_value('year_max');
      $mileage_min = cars_get_filter_value('mileage_min');
      $mileage_max = cars_get_filter_value('mileage_max');

      // Утильсбор
      $util = cars_get_filter_value('util');
      // Регион
      $cars_page = get_permalink(19);
      $region = '';
      if (is_page(26)) {$region = 'kitaj'; $cars_page = get_permalink(26);}
      elseif (is_page(24)) {$region = 'evropa'; $cars_page = get_permalink(24);}
      elseif (is_page(21)) {$region = 'koreya'; $cars_page = get_permalink(21);}

      // ==============================================

      $tax_query = ['relation' => 'AND'];
      // Марка и модель
      if ($marka) $tax_query[] = [ 'taxonomy' => 'cars_marka_model', 'field' => 'name', 'terms' => $marka, ];
      if ($model) $tax_query[] = ['taxonomy' => 'cars_marka_model','field' => 'name','terms' => $model,'operator' => 'IN',];
      // Двигатель
      if ($engine) $tax_query[] = ['taxonomy' => 'cars_engine','field' => 'name','terms' => $engine,'operator' => 'IN',];
      // Коробка передач
      if ($transmission) $tax_query[] = ['taxonomy' => 'cars_transmission','field' => 'name','terms' => $transmission,'operator' => 'IN',];
      // Кузов
      if ($body) $tax_query[] = ['taxonomy' => 'cars_body','field' => 'name','terms' => $body,'operator' => 'IN',];
      // Состояние
      if ($condition !== 'all') $tax_query[] = ['taxonomy' => 'cars_condition', 'field' => 'slug', 'terms' => $condition,];
      // Регион
      if ($region) $tax_query[] = ['taxonomy' => 'cars_region', 'field' => 'slug', 'terms' => $region,];

      // ==============================================

      function cars_add_numeric_filter(&$meta_query, $key, $min, $max) {

        $min = ($min !== '' && is_numeric(str_replace(',', '.', $min))) ? (float) str_replace(',', '.', $min) : '';
        $max = ($max !== '' && is_numeric(str_replace(',', '.', $max))) ? (float) str_replace(',', '.', $max) : '';

        if ($min !== '' && $max !== '')
          $meta_query[] = ['key' => $key, 'value' => [$min, $max], 'type' => 'DECIMAL(10,2)', 'compare' => 'BETWEEN'];
        elseif ($min !== '')
          $meta_query[] = ['key' => $key, 'value' => $min, 'type' => 'DECIMAL(10,2)', 'compare' => '>='];
        elseif ($max !== '')
          $meta_query[] = ['key' => $key, 'value' => $max, 'type' => 'DECIMAL(10,2)', 'compare' => '<='];
      }

      $meta_query = ['relation' => 'AND'];
      cars_add_numeric_filter($meta_query, 'volume', $volume_min, $volume_max);
      cars_add_numeric_filter($meta_query, 'price', $price_min, $price_max);
      cars_add_numeric_filter($meta_query, 'year', $year_min, $year_max);
      cars_add_numeric_filter($meta_query, 'mileage', $mileage_min, $mileage_max);

      // Утильсбор
      if ($util !== '') $meta_query[] = ['key' => 'util','value' => '"' . $util . '"','compare' => 'LIKE'];

      // ==============================================

      $args = [
        'post_type'      => 'cars',
        'post_status'    => 'publish',
        // 'posts_per_page' => 2,
        'posts_per_page' => 12,
        'paged'          => max(1, get_query_var('paged')),
        'orderby'        => 'date',
        'order'          => 'DESC',
      ];

      // Таксономии
      if (count($tax_query) > 1) $args['tax_query'] = $tax_query;
      // Метаполя
      if (count($meta_query) > 1) $args['meta_query'] = $meta_query;

      // sh_print($args);
      $cars_query = new WP_Query($args);

      // ==============================================
    ?>
      <div class="catalog_template">
        <div class="catalog_filter">
          <form class="filter_on_catalog" method='get' action="<?php echo $cars_page; ?>">
            <div class="filter_cat_top">
              <div class="condition">
                <?php
                  $terms = get_terms(['taxonomy' => 'cars_condition','hide_empty' => true,'parent' => 0]);
                  $label_text_arr = ['all' => 'Все','new' => 'Новая','used' => 'С пробегом',];
                ?>
                <input type="radio" name="condition" value="all" id="all" <?php echo $condition ==='all' ? ' checked' :''; ?>>
                <label class="condition_check" for="all"><?php echo $label_text_arr['all']; ?></label>
                <?php foreach($terms as $term): ?>
                  <input type="radio" name="condition" value="<?php echo $term->slug; ?>" id="<?php echo $term->slug; ?>" <?php echo $condition === $term->slug ? ' checked':''; ?>>
                  <label class="condition_check" for="<?php echo $term->slug; ?>"><?php echo $label_text_arr[$term->slug]; ?></label>
                <?php endforeach; ?>
              </div>
              <ul class="filter_data">
                <li class="filter_data_item filter_open">Фильтры<span class="filter_count"></span></li>
                <li class="filter_data_item" data-filter-type="marka">Марка</li>
                <li class="filter_data_item" data-filter-type="model">Модель</li>
                <li class="filter_data_item" data-filter-type="engine">Двигатель</li>
                <li class="filter_data_item" data-filter-type="volume">Объём</li>
                <li class="filter_data_item" data-filter-type="price">Цена</li>
                <li class="filter_data_item" data-filter-type="year">Год выпуска</li>
                <li class="filter_data_item" data-filter-type="mileage">Пробег</li>
                <li class="filter_data_item" data-filter-type="transmission">Коробка</li>
                <li class="filter_data_item" data-filter-type="body">Кузов</li>
              </ul>
            </div>

            <div class="filter_cat_bot">
              <div class="filter_head">
                <div class="filter_close"></div>
                <p class="filter_title">Фильтры</p>
                <div class="filter_reset">Сбросить</div>
              </div>
              <div class="recycling">
                <label class="recycling_check">
                  <input type="checkbox" name="util" value="yes" <?php echo $util ? 'checked':''; ?>>
                  <span class="recycling_text">
                    <span class="recycling_top">Льготный утильсбор</span>
                    <span class="recycling_bot">авто до 160 л.с.</span>
                  </span>
                </label>
              </div>
              <?php create_filter_cat_field(['taxonomy' => 'cars_marka_model','name_input' => 'marka','mod_class' => 'marka','name_field' => 'Марка']); ?>
              <?php create_filter_cat_field(['taxonomy' => 'cars_marka_model','name_input' => 'model','mod_class' => 'model','name_field' => 'Модель']); ?>
              <?php create_filter_cat_field(['taxonomy' => 'cars_engine','name_input' => 'engine','name_field' => 'Двигатель']); ?>
              <?php create_filter_range_field('volume'); ?>
              <div class="multi_select_elem_grup">
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input <?php echo $price_min ? 'full' :''; ?>"><span class="select_input_name">Цена от, ₽</span><input class="select_input_field input_val price" type="text" value="<?php echo $price_min !== '' ? number_format((int) $price_min, 0, '', ' ') . ' ₽' : ''; ?>"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="price_min" value="<?php echo $price_min; ?>">
                </div>
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input <?php echo $price_max ? 'full' :''; ?>"><span class="select_input_name">до</span><input class="select_input_field input_val price" type="text" value="<?php echo $price_max !== '' ? number_format((int) $price_max, 0, '', ' ') . ' ₽' : ''; ?>"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="price_max" value="<?php echo $price_max; ?>">
                </div>
              </div>
              <div class="multi_select_elem_wrap">
                <?php create_filter_cat_field(['taxonomy' => 'cars_body','name_input' => 'body','name_field' => 'Кузов']); ?>
                <?php create_filter_cat_field(['taxonomy' => 'cars_transmission','name_input' => 'transmission','name_field' => 'Коробка']); ?>
              </div>
              <?php create_filter_range_field('year'); ?>
              <div class="multi_select_elem_grup">
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input <?php echo $mileage_min ? 'full' :''; ?>"><span class="select_input_name">Пробег от, км</span><input class="select_input_field input_val mileage" inputmode="numeric" type="text" value="<?php echo $mileage_min !== '' ? number_format((int) $mileage_min, 0, '', ' ') . ' км' : ''; ?>"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="mileage_min" value="<?php echo $mileage_min; ?>">
                </div>
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input <?php echo $mileage_max ? 'full' :''; ?>"><span class="select_input_name">до</span><input class="select_input_field input_val mileage" inputmode="numeric" type="text" value="<?php echo $mileage_max !== '' ? number_format((int) $mileage_max, 0, '', ' ') . ' км' : ''; ?>"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="mileage_max" value="<?php echo $mileage_max; ?>">
                </div>
              </div>
              <div class="select_button_box">
                <button class="select_button">Показать авто<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 10L14 14M6.66667 11.3333C4.08934 11.3333 2 9.244 2 6.66667C2 4.08934 4.08934 2 6.66667 2C9.244 2 11.3333 4.08934 11.3333 6.66667C11.3333 9.244 9.244 11.3333 6.66667 11.3333Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/></svg></button>
              </div>
            </div>
          </form>
        </div>



        <div class="catalog_treidin swiper">
          <div class="treidin_wrap swiper-wrapper">
            <div class="treidin_slide swiper-slide" style="background-image: url('<?php echo bloginfo('template_url'); ?>/img/treidin.png');">
              <a class="treidin_slide_link">
                <p class="treidin_title">Трейд-ин-0</p>
                <p class="treidin_text">Оценим ваше авто за 15 минут</p>
              </a>
            </div>
            <div class="treidin_slide swiper-slide" style="background-image: url('<?php echo bloginfo('template_url'); ?>/img/treidin.png');">
              <a class="treidin_slide_link">
                <p class="treidin_title">Трейд-ин-1</p>
                <p class="treidin_text">Оценим ваше авто за 15 минут</p>
              </a>
            </div>
            <div class="treidin_slide swiper-slide" style="background-image: url('<?php echo bloginfo('template_url'); ?>/img/treidin.png');">
              <a class="treidin_slide_link">
                <p class="treidin_title">Трейд-ин-2</p>
                <p class="treidin_text">Оценим ваше авто за 15 минут</p>
              </a>
            </div>
          </div>
          <div class="treidin_pagination"></div>
        </div>
        

        
        <div class="catalog_cars">
          <?php if ($cars_query->have_posts()) :
            while ($cars_query->have_posts()) : $cars_query->the_post();
              show_car_item();
            endwhile;
          else : echo '<p>Автомобили не найдены.</p>';
          endif; wp_reset_postdata(); ?>
        </div>

        <div class="catalog_form">
          <div class="action_box">
            <p class="action_title">Не знаете, с чего начать?</p>
            <p class="action_text">Оставьте заявку, и мы подберем автомобиль под ваш бюджет, вкусы и технические требования.</p>
          </div>
          <div class="wpcf7 js" id="wpcf7-f6-o1" lang="ru-RU" dir="ltr" data-wpcf7-id="6">
            <form action="/o-kompanii/#wpcf7-f6-o1" method="post" class="wpcf7-form init" aria-label="Контактная форма" novalidate="novalidate" data-status="init">
              <p><span class="wpcf7-form-control-wrap" data-name="your-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" autocomplete="name" aria-required="true" aria-invalid="false" placeholder="Ваше имя" value="" type="text" name="your-name"></span></p>
              <p><span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" autocomplete="tel" aria-required="true" aria-invalid="false" placeholder="Номер телефона" value="" type="tel" name="your-email"></span></p>
              <p><span class="wpcf7-form-control-wrap" data-name="acceptance-999"><span class="wpcf7-form-control wpcf7-acceptance"><span class="wpcf7-list-item"><label><input type="checkbox" name="acceptance-999" value="1" aria-invalid="false"><span class="wpcf7-list-item-label">Нажимая на кнопку, вы даете <a href="/soglasie-na-obrabotku-personalnyh-dannyh/">согласие на обработку своих персональных данных</a> и соглашаетесь с <a href="/privacy-policy/">политикой конфиденциальности</a>.</span></label></span></span></span></p>
              <p><button type="submit" disabled="">Отправить<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"></path></svg></button></p>
            </form>
          </div>
        </div>

      </div>
		  <?php wp_pagenavi(['query' => $cars_query]); ?>
    </div>
  </div>
<?php }



























function show_does_this_work() { ?>
  <div class="section_title"><div class="container"><p class="main_title">Как это работает</p></div></div>
  <div class="section_delivery">
    <div class="container">
      <p class="delivery_title">Доставка и логистика</p>
      <div class="delivery_img"></div>
      <ul class="delivery_list">
        <li class="delivery_item">
          <p class="delivery_item_title"><span class="delivery_item_icon"></span>Международная логистика</p>
          <p class="delivery_item_text">Организуем перевозку морем и автовозами из Азии и Европы с полным контролем на всех этапах пути.</p>
        </li>
        <li class="delivery_item">
          <p class="delivery_item_title"><span class="delivery_item_icon"></span>Таможенное оформление</p>
          <p class="delivery_item_text">Собственный брокер берет на себя все вопросы растаможки, включая оформление СБКТС и ЭПТС.</p>
        </li>
        <li class="delivery_item">
          <p class="delivery_item_title"><span class="delivery_item_icon"></span>Доставка по России</p>
          <p class="delivery_item_text">Перевозим автомобили на собственных автозаках до вашего города, обеспечивая сохранность в пути.</p>
        </li>
        <li class="delivery_item">
          <p class="delivery_item_title"><span class="delivery_item_icon"></span>Страхование</p>
          <p class="delivery_item_text">Груз застрахован на время перевозки, а состояние фиксируется на фото при каждой перегрузке без исключений.</p>
        </li>
      </ul>
    </div>
  </div>

  <div class="section_how_it_work">
    <div class="container">
      <p class="how_it_work_title">Как это рабоатет</p>
      <ol class="how_it_work_list">
        <li class="how_it_work_item">
          <p class="how_it_work_item_title">Оставляете заявку</p>
          <p class="how_it_work_item_text">Указываете марку, модель, бюджет и пожелания. Мы связываемся с вами в течение 15 минут и уточняем детали.</p>
        </li>
        <li class="how_it_work_item">
          <p class="how_it_work_item_title">Мы подбираем авто</p>
          <p class="how_it_work_item_text">Ищем варианты на аукционах и у проверенных дилеров. Присылаем фото, видео и полный отчёт о состоянии.</p>
        </li>
        <li class="how_it_work_item">
          <p class="how_it_work_item_title">Доставляем под ключ</p>
          <p class="how_it_work_item_text">Оформляем документы, проводим таможню и доставляем автомобиль в ваш город. Вы получаете ключи.</p>
        </li>
      </ol>
    </div>
  </div>
  
  <div class="section_guarantees">
    <div class="container">
      <p class="guarantees_title">Наши гарантии</p>
      <ul class="guarantees_list">
        <li class="guarantees_item">
          <div class="guarantee_icon check"></div>
          <p class="guarantee_item_title">Юридическая чистота</p>
          <p class="guarantee_item_text">Проверяем историю автомобиля по всем базам, включая залоги, аресты и ограничения. Вы получаете полный отчет до внесения предоплаты</p>
        </li>
        <li class="guarantees_item">
          <div class="guarantee_icon tags"></div>
          <p class="guarantee_item_title">Прозрачные цены</p>
          <p class="guarantee_item_text">Финальная стоимость фиксируется в договоре. Все таможенные пошлины и сборы уже включены в цену. Никаких скрытых комиссий или доплат</p>
        </li>
        <li class="guarantees_item">
          <div class="guarantee_icon clock"></div>
          <p class="guarantee_item_title">Соблюдение сроков</p>
          <p class="guarantee_item_text">Держим вас в курсе на каждом этапе доставки. Все сроки прописаны в договоре. Если машина задержится, мы компенсируем ожидание</p>
        </li>
      </ul>
    </div>
  </div>

  <div class="section_accordion">
    <div class="container">
      <div class="accordion_left_box">
        <div class="accordion_text_box">
          <p class="accordion_title">Часто задаваемые вопросы</p>
          <p class="accordion_text">Отвечаем на то, что волнует больше всего</p>
        </div>
        <div class="accordion_dec_img"></div>
      </div>
      <div class="accordion_right_box">
        <ul class="accordion">
          <li class="accordion_item active">
            <p class="accordion_item_title">Личная охрана</p>
            <p class="accordion_item_text">Личная охрана помогает защитить жизнь, здоровье и имущество в ситуациях повышенного риска. Профессиональные телохранители обеспечивают безопасность при встречах, поездках и в повседневной жизни.</p>
          </li>
          <li class="accordion_item">
            <p class="accordion_item_title">Охрана объектов</p>
            <p class="accordion_item_text">Личная охрана помогает защитить жизнь, здоровье и имущество в ситуациях повышенного риска. Профессиональные телохранители обеспечивают безопасность при встречах, поездках и в повседневной жизни.</p>
          </li>
          <li class="accordion_item">
            <p class="accordion_item_title">Вооруженная охрана</p>
            <p class="accordion_item_text">Личная охрана помогает защитить жизнь, здоровье и имущество в ситуациях повышенного риска. Профессиональные телохранители обеспечивают безопасность при встречах, поездках и в повседневной жизни.</p>
          </li>
          <li class="accordion_item">
            <p class="accordion_item_title">Вооруженное сопровождение грузов</p>
            <p class="accordion_item_text">Личная охрана помогает защитить жизнь, здоровье и имущество в ситуациях повышенного риска. Профессиональные телохранители обеспечивают безопасность при встречах, поездках и в повседневной жизни.</p>
          </li>
          <li class="accordion_item">
            <p class="accordion_item_title">Сопровождение грузов по России</p>
            <p class="accordion_item_text">Личная охрана помогает защитить жизнь, здоровье и имущество в ситуациях повышенного риска. Профессиональные телохранители обеспечивают безопасность при встречах, поездках и в повседневной жизни.</p>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <div class="section_form">
    <div class="container">
      <div class="form_box">
        <div class="action_box">
          <p class="action_title">Не знаете, с чего начать?</p>
          <p class="action_text">Оставьте заявку, и мы подберем автомобиль под ваш бюджет, вкусы и технические требования.</p>
          <ul>
            <li>Найдем редкую комплектацию или цвет под заказ</li>
            <li>Предложим 3-5 выгодных вариантов с ценами под ключ</li>
            <li>Проверим юридическую чистоту и техническое состояние</li>
          </ul>
        </div>
        <div class="wpcf7 js" id="wpcf7-f6-o1" lang="ru-RU" dir="ltr" data-wpcf7-id="6">
          <form action="/o-kompanii/#wpcf7-f6-o1" method="post" class="wpcf7-form init" aria-label="Контактная форма" novalidate="novalidate" data-status="init">
            <p><span class="wpcf7-form-control-wrap" data-name="your-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" autocomplete="name" aria-required="true" aria-invalid="false" placeholder="Ваше имя" value="" type="text" name="your-name"></span></p>
            <p><span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" autocomplete="tel" aria-required="true" aria-invalid="false" placeholder="Номер телефона" value="" type="tel" name="your-email"></span></p>
            <p><span class="wpcf7-form-control-wrap" data-name="acceptance-999"><span class="wpcf7-form-control wpcf7-acceptance"><span class="wpcf7-list-item"><label><input type="checkbox" name="acceptance-999" value="1" aria-invalid="false"><span class="wpcf7-list-item-label">Нажимая на кнопку, вы даете <a href="/soglasie-na-obrabotku-personalnyh-dannyh/">согласие на обработку своих персональных данных</a> и соглашаетесь с <a href="/privacy-policy/">политикой конфиденциальности</a>.</span></label></span></span></span></p>
            <p><button type="submit" disabled="">Отправить<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"></path></svg></button></p>
          </form>
        </div>
      </div>
    </div>
  </div>
<?php }