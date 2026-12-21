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
<?php wp_reset_postdata(); endif; }




function show_catalog() { ?>
  <div class="section_title"><div class="container"><p class="main_title">Продажа автомобилей</p></div></div>

        



  <?php
    echo '<pre>';
    print_r($_GET);
    echo '</pre>';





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
  $marka = cars_get_filter_value('marka');
  $model = cars_get_filter_value('model');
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


// ==============================================

  
  
  $tax_query = ['relation' => 'AND'];

// Марка и модель
// Если выбрана модель, фильтруем по модели.
// Если выбрана только марка, учитываем её дочерние модели.

if ($model) {
    $tax_query[] = [
        'taxonomy' => 'cars_marka_model',
        'field'    => 'name',
        'terms'    => $model,
    ];
} elseif ($marka) {
    $tax_query[] = [
        'taxonomy'         => 'cars_marka_model',
        'field'            => 'name',
        'terms'            => $marka,
        'include_children' => true,
    ];
}

// Двигатель
if ($engine) {
    $tax_query[] = [
        'taxonomy' => 'cars_engine',
        'field'    => 'name',
        'terms'    => $engine,
        'operator' => 'IN',
    ];
}

// Коробка передач
if ($transmission) {
    $tax_query[] = [
        'taxonomy' => 'cars_transmission',
        'field'    => 'name',
        'terms'    => $transmission,
        'operator' => 'IN',
    ];
}

// Кузов
if ($body) {
    $tax_query[] = [
        'taxonomy' => 'cars_body',
        'field'    => 'name',
        'terms'    => $body,
        'operator' => 'IN',
    ];
}

// Состояние
if ($condition !== 'all') {
    $tax_query[] = [
        'taxonomy' => 'cars_condition',
        'field'    => 'slug',
        'terms'    => $condition,
    ];
}
  





// ==============================================



function cars_add_numeric_filter(&$meta_query, $key, $min, $max) {

    $min = ($min !== '' && is_numeric($min)) ? (float) $min : '';
    $max = ($max !== '' && is_numeric($max)) ? (float) $max : '';

    if ($min !== '' && $max !== '') {

        $meta_query[] = [
            'key'     => $key,
            'value'   => [$min, $max],
            'type'    => 'NUMERIC',
            'compare' => 'BETWEEN',
        ];

    } elseif ($min !== '') {

        $meta_query[] = [
            'key'     => $key,
            'value'   => $min,
            'type'    => 'NUMERIC',
            'compare' => '>=',
        ];

    } elseif ($max !== '') {

        $meta_query[] = [
            'key'     => $key,
            'value'   => $max,
            'type'    => 'NUMERIC',
            'compare' => '<=',
        ];
    }
}

$meta_query = ['relation' => 'AND'];

cars_add_numeric_filter($meta_query, 'volume', $volume_min, $volume_max);

cars_add_numeric_filter($meta_query, 'price', $price_min, $price_max);

cars_add_numeric_filter($meta_query, 'year', $year_min, $year_max);

cars_add_numeric_filter($meta_query, 'mileage', $mileage_min, $mileage_max);


// ==============================================



$args = [
    'post_type'      => 'cars',
    'post_status'    => 'publish',
    'posts_per_page' => 12,
    'paged'          => max(1, get_query_var('paged')),
    'orderby'        => 'date',
    'order'          => 'DESC',
];

// Таксономии
if (count($tax_query) > 1) {
    $args['tax_query'] = $tax_query;
}

// Метаполя
if (count($meta_query) > 1) {
    $args['meta_query'] = $meta_query;
}

$cars_query = new WP_Query($args);


// ==============================================


if ($cars_query->have_posts()) :

    while ($cars_query->have_posts()) :
        $cars_query->the_post();

        ?>

        <div class="car_card">
            <h2><?php the_title(); ?></h2>

            <?php the_post_thumbnail(); ?>

        </div>

        <?php

    endwhile;

    // Пагинация
    echo paginate_links([
        'total'     => $cars_query->max_num_pages,
        'current'   => max(1, get_query_var('paged')),
        'add_args'  => $_GET,
    ]);

else :

    echo '<p>Автомобили не найдены.</p>';

endif;

wp_reset_postdata();



  ?>

  <div class="section_catalog">
    <div class="container">
      <div class="catalog_template">
        <div class="catalog_filter">
          <form class="filter_on_catalog" method='get' action="/vse-avtomobili/">

            <div class="filter_cat_top">
              <div class="condition">
                <input type="radio" name="condition" value="all" id="all" checked>
                <label class="condition_check" for="all">Все</label>
                <input type="radio" name="condition" value="new" id="new">
                <label class="condition_check" for="new">Новая</label>
                <input type="radio" name="condition" value="used" id="used">
                <label class="condition_check" for="used">С пробегом</label>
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
                  <input type="checkbox" name="condition" value="1">
                  <span class="recycling_text">
                    <span class="recycling_top">Льготный утильсбор</span>
                    <span class="recycling_bot">авто до 160 л.с.</span>
                  </span>
                </label>
              </div>
              <div class="multi_select_elem">
                <div class="multi_select_input"><span class="select_input_name">Марка</span><input class="select_input_field" type="text"></div>
                <div class="multi_select_list_wrap">
                  <div class="multi_select_list_head">
                    <div class="multi_select_list_close"></div>
                    <p class="multi_select_list_title">Марка</p>
                    <div class="multi_select_list_clear">Сбросить</div>
                    <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                  </div>
                  <ul class="multi_select_list">
                    <li class="select_input_clear">Сбросить</li>
                    <li class="multi_select_option" data-value="Mercedes-Benz">Mercedes-Benz</li>
                    <li class="multi_select_option" data-value="Mercedes-Benq">Mercedes-Benq</li>
                    <li class="multi_select_option" data-value="Mercedes-Benw">Mercedes-Benw</li>
                    <li class="multi_select_option" data-value="BMW">BMW</li>
                    <li class="multi_select_option" data-value="Audi">Audi</li>
                    <li class="multi_select_option" data-value="Porsche">Porsche</li>
                    <li class="multi_select_option" data-value="Dongfeng">Dongfeng</li>
                  </ul>
                </div>
                <input type="hidden" name="marka">
              </div>
              <div class="multi_select_elem">
                <div class="multi_select_input"><span class="select_input_name">Модель</span><input class="select_input_field" type="text"></div>
                <div class="multi_select_list_wrap">
                  <div class="multi_select_list_head">
                    <div class="multi_select_list_close"></div>
                    <p class="multi_select_list_title">Модель</p>
                    <div class="multi_select_list_clear">Сбросить</div>
                    <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                  </div>
                  <ul class="multi_select_list">
                    <li class="select_input_clear">Сбросить</li>
                    <li class="multi_select_option" data-value="C-Class">C-Class</li>
                    <li class="multi_select_option" data-value="E-Class">E-Class</li>
                    <li class="multi_select_option" data-value="GLA-Class">GLA-Class</li>
                    <li class="multi_select_option" data-value="GLE-Class">GLE-Class</li>
                    <li class="multi_select_option" data-value="S-Class">S-Class</li>
                  </ul>
                </div>
                <input type="hidden" name="model">
              </div>
              <div class="multi_select_elem">
                <div class="multi_select_input"><span class="select_input_name">Двигатель</span><input class="select_input_field" type="text"></div>
                <div class="multi_select_list_wrap">
                  <div class="multi_select_list_head">
                    <div class="multi_select_list_close"></div>
                    <p class="multi_select_list_title">Двигатель</p>
                    <div class="multi_select_list_clear">Сбросить</div>
                    <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                  </div>
                  <ul class="multi_select_list">
                    <li class="select_input_clear">Сбросить</li>
                    <li class="multi_select_option" data-value="Бензин">Бензин</li>
                    <li class="multi_select_option" data-value="Дизель">Дизель</li>
                    <li class="multi_select_option" data-value="Электро">Электро</li>
                    <li class="multi_select_option" data-value="Гибрид">Гибрид</li>
                  </ul>
                </div>
                <input type="hidden" name="engine">
              </div>
              <div class="multi_select_elem_grup">
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input"><span class="select_input_name">Объём от, л</span><input class="select_input_field input_val volume" type="text"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="volume_min">
                </div>
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input"><span class="select_input_name">до</span><input class="select_input_field input_val volume" type="text"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="volume_max">
                </div>
              </div>
              <div class="multi_select_elem_grup">
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input"><span class="select_input_name">Цена от, ₽</span><input class="select_input_field input_val price" type="text"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="price_min">
                </div>
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input"><span class="select_input_name">до</span><input class="select_input_field input_val price" type="text"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="price_max">
                </div>
              </div>
              <div class="multi_select_elem_wrap">
                <div class="multi_select_elem">
                  <div class="multi_select_input"><span class="select_input_name">Кузов</span><input class="select_input_field" type="text"></div>
                  <div class="multi_select_list_wrap">
                    <div class="multi_select_list_head">
                      <div class="multi_select_list_close"></div>
                      <p class="multi_select_list_title">Кузов</p>
                      <div class="multi_select_list_clear">Сбросить</div>
                      <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                    </div>
                    <ul class="multi_select_list">
                      <li class="select_input_clear">Сбросить</li>
                      <li class="multi_select_option" data-value="Бензин">Бензин</li>
                      <li class="multi_select_option" data-value="Дизель">Дизель</li>
                      <li class="multi_select_option" data-value="Электро">Электро</li>
                      <li class="multi_select_option" data-value="Гибрид">Гибрид</li>
                    </ul>
                  </div>
                  <input type="hidden" name="body">
                </div>
                <div class="multi_select_elem">
                  <div class="multi_select_input"><span class="select_input_name">Коробка</span><input class="select_input_field" type="text"></div>
                  <div class="multi_select_list_wrap">
                    <div class="multi_select_list_head">
                      <div class="multi_select_list_close"></div>
                      <p class="multi_select_list_title">Коробка</p>
                      <div class="multi_select_list_clear">Сбросить</div>
                      <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                    </div>
                    <ul class="multi_select_list">
                      <li class="select_input_clear">Сбросить</li>
                      <li class="multi_select_option" data-value="Автомат">Автомат</li>
                      <li class="multi_select_option" data-value="Механика">Механика</li>
                      <li class="multi_select_option" data-value="Вариатор">Вариатор</li>
                    </ul>
                  </div>
                  <input type="hidden" name="transmission">
                </div>
              </div>
              <div class="multi_select_elem_grup">
                <div class="multi_select_elem year">
                  <div class="multi_select_input"><span class="select_input_name">Год <span>выпуска</span> от</span><input class="select_input_field" type="text"></div>
                  <div class="multi_select_list_wrap">
                    <div class="multi_select_list_head">
                      <div class="multi_select_list_close"></div>
                      <p class="multi_select_list_title">Год от</p>
                      <div class="multi_select_list_clear">Сбросить</div>
                      <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                    </div>
                    <ul class="multi_select_list">
                      <li class="select_input_clear">Сбросить</li>
                      <li class="multi_select_option" data-value="2011">2011</li>
                      <li class="multi_select_option" data-value="2012">2012</li>
                      <li class="multi_select_option" data-value="2013">2013</li>
                      <li class="multi_select_option" data-value="2014">2014</li>
                      <li class="multi_select_option" data-value="2015">2015</li>
                      <li class="multi_select_option" data-value="2016">2016</li>
                      <li class="multi_select_option" data-value="2017">2017</li>
                      <li class="multi_select_option" data-value="2018">2018</li>
                    </ul>
                  </div>
                  <input type="hidden" name="year_min">
                </div>
                <div class="multi_select_elem year">
                  <div class="multi_select_input"><span class="select_input_name">до</span><input class="select_input_field" type="text"></div>
                  <div class="multi_select_list_wrap">
                    <div class="multi_select_list_head">
                      <div class="multi_select_list_close"></div>
                      <p class="multi_select_list_title">Год до</p>
                      <div class="multi_select_list_clear">Сбросить</div>
                      <div class="input_field_mob_wrap"><input class="select_input_field_mob" placeholder="Поиск" type="text"></div>
                    </div>
                    <ul class="multi_select_list">
                      <li class="select_input_clear">Сбросить</li>
                      <li class="multi_select_option" data-value="2011">2011</li>
                      <li class="multi_select_option" data-value="2012">2012</li>
                      <li class="multi_select_option" data-value="2013">2013</li>
                      <li class="multi_select_option" data-value="2014">2014</li>
                      <li class="multi_select_option" data-value="2015">2015</li>
                      <li class="multi_select_option" data-value="2016">2016</li>
                      <li class="multi_select_option" data-value="2017">2017</li>
                      <li class="multi_select_option" data-value="2018">2018</li>
                    </ul>
                  </div>
                  <input type="hidden" name="year_max">
                </div>
              </div>
              <div class="multi_select_elem_grup">
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input"><span class="select_input_name">Пробег от, км</span><input class="select_input_field input_val mileage" inputmode="numeric" type="text"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="mileage_min">
                </div>
                <div class="multi_select_elem text_input">
                  <div class="multi_select_input"><span class="select_input_name">до</span><input class="select_input_field input_val mileage" inputmode="numeric" type="text"><span class="select_input_clear"></span></div>
                  <input type="hidden" name="mileage_max">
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
            <div class="treidin_slide swiper-slide" style="background-image: url('<?php echo bloginfo('template_url'); ?>/treidin.png');">
              <a class="treidin_slide_link">
                <p class="treidin_title">Трейд-ин-1</p>
                <p class="treidin_text">Оценим ваше авто за 15 минут</p>
              </a>
            </div>
            <div class="treidin_slide swiper-slide" style="background-image: url('<?php echo bloginfo('template_url'); ?>/treidin.png');">
              <a class="treidin_slide_link">
                <p class="treidin_title">Трейд-ин-2</p>
                <p class="treidin_text">Оценим ваше авто за 15 минут</p>
              </a>
            </div>
          </div>
          <div class="treidin_pagination"></div>
        </div>
        
        <div class="catalog_cars">
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
          <div class="car_item">
            <a class="car_item_link" href="#">
              <div class="car_item_foto"><img src="<?php echo bloginfo('template_url'); ?>/img/carusel_avto/img(1).jpg" alt=""></div>
              <p class="car_item_title">Changan Qiyuan A06</p>
              <p class="car_item_desc">Гибрид, комплектация Laser Ultra+</p>
              <div class="car_item_specs">
                <div class="car_item_spec year">2026</div>
                <div class="car_item_spec mileage">45 000</div>
                <div class="car_item_spec engin">Бензин</div>
              </div>
              <div class="car_item_price">2 750 000 ₽</div>
            </a>
          </div>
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