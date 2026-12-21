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

if (function_exists('get_field')) add_action('acf/save_post', 'auto_specs_acf_save', 20);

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











