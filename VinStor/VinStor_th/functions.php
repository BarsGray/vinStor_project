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
  $cat_pages = [177 => ['xit','ХИТЫ'],24 => ['eu','Европа'], 26 => ['ch','Китай'],21 => ['kr','Корея']];
  $cat_links = '';
  foreach($cat_pages as $k => $v) if ($link = get_permalink($k)) $cat_links .= "<a class=\"bunner_cat {$v[0]}\" href=\"{$link}\">{$v[1]}</a>";
  if ($cat_links): ?><div class="main_bunner_cats"><?php echo $cat_links; ?></div><?php endif; ?>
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



function show_carusel($tax_query = []) {
  $args = ['post_type' => 'cars','post_status' => 'publish','posts_per_page' => 10];
  if (!empty($tax_query)) $args['tax_query'] = [$tax_query];
  $tax_types_arr = [
    'hit'     => ['title' => SVG_FIRE.'Выбор покупателей','link' => get_permalink(177)],
    'evropa'  => ['title' => 'Автомобили из Европы','link' => get_permalink(24)],
    'kitaj'   => ['title' => 'Автомобили из Китая','link' => get_permalink(26)],
    'koreya'  => ['title' => 'Автомобили из Кореи','link' => get_permalink(21)],
    'default' => ['title' => 'Рекомендуем','link' => get_permalink(19)]
  ];
  $carusel_title = !empty($tax_query['terms']) ? $tax_types_arr[$tax_query['terms']]['title'] : $tax_types_arr['default']['title'];
  $carusel_link  = !empty($tax_query['terms']) ? $tax_types_arr[$tax_query['terms']]['link'] : $tax_types_arr['default']['link'];
  
  $query = new WP_Query($args);

  if ($query->have_posts()): 
    $hit = has_term('hit', 'cars_actions');
  ?>
    <div class="section_carusel">
      <div class="container">
        <div class="carusel_top_row">
          <p class="carusel_title"><?php echo $carusel_title; ?></p>
          <div class="carusel_nav_box">
            <div class="carusel_btn_left"><?php echo SVG_CARUSEL_ARR_LEFT; ?></div>
            <div class="carusel_btn_right"><?php echo SVG_CARUSEL_ARR_RIGHT; ?></div>
          </div>
          <a class="carusel_btn_more" href="<?php echo $carusel_link; ?>">Смотреть всё<?php echo SVG_ARROW_ALL; ?></a>
        </div>
        <div class="carusel swiper">
          <div class="carusel_wrapper swiper-wrapper">
            <?php while($query->have_posts()): $query->the_post();
              show_car_item('swiper-slide');
            endwhile; ?>
          </div>
          <div class="swiper-scrollbar"></div>
          <a class="carusel_mobile_btn_more main_btn" href="<?php echo $carusel_link; ?>">Смотреть всё<?php echo SVG_ARROW_ALL; ?></a>
        </div>
      </div>
    </div>
  <?php wp_reset_postdata();
endif; }
function show_car_item($mod = '') {
  $engines = get_car_param_tax('cars_engine');
  $hit = has_term('hit', 'cars_actions');
?>
  <div class="car_item <?php echo $mod; ?>">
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
      <?php if ($hit): ?>
        <div class="xit_mark"><?php echo SVG_FIRE; ?><span>ХИТ</span></div>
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
      $popular = '';
      if (is_page(26)) {$region = 'kitaj'; $cars_page = get_permalink(26);}
      elseif (is_page(24)) {$region = 'evropa'; $cars_page = get_permalink(24);}
      elseif (is_page(21)) {$region = 'koreya'; $cars_page = get_permalink(21);}
      elseif (is_page(177)) {$popular = 'hit'; $cars_page = get_permalink(177);}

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
      // Хиты
      if ($popular) $tax_query[] = ['taxonomy' => 'cars_actions', 'field' => 'slug', 'terms' => $popular,];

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