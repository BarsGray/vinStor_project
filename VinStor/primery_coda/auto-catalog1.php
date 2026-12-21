<?php
/**
 * Plugin Name: Auto Catalog Specs
 * Description: Характеристики автомобилей в отдельной SQL-таблице.
 * Version: 1.0
 */
if (!defined('ABSPATH')) {exit;}

// Название таблицы
function auto_specs_table() {
  global $wpdb;
  return $wpdb->prefix . 'auto_specs';
}
// Создание таблицы при активации плагина
function auto_specs_activate() {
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

add_action('init', function() {
  global $wpdb;
  $version = '1.0';
  $table = auto_specs_table();
  if (get_option('auto_specs_db_version') !== $version) {
    auto_specs_activate();
    $exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s",$wpdb->esc_like($table)));
    if ($exists === $table) update_option('auto_specs_db_version', $version);
  }
});
// register_activation_hook(__FILE__, 'auto_specs_activate');

// Добавляем блок характеристик в админку
function auto_specs_add_metabox() {
  add_meta_box('auto_specs_box','Характеристики автомобиля','auto_specs_metabox_html','cars','normal','high');
}
add_action('add_meta_boxes', 'auto_specs_add_metabox');

// Вывод полей
function auto_specs_metabox_html($post) {
  global $wpdb;

  $table = auto_specs_table();

  $data = $wpdb->get_row( $wpdb->prepare("SELECT * FROM $table WHERE post_id = %d", $post->ID) );

  wp_nonce_field('auto_specs_save','auto_specs_nonce');

  $price = $data->price ?? '';
  $volume = $data->volume ?? '';
  $year = $data->year ?? '';
  $mileage = $data->mileage ?? '';
  $recycling = $data->recycling ?? 0;
  ?>
  <p>
    <label>Цена, ₽</label><br>
    <input type="number" name="auto_price" value="<?php echo esc_attr($price); ?>" min="0" style="width:100%">
  </p>
  <p>
    <label>Объём двигателя, л</label><br>
    <input type="number" name="auto_volume" value="<?php echo esc_attr($volume); ?>" min="0" step="0.01" style="width:100%">
  </p>
  <p>
    <label>Год выпуска</label><br>
    <input type="number" name="auto_year" value="<?php echo esc_attr($year); ?>" min="1900" max="2100" style="width:100%">
  </p>
  <p>
    <label>Пробег, км</label><br>
    <input type="number" name="auto_mileage" value="<?php echo esc_attr($mileage); ?>" min="0" style="width:100%">
  </p>
  <p>
    <label>
      <input type="checkbox" name="auto_recycling" value="1" <?php checked($recycling, 1); ?>>
      Льготный утильсбор
    </label>
  </p>
<?php }

// Сохранение характеристик

function auto_specs_save($post_id) {

  global $wpdb;

  // Проверяем nonce
  if (!isset($_POST['auto_specs_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['auto_specs_nonce'])),'auto_specs_save')) return;

  // Защита от автосохранения
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

  if (wp_is_post_revision($post_id)) return;

  if (!current_user_can('edit_post', $post_id)) return;

  if (get_post_type($post_id) !== 'cars') return;

  // Проверяем, что поля действительно отправлены
  if ( !isset($_POST['auto_price']) || !isset($_POST['auto_volume']) || !isset($_POST['auto_year']) || !isset($_POST['auto_mileage'])) return;

  // Получаем значения
  $price = preg_replace('/\D/', '', wp_unslash($_POST['auto_price']));

  $volume = str_replace( ',', '.', sanitize_text_field(wp_unslash($_POST['auto_volume'])));

  $year = preg_replace('/\D/', '', wp_unslash($_POST['auto_year']));

  $mileage = preg_replace('/\D/', '', wp_unslash($_POST['auto_mileage']));

  $recycling = isset($_POST['auto_recycling']) ? 1 : 0;

  // Проверка значений
  if ($volume === '' || !is_numeric($volume) ||
    (float)$volume <= 0 || (float)$volume > 20) {
    $volume = '';
  }

  if ($year !== '' && ((int)$year < 1900 || (int)$year > 2100)) $year = '';

  $table = auto_specs_table();

  // Удаляем запись, если все характеристики пустые
  if ( $price === '' && $volume === '' && $year === '' && $mileage === '' && !$recycling ) {
    $wpdb->delete($table,array('post_id' => $post_id),array('%d'));
    return;
  }

  // Сохраняем или обновляем
  $wpdb->query(
    $wpdb->prepare(
      "INSERT INTO $table
      (post_id, price, volume, year, mileage, recycling)
      VALUES (%d, NULLIF(%s, ''), NULLIF(%s, ''), NULLIF(%s, ''), NULLIF(%s, ''), %d)
      ON DUPLICATE KEY UPDATE
      price = VALUES(price),
      volume = VALUES(volume),
      year = VALUES(year),
      mileage = VALUES(mileage),
      recycling = VALUES(recycling)",
      $post_id,
      $price,
      $volume,
      $year,
      $mileage,
      $recycling
    )
  );
}

add_action('save_post_cars', 'auto_specs_save');

add_action('before_delete_post', function($post_id) {
  if (get_post_type($post_id) !== 'cars') return;
  global $wpdb;
  $wpdb->delete(auto_specs_table(),array('post_id' => $post_id),array('%d'));
});


// // Удалить таблицу
// add_action('init', function() {
//     global $wpdb;

//     $table = $wpdb->prefix . 'auto_specs';

//     $wpdb->query("DROP TABLE IF EXISTS `$table`");

//     delete_option('auto_specs_db_version');

// }, 1);











add_action('acf/save_post', 'auto_specs_acf_save', 20);

function auto_specs_acf_save($post_id) {

    if (!is_numeric($post_id)) {
        return;
    }

    $post_id = (int) $post_id;

    if (get_post_type($post_id) !== 'cars') {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    global $wpdb;

    $table = auto_specs_table();

    $price = get_field('auto_price', $post_id);
    $volume = get_field('auto_volume', $post_id);
    $year = get_field('auto_year', $post_id);
    $mileage = get_field('auto_mileage', $post_id);
    $recycling = get_field('auto_recycling', $post_id);

    $price = ($price !== '' && is_numeric($price) && $price >= 0)
        ? (int) $price : null;

    $volume = ($volume !== '' && is_numeric($volume)
        && $volume > 0 && $volume <= 20)
        ? (float) $volume : null;

    $year = ($year !== '' && is_numeric($year)
        && $year >= 1900 && $year <= 2100)
        ? (int) $year : null;

    $mileage = ($mileage !== '' && is_numeric($mileage)
        && $mileage >= 0)
        ? (int) $mileage : null;

    $recycling = ($recycling === true || $recycling === 1 || $recycling === '1') ? 1 : 0;

    if (
        $price === null &&
        $volume === null &&
        $year === null &&
        $mileage === null &&
        !$recycling
    ) {
        $wpdb->delete(
            $table,
            array('post_id' => $post_id),
            array('%d')
        );

        return;
    }

    $wpdb->replace(
        $table,
        array(
            'post_id' => $post_id,
            'price' => $price,
            'volume' => $volume,
            'year' => $year,
            'mileage' => $mileage,
            'recycling' => $recycling
        ),
        array('%d', '%d', '%f', '%d', '%d', '%d')
    );
}
