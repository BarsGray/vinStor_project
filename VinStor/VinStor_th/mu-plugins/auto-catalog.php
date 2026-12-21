<?php
/**
 * Plugin Name: Auto Catalog Specs
 * Description: Характеристики автомобилей в отдельной SQL-таблице.
 * Version: 1.0
 */
if (!defined('ABSPATH')) exit;

function auto_specs_table() {
  global $wpdb;
  return $wpdb->prefix . 'auto_specs';
}
function auto_specs_create_table() {
  global $wpdb;
  require_once ABSPATH . 'wp-admin/includes/upgrade.php';
  $table = auto_specs_table();
  $charset = $wpdb->get_charset_collate();

  $sql = "CREATE TABLE $table (
        post_id BIGINT UNSIGNED NOT NULL,
        price BIGINT UNSIGNED DEFAULT NULL,
        volume DECIMAL(5,2) DEFAULT NULL,
        year SMALLINT UNSIGNED DEFAULT NULL,
        mileage INT UNSIGNED DEFAULT NULL,
        recycling TINYINT(1) NOT NULL DEFAULT 0,
        PRIMARY KEY (post_id),
        KEY price_idx (price),
        KEY volume_idx (volume),
        KEY year_idx (year),
        KEY mileage_idx (mileage)
    ) $charset;";
  dbDelta($sql);
}

add_action('init', function () {
  if (get_option('auto_specs_db_version') !== '1.0') {
    auto_specs_create_table();
    global $wpdb;
    $table = auto_specs_table();
    $exists = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s',$wpdb->esc_like($table)));
    if ($exists === $table) update_option('auto_specs_db_version', '1.0');
  }
});

add_action('acf/init', function () {add_action('acf/save_post', 'auto_specs_acf_save', 20);});
// if (function_exists('get_field')) add_action('acf/save_post', 'auto_specs_acf_save', 20);

function auto_specs_acf_save($post_id) {
  if (!is_numeric($post_id)) return;
  $post_id = (int) $post_id;
  if (get_post_type($post_id) !== 'cars') return;
  if (!current_user_can('edit_post', $post_id)) return;

  global $wpdb;
  $table = auto_specs_table();

  // Получаем значения ACF
  $price = get_field('auto_price', $post_id);
  $volume = get_field('auto_volume', $post_id);
  $year = get_field('auto_year', $post_id);
  $mileage = get_field('auto_mileage', $post_id);
  $recycling = get_field('auto_recycling', $post_id);

  $price = ($price !== '' && $price !== null && is_numeric($price) && $price >= 0) ? (int) $price : null; // Цена
  $volume = ($volume !== '' && $volume !== null && is_numeric($volume) && $volume > 0 && $volume <= 20) ? (float) $volume : null; // Объём двигателя
  $year = ($year !== '' && $year !== null && is_numeric($year) && $year >= 1900 && $year <= 2100) ? (int) $year : null; // Год
  $mileage = ($mileage !== '' && $mileage !== null && is_numeric($mileage) && $mileage >= 0) ? (int) $mileage : null; // Пробег
  $recycling = in_array($recycling, [true, 1, '1'], true) ? 1 : 0; // Утильсбор

  // Если все поля пустые — удаляем запись
  if ($price === null && $volume === null && $year === null && $mileage === null && $recycling === 0) {
    $wpdb->delete( $table, ['post_id' => $post_id], ['%d'] );
    return;
  }
  // Записываем или обновляем
  $result = $wpdb->replace(
    $table,
    [
      'post_id' => $post_id,
      'price' => $price,
      'volume' => $volume,
      'year' => $year,
      'mileage' => $mileage,
      'recycling' => $recycling
    ],
    ['%d', '%d', '%f', '%d', '%d', '%d']
  );
  // Проверяем результат
  if ($result === false) {
    error_log('Auto Specs SQL Error: ' . $wpdb->last_error);
  }
}

add_action('before_delete_post', function ($post_id) {
  if (get_post_type($post_id) !== 'cars') return;
  global $wpdb;
  $wpdb->delete(auto_specs_table(),['post_id' => $post_id],['%d']);
});


// // Удалить таблицу
// add_action('init', function() {
//     global $wpdb;
//     $table = $wpdb->prefix . 'auto_specs';
//     $wpdb->query("DROP TABLE IF EXISTS `$table`");
//     delete_option('auto_specs_db_version');
// }, 1);



add_action('init', function () {
  $taxonomies = [
    'cars_brand'        => 'Марки и модели',
    'cars_engine'       => 'Двигатели',
    'cars_body'         => 'Кузова',
    'cars_transmission' => 'Коробки передач',
    'cars_condition'    => 'Состояние',
  ];

  foreach ($taxonomies as $taxonomy => $label) {

    register_taxonomy($taxonomy, ['cars'], [
      'labels' => [
        'name'          => $label,
        'singular_name' => $label,
        'menu_name'     => $label,
      ],
      'public'            => true,
      'hierarchical'      => false,
      'show_ui'           => true,
      'show_admin_column' => true,
      'show_in_rest'      => true,
      'rewrite'           => false,
    ]);
  }

}, 20);


add_action('init', function () {

  $taxonomies = [
    'cars_brand'        => 'Марки и модели',
    'cars_engine'       => 'Двигатели',
    'cars_body'         => 'Кузова',
    'cars_transmission' => 'Коробки передач',
    'cars_condition'    => 'Состояние',
  ];

  foreach ($taxonomies as $taxonomy => $label) {

    register_taxonomy($taxonomy, ['cars'], [
      'labels' => [
        'name'          => $label,
        'singular_name' => $label,
        'menu_name'     => $label,
      ],
      'public'            => true,
      'hierarchical'      => ($taxonomy === 'cars_brand'),
      'show_ui'           => true,
      'show_admin_column' => true,
      'show_in_rest'      => true,
      'rewrite'           => false,
    ]);
  }

}, 20);







add_action('pre_get_posts', 'auto_catalog_filter');

function auto_catalog_filter($query) {
    if (is_admin() || !$query->is_main_query()) {return;}
    if (!$query->is_post_type_archive('cars')) {return;}

    // Фильтр категорий
    $categories = [];

    if (!empty($_GET['category'])) {

      $categories = array_filter(
        array_map( 'absint', (array) wp_unslash($_GET['category']))
      );
    }

    if ($categories) {
      $query->set('tax_query', [
        [
          'taxonomy' => 'cars_category',
          'field'    => 'term_id',
          'terms'    => $categories,
          'operator' => 'AND',
        ]
      ]);
    }

    // Числовые параметры передаём SQL-фильтру
    $numeric_filters = [
      'price_min', 'price_max',
      'volume_min', 'volume_max',
      'year_min', 'year_max',
      'mileage_min', 'mileage_max',
      'recycling'
    ];

    $has_numeric_filter = false;

    foreach ($numeric_filters as $filter) {
      if (isset($_GET[$filter]) && $_GET[$filter] !== '') {
        $has_numeric_filter = true;
        break;
      }
    }

    if ($has_numeric_filter) { add_filter( 'posts_clauses', 'auto_catalog_sql_filter', 10, 2 ); }
}


function auto_catalog_sql_filter($clauses, $query) {
  if (!$query->is_main_query() || !$query->is_post_type_archive('cars')) { return $clauses;}

  global $wpdb;

  $table = auto_specs_table();

  $filters = [
    'price_min'   => ['price', '>=', '%d'],
    'price_max'   => ['price', '<=', '%d'],
    'volume_min'  => ['volume', '>=', '%f'],
    'volume_max'  => ['volume', '<=', '%f'],
    'year_min'    => ['year', '>=', '%d'],
    'year_max'    => ['year', '<=', '%d'],
    'mileage_min' => ['mileage', '>=', '%d'],
    'mileage_max' => ['mileage', '<=', '%d'],
  ];

  $conditions = [];

  foreach ($filters as $param => $config) {
    if (!isset($_GET[$param])) {continue;}
    $value = sanitize_text_field(wp_unslash($_GET[$param]));
    if ($value === '' || !is_numeric($value)) {continue;}
    [$column, $operator, $format] = $config;
    $conditions[] = $wpdb->prepare("specs.$column $operator $format",$value);
  }

  if (isset($_GET['recycling']) &&
    $_GET['recycling'] === '1') {
    $conditions[] = 'specs.recycling = 1';
  }

  if (!$conditions) return $clauses;

  $clauses['join'] .= " INNER JOIN $table AS specs ON specs.post_id = {$wpdb->posts}.ID ";
  $clauses['where'] .= ' AND ' . implode(' AND ', $conditions);
  return $clauses;
}


