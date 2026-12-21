<?php
  get_header();

  if (is_page(15)) show_contacts();
  if (is_page(10)) how_does_this_work();
  if (is_page(12)) show_rewiews();

  show_form();
  get_footer();