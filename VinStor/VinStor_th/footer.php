<?php
  $phone_main  = get_field('phone',58);
  $tg          = get_field('tg',58);
  $vk          = get_field('vk',58);
  $adress_main = get_field('adress',58);
  $email_main  = get_field('email',58);
  $work_time   = get_field('work_time',58);
?>
  <footer class="footer">
    <div class="container">
      <div class="footer_top_inner">
        <div class="footer_left">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="logo"><img src="<?php echo TEMPLATE_URL ?>/img/logo.svg" alt="Логотип"></a>
          <p class="footer_subtext">Премиальный импорт автомобилей из Китая, Европы, Кореи. Прозрачные цены, полная растаможка и доставка до вашего города.</p>
          <ul class="footer_socials">
            <?php if ($tg): ?>
              <li class="footer_social_item"><a class="tg" href="<?php echo $tg; ?>"><?php echo SVG_FOOTER_TG; ?></a></li>
            <?php endif; ?>
            <?php if ($vk): ?>
              <li class="footer_social_item"><a class="vk" href="<?php echo $vk; ?>"><?php echo SVG_FOOTER_VK; ?></a></li>
            <?php endif; ?>
          </ul>
        </div>
        <div class="footer_mid"><?php wp_nav_menu('menu=Меню в подвале&container=nav') ?></div>
        <div class="footer_right">
          <p class="footer_contacts_title">Контакты</p>
          <ul class="footer_contacts_list">
            <?php if ($phone_main): ?>
              <li class="footer_contacts_item"><a class="footer_tel_link" href="tel:<?php echo merge_numbers($phone_main); ?>"><?php echo $phone_main; ?></a></li>
            <?php endif; ?>
            <?php if ($email_main): ?>
              <li class="footer_contacts_item"><a class="footer_mail_link" href="mailto:<?php echo $email_main; ?>"><?php echo $email_main; ?></a></li>
            <?php endif; ?>
            <?php if ($adress_main): ?>
              <li class="footer_contacts_item"><p class="footer_adress"><?php echo $adress_main; ?></p></li>
            <?php endif; ?>
            <?php if ($work_time): ?>
              <li class="footer_contacts_item"><p class="footer_times"><?php echo $work_time; ?></p></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
      <div class="footer_copy_inner">
        <p class="company_copy">© 2026 ВинСтор.</p>
        <div class="polit">
          <p><a href="/privacy-policy/" rel="privacy-policy">Политика конфиденциальности</a></p>
          <p><a href="/politika-ispolzovaniya-fajlov-cookie/">Политика использования файлов cookie</a></p>
          <p><a href="/soglasie-na-obrabotku-personalnyh-dannyh/">Согласие на обработку персональных данных</a></p>
        </div>
        <!-- <p><a href="https://www.vzh.ru/"><img src="<?php // echo TEMPLATE_URL ?>/img/logo_vzh.svg" alt="vzh.ru"></a></p> -->
        <a class="footer_copy_dev" href="https://www.vzh.ru/">Разработка АСПЕКТ</a>
      </div>
    </div>
  </footer>
  <?php wp_footer(); ?>
</body>
</html>