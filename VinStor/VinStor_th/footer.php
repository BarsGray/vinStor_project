  <footer class="footer">
    <div class="container">
      <div class="footer_top_inner">
        <div class="footer_left">
          <a href="/" class="logo"><img src="<?php echo TEMPLATE_URL ?>/img/logo.svg" alt="Логотип"></a>
          <p class="footer_subtext">Премиальный импорт автомобилей из Китая, Европы, Кореи. Прозрачные цены, полная растаможка и доставка до вашего города.</p>
          <ul class="footer_socials">
            <li class="footer_social_item"><a class="tg" href="#"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.53092 12.1661C8.55755 10.4724 11.2423 9.35625 12.5858 8.81668C16.422 7.27662 17.2189 7.00892 17.7385 7.00006C17.8529 6.9985 18.1081 7.02558 18.2737 7.15527C18.4134 7.26464 18.4518 7.41255 18.4701 7.51619C18.4884 7.62036 18.5116 7.85629 18.4933 8.04118C18.2856 10.1495 17.3862 15.2655 16.9286 17.6269C16.7349 18.6263 16.3535 18.9612 15.9844 18.994C15.1826 19.0654 14.5735 18.4821 13.7966 17.9904C12.581 17.2217 11.8941 16.7425 10.7141 15.992C9.35015 15.1243 10.2345 14.6478 11.0114 13.8686C11.2148 13.6645 14.7489 10.5614 14.8174 10.2802C14.826 10.2448 14.8341 10.1135 14.7532 10.0443C14.6722 9.97499 14.553 9.99895 14.4672 10.0177C14.3453 10.0443 12.4034 11.2833 8.6412 13.7348C8.08978 14.1004 7.59016 14.278 7.14288 14.2692C6.64973 14.2587 5.70121 13.9999 4.99602 13.7785C4.13112 13.5072 3.44375 13.3635 3.50364 12.9025C3.53438 12.6624 3.877 12.4171 4.53092 12.1661Z" fill-rule="evenodd" clip-rule="evenodd" fill="#0055FF"/></svg></a></li>
            <li class="footer_social_item"><a class="vk" href="#"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.7815 17.25C6.80241 17.25 3.3921 13.3086 3.25 6.75H6.245C6.34338 11.5638 8.55132 13.6029 10.3002 14.0233V6.75H13.1204V10.9017C14.8475 10.723 16.6618 8.83108 17.2739 6.75H20.094C19.624 9.31456 17.6565 11.2065 16.2574 11.9842C17.6565 12.6149 19.8974 14.265 20.75 17.25H17.6456C16.9788 15.253 15.3175 13.708 13.1204 13.4977V17.25H12.7815Z" fill="#0055FF"/></svg></a></li>
          </ul>
        </div>
        <div class="footer_mid">
          <?php wp_nav_menu('menu=Меню в подвале&container=nav') ?>
          <!-- <nav>
            <ul>
              <li class="menu-item-has-children">
                <a href="#">Каталог</a>
                <ul>
                  <li><a href="#">Авто из Китая</a></li>
                  <li><a href="#">Авто из Европы</a></li>
                  <li><a href="#">Авто из Кореи</a></li>
                  <li><a href="#">Все автомобили</a></li>
                </ul>
              </li>
              <li class="menu-item-has-children">
                <a href="#">Компания</a>
                <ul>
                  <li><a href="#">О нас</a></li>
                  <li><a href="#">Как это работает</a></li>
                  <li><a href="#">Отзывы</a></li>
                  <li><a href="#">Контакты</a></li>
                </ul>
              </li>
            </ul>
          </nav> -->
        </div>
        <div class="footer_right">
          <p class="footer_contacts_title">Контакты</p>
          <ul class="footer_contacts_list">
            <li class="footer_contacts_item"><a class="footer_tel_link" href="tel:+79991234567">+7 (999) 123-45-67</a></li>
            <li class="footer_contacts_item"><a class="footer_mail_link" href="mailto:info@autoimport.ru">info@autoimport.ru</a></li>
            <li class="footer_contacts_item"><p class="footer_adress">Москва, ул. Примерная, 10</p></li>
            <li class="footer_contacts_item"><p class="footer_times">Ежедневно с 9:00 до 21:00</p></li>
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
        <!-- <p><a href="https://www.vzh.ru/"><img src="<?php echo TEMPLATE_URL ?>/img/logo_vzh.svg" alt="vzh.ru"></a></p> -->
        <a class="footer_copy_dev" href="https://www.vzh.ru/">Разработка АСПЕКТ</a>
      </div>
    </div>
  </footer>
  <?php wp_footer(); ?>
</body>
</html>