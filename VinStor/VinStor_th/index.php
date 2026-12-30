<?php /* Template Name: Главная */ get_header(); ?>
  <div class="section_filter_on_main">
    <div class="container">
      <form class="filter_on_main" method="get" action="<?php the_permalink(19); ?>">
        <?php create_filter_cat_field(['taxonomy' => 'cars_marka_model','name_input' => 'marka','mod_class' => 'marka','name_field' => 'Марка']); ?>
        <?php create_filter_cat_field(['taxonomy' => 'cars_marka_model','name_input' => 'model','mod_class' => 'model','name_field' => 'Модель']); ?>
        <?php create_filter_cat_field(['taxonomy' => 'cars_engine','name_input' => 'engine','name_field' => 'Двигатель']); ?>
        <button class="select_button">Показать авто<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10 10L14 14M6.66667 11.3333C4.08934 11.3333 2 9.244 2 6.66667C2 4.08934 4.08934 2 6.66667 2C9.244 2 11.3333 4.08934 11.3333 6.66667C11.3333 9.244 9.244 11.3333 6.66667 11.3333Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/></svg></button>
      </form>
    </div>
  </div>
<?php
  show_carusel(['taxonomy' => 'cars_actions','field' => 'slug','terms' => 'hit']);
  show_carusel(['taxonomy' => 'cars_region','field' => 'slug','terms' => 'evropa']);
?>
  <div class="tg_preview_blok">
    <div class="container">
      <div class="tg_preview_inner">
        <div class="tg_preview_img"></div>
        <div class="tg_preview_text">Свежие лоты с аукционов ежедневно в нашем Telegram-канале</div>
        <?php if ($tg = get_field('tg',58)): ?>
          <a class="tg_preview_btn main_btn" href="<?php echo $tg; ?>">Подписаться<?php echo SVG_TG; ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php
  show_carusel(['taxonomy' => 'cars_region','field' => 'slug','terms' => 'koreya']);
  show_carusel(['taxonomy' => 'cars_region','field' => 'slug','terms' => 'kitaj']);
  show_carusel();

  show_form('section_form');
  get_footer();