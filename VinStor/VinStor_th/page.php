<?php
  get_header();

  if (is_page(15)) show_contacts();
  if (is_page(10)) show_does_this_work();
  if (is_page(12)) show_rewiews();
  if (is_page([19, 24, 26, 21, 177])) show_catalog();

  if (!is_page([19, 24, 26, 21, 177])) show_form('section_form');
  get_footer();