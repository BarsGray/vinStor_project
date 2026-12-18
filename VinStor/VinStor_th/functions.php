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
        <?php endif; ?>
        <div class="main_bunner_cats">
          <a class="bunner_cat xit" href="#">ХИТЫ</a>
          <a class="bunner_cat eu" href="#">Европа</a>
          <a class="bunner_cat ch" href="#">Китай</a>
          <a class="bunner_cat kr" href="#">Корея</a>
        </div>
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
          <a href="tel:<?php echo $phone_main; ?>" class="contacts_link cont_phone">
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