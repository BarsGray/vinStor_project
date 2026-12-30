<?php
  get_header();

  if (is_page(15)) show_contacts();
  if (is_page(10)) show_does_this_work();
  if (is_page(12)) show_rewiews();
  if (is_page(19) || is_page(24) || is_page(26) || is_page(21) || is_page(177)) show_catalog();

  show_form();
  get_footer();