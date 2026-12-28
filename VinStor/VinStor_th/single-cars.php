<?php get_header(); ?>

  <div class="section_title"><div class="container"><p class="main_title"><?php the_title(); ?></p></div></div>
  <div class="section_product">
    <div class="container">
      <div class="product_template">
        <div class="product_gallery">
          <div class="product_main_slider swiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide"><a href="img/product_gallery/0.jpg"><img src="img/product_gallery/0.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/1.jpg"><img src="img/product_gallery/1.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/2.jpg"><img src="img/product_gallery/2.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/3.jpg"><img src="img/product_gallery/3.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/4.jpg"><img src="img/product_gallery/4.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/1.jpg"><img src="img/product_gallery/1.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/2.jpg"><img src="img/product_gallery/2.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/3.jpg"><img src="img/product_gallery/3.jpg"></a></div>
              <div class="swiper-slide"><a href="img/product_gallery/4.jpg"><img src="img/product_gallery/4.jpg"></a></div>
            </div>
          </div>
          <div class="product_main_pagination"></div>
          <div class="product_thumb_slider swiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide"><img src="img/product_gallery/0.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/1.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/2.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/3.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/4.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/1.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/2.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/3.jpg"></div>
              <div class="swiper-slide"><img src="img/product_gallery/4.jpg"></div>
            </div>
          </div>
        </div>
        <div class="prod_main_box">
          <?php if ($price = get_field('price')): ?>
            <p class="prod_main_price"><?php echo number_format((int) $price, 0, '', ' '); ?> ₽</p>
          <?php endif; ?>
          <div class="prod_main_callback_box">
            <a class="prod_main_callback_btn" href="#">Оставить заявку<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"></path></svg></a>
            <?php if ($tg = get_field('tg',58)): ?>
              <a class="prod_main_tg_btn" href="<?php echo $tg; ?>"><span>Написать в </span>Telegram<?php echo SVG_TG; ?></a>
            <?php endif; ?>
          </div>
          <div class="prod_main_params_box">
            <?php if ($equipment = get_field('equipment')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Комплектация</span>
                <span class="prod_main_param_param"><?php echo $equipment; ?></span>
              </p>
            <?php endif;

              $engin_params = [];
              if ($volume = get_field('volume')) $engin_params[] = $volume.' л';
              if ($power = get_field('power')) $engin_params[] = $power.' л.c.';
              $engines = get_car_param_tax('cars_engine');
              if ($engines) $engin_params[] = $engines;

            if (!empty($engin_params)): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Двигатель</span>
                <span class="prod_main_param_param"><?php echo implode(', ',$engin_params) ?></span>
              </p>
            <?php endif;
            $transmission = get_car_param_tax('cars_transmission');
            if ($transmission): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Коробка</span>
                <span class="prod_main_param_param"><?php echo $transmission; ?></span>
              </p>
            <?php endif;
            if ($yaer = get_field('yaer')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Год выпуска</span>
                <span class="prod_main_param_param"><?php echo $yaer; ?></span>
              </p>
            <?php endif;
            if ($mileage = get_field('mileage')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Пробег</span>
                <span class="prod_main_param_param"><?php echo number_format((int) $mileage, 0, '', ' '); ?> км</span>
              </p>
            <?php endif;
            if ($gear = get_field('gear')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Привод</span>
                <span class="prod_main_param_param"><?php echo $gear; ?></span>
              </p>
            <?php endif;
            $body = get_car_param_tax('cars_body');
            if ($body): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Кузов</span>
                <span class="prod_main_param_param"><?php echo $body; ?></span>
              </p>
            <?php endif;
            if ($color = get_field('color')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Цвет</span>
                <span class="prod_main_param_param"><?php echo $color ?></span>
              </p>
            <?php endif;
            if ($account = get_field('account')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">Налог</span>
                <span class="prod_main_param_param"><?php echo $account; ?></span>
              </p>
            <?php endif;
            if ($pts = get_field('pts')): ?>
              <p class="prod_main_param">
                <span class="prod_main_param_name">ПТС</span>
                <span class="prod_main_param_param"><?php echo $pts; ?></span>
              </p>
            <?php endif; ?>
          </div>
        </div>
        <div class="prod_params_box">
          <div class="prod_params">
            <p class="prod_params_title comfort">Комфорт</p>
            <ul class="prod_params_list">
              <li class="prod_params_list_item">Климат-контроль многозонный</li>
              <li class="prod_params_list_item">Круиз-контроль</li>
              <li class="prod_params_list_item">Парктроник задний</li>
              <li class="prod_params_list_item">Камера задняя</li>
              <li class="prod_params_list_item">Электрорегулировка руля</li>
              <li class="prod_params_list_item">Доступ без ключа</li>
            </ul>
          </div>
          <div class="prod_params">
            <p class="prod_params_title safety">Безопасность</p>
            <ul class="prod_params_list">
              <li class="prod_params_list_item">Подушка безопасности водителя</li>
              <li class="prod_params_list_item">Подушка безопасности пассажира</li>
              <li class="prod_params_list_item">Боковые подушки</li>
              <li class="prod_params_list_item">Антипробуксовочная система (ASR)</li>
              <li class="prod_params_list_item">Антиблокировочная система (ABS)</li>
              <li class="prod_params_list_item">Система стабилизации (ESP)</li>
            </ul>
          </div>
          <div class="prod_params">
            <p class="prod_params_title salon">Салон</p>
            <ul class="prod_params_list">
              <li class="prod_params_list_item">Кожа (материал салона)</li>
              <li class="prod_params_list_item">Электрорегулировка сидений</li>
              <li class="prod_params_list_item">Подогрев передних сидений</li>
              <li class="prod_params_list_item">Память сиденья водителя</li>
              <li class="prod_params_list_item">Панорамная крыша</li>
              <li class="prod_params_list_item">Светодиодные фары</li>
            </ul>
          </div>
          <div class="prod_params">
            <p class="prod_params_title equipment">Оснащение</p>
            <ul class="prod_params_list">
              <li class="prod_params_list_item">Датчик дождя</li>
              <li class="prod_params_list_item">Датчик света</li>
              <li class="prod_params_list_item">Подогрев передних сидений</li>
              <li class="prod_params_list_item">Электрообогрев боковых зеркал</li>
              <li class="prod_params_list_item">Центральный замок</li>
              <li class="prod_params_list_item">Иммобилайзер</li>
            </ul>
          </div>
        </div>
        <div class="prod_desc_box">
          <ul class="prod_desc_nav">
            <li class="prod_desc_nav_item active" data-id="prod_desc-1">Обзор</li>
            <li class="prod_desc_nav_item" data-id="prod_desc-2">Другие характеристики</li>
          </ul>
          <div class="prod_desc_content">
            <p id="prod_desc-1" class="prod_desc_inner active">
              Перед вами не просто очередная «пятерка» BMW, а специальная версия с удлиненной колесной базой (кузов G38), которая
              создавалась специально для рынка Китая. Такая компоновка дарит задним пассажирам невероятный запас пространства —
              уровень, близкий к представительскому классу. При этом за рулем автомобиль остается настоящим BMW: точным, динамичным и
              собранным.
            </p>
            <p id="prod_desc-2" class="prod_desc_inner">
              Технические характеристики и динамика.<br>Под капотом установлен проверенный временем 2.0-литровый турбомотор (B48)
              мощностью 249 л.с. В паре с ним работает легендарный 8-ступенчатый автомат ZF и фирменный полный привод xDrive.
              Автомобиль уверенно чувствует себя как на трассе, так и в городе, обеспечивая плавную и быструю тягу. Расход топлива в
              смешанном цикле остается в разумных пределах для такого класса — около 8-9 литров на 100 км.
            </p>
          </div>
        </div>
        <div class="buy_on">
          <div class="buy_on_content">
            <p class="buy_on_title">Купите авто в кредит</p>
            <p class="buy_on_text">Оформим автокредит. Все расчеты подберем индивидуально под ваш бюджет.</p>
            <ul class="buy_on_list">
              <li class="buy_on_list_item">Гибкие условия: от минимального взноса до 0%.</li>
              <li class="buy_on_list_item">Подберем комфортный ежемесячный платеж.</li>
              <li class="buy_on_list_item">Одобрение банков-партнеров за пару минут.</li>
            </ul>
          </div>
          <div class="buy_on_img">
            
          </div>
        </div>
      </div>
    </div>
  </div>

<?php get_footer();