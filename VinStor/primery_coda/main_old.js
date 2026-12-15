function scrollNane() {document.querySelector('body').classList.toggle('scroll-nane');}
// ===================================== Swiper =====================================
const bunner_slider = new Swiper('.bunner_slider', {
  loop:true,
  slidesPerView: 1,
  pagination: {
    el: ".bunner_pagination",
    clickable: true,
  },
  autoplay: {
    delay: 3000, // Интервал 3 секунды
    // disableOnInteraction: false, // Не останавливать после взаимодействия
    // pauseOnMouseEnter: true // Пауза при наведении
  },
});
// =================================== catalog_treidin =====================================
const catalog_treidin = new Swiper('.catalog_treidin', {
  loop:true,
  slidesPerView: 1,
  spaceBetween: 8,
  pagination: {
    el: ".treidin_pagination",
    // clickable: true,
    // dynamicBullets: true,
    // dynamicMainBullets: 3,
  },
});
// ===================================== carusel_avto =====================================
const mediaQuery = window.matchMedia('(min-width: 611px)');
let autopark_swiper;
function handleBreakpointCaruselAvto(e) {
  if (e.matches) { // Desktop — создаём Swiper
    if (!autopark_swiper) {
      autopark_swiper = new Swiper('.carusel', {
        loop:true,
        slidesPerView: 2,
        spaceBetween: 12,
        normalizeSlideIndex: false,
        navigation: {nextEl: ".carusel_btn_right",prevEl: ".carusel_btn_left"},
        scrollbar: {el: ".carusel .swiper-scrollbar"},
        breakpoints: {
          1100: {slidesPerView: 4,spaceBetween: 30,scrollbar: {enabled: false}},
          840: {slidesPerView: 3,scrollbar: {enabled: false}}
        },
      });
    }
  } else { // Mobile — уничтожаем Swiper
    if (autopark_swiper) {
      autopark_swiper.destroy(true, true);
      autopark_swiper = null;
    }
  }
}
mediaQuery.addEventListener('change', handleBreakpointCaruselAvto);
// Проверяем при первой загрузке
handleBreakpointCaruselAvto(mediaQuery);
// ======================= swiper_product ==========================
const mediaQuerySwiperProduct = window.matchMedia('(min-width: 851px)');

document.querySelectorAll('.product_gallery').forEach((galleryEl) => {
  let productThumbSlider = null;
  let gallery = null;
  const initGallery = (isDesktop) => {
    if (gallery) gallery.destroy(true, true);gallery = null;
    if (productThumbSlider) {productThumbSlider.destroy(true, true);productThumbSlider = null;}
    // Desktop — миниатюры
    if (isDesktop) {
      productThumbSlider = new Swiper(
        galleryEl.querySelector('.product_thumb_slider'),
        {
          mousewheel: true,
          slidesPerView: 4,
          slidesPerGroup: 1,
          spaceBetween: 8,
          watchSlidesProgress: true,
          slideToClickedSlide: true,
          watchOverflow: true,
          breakpoints: {1100: { spaceBetween: 14 }},
        }
      );
    }
    // Настройки основной галереи
    const galleryOptions = {
      spaceBetween: 10,
      on: {
        slideChange(swiper) {
          if (!productThumbSlider) return;

          const activeIndex = swiper.activeIndex;
          const visibleSlides = productThumbSlider.slidesPerViewDynamic();
          const firstVisible = productThumbSlider.activeIndex;
          const lastVisible = firstVisible + visibleSlides - 1;

          if (activeIndex >= lastVisible && activeIndex < productThumbSlider.slides.length - 1) {productThumbSlider.slideTo(firstVisible + 1);}
          if (activeIndex <= firstVisible && activeIndex > 0) {productThumbSlider.slideTo(firstVisible - 1);}
        },
      },
    };
    // Подключаем миниатюры
    if (productThumbSlider) {galleryOptions.thumbs = {swiper: productThumbSlider,};}
    // Подключаем пагинацию на мобильных
    if (!isDesktop) {
      galleryOptions.pagination = {
        el: galleryEl.querySelector('.product_main_pagination'),
        clickable: true,
      };
    }
    gallery = new Swiper(
      galleryEl.querySelector('.product_main_slider'),
      galleryOptions,
    );
  };
  // Первичная инициализация
  initGallery(mediaQuerySwiperProduct.matches);
  // Переключение при изменении breakpoint
  mediaQuerySwiperProduct.addEventListener('change', (e) => {initGallery(e.matches);});
});
// ===================================== menu =====================================
  const menuButton = document.querySelector('.menu_btn');
  const svgMenuButton = document.querySelector('.menu_btn .ham');
  const headerMenu = document.querySelector('nav.menu');
  // const overlay = document.querySelector('.overlay');

  function openMenu() {
    scrollNane();

    menuButton.classList.toggle('menu_btn--active');
    svgMenuButton.classList.toggle('active');
    headerMenu.classList.toggle('header_menu--active');
    
    // overlay.classList.toggle('overlay--visible');
  }

  menuButton.addEventListener('click', (e) => {e.preventDefault(); openMenu();});
  // overlay.addEventListener('click', (e) => {e.preventDefault(); openMenu();});

  let isExecuted = false;
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 850) {
      if (!isExecuted && headerMenu.classList.contains('header_menu--active')) {
        openMenu();
        isExecuted = true;
      }
    } else {
      isExecuted = false;
    }
  });
// ================================================================================
//  filter
// ================================================================================
const multiSelectInput = document.querySelectorAll('.multi_select_input');
const multi_select_elem = document.querySelectorAll('.multi_select_elem');
// Закрытие всех селектов
function closeMultiSelectList() {
  multiSelectInput.forEach(inputBox => {
    inputBox.classList.remove('active');
    const input = inputBox.querySelector('.select_input_field');
    input.blur();
    if (input.classList.contains('input_val') && input.value) {inputBox.classList.add('full'); return;}
    input.value = '';
  });
  document.querySelectorAll('.multi_select_option').forEach(option => {option.hidden = false;});
}
// function closeMultiSelectList() {
//   multiSelectInput.forEach(inputBox => {
//     inputBox.classList.remove('active');
//     const input = inputBox.querySelector('.select_input_field');
//     // input.blur();
//     if (input.classList.contains('input_val') && input.value) {inputBox.classList.add('full'); return;}
//     input.value = '';
//   });
//   document.querySelectorAll('.multi_select_option').forEach(option => {option.hidden = false;});
//   const inputMobList = document.querySelectorAll('.select_input_field_mob');
//   inputMobList.forEach(inputMob => {
//     // inputMob.blur();
//     inputMob.value = '';
//   });
//   updateFilterCount();
// }
// сброс фильтра
function filter_clear() {
  multi_select_elem.forEach(selectElem => {
    const inputBox = selectElem.querySelector('.multi_select_input');
    const field = selectElem.querySelector('.select_input_field');
    const items = selectElem.querySelectorAll('.multi_select_option');
    const hiddenInput = selectElem.querySelector('input[type="hidden"]');
    
    selected = [];

    hiddenInput.value = '';
    field.value = '';
    field.placeholder = '';

    inputBox.classList.remove('full');

    items.forEach(item => {
      item.classList.remove('active');
      item.hidden = false;
    });
  });
}
const filterReset = document.querySelector('.filter_reset');
if(filterReset) filterReset.addEventListener('click', filter_clear);

multi_select_elem.forEach(selectElem => {
  let selected = [];
  const inputBox = selectElem.querySelector('.multi_select_input');
  const field = selectElem.querySelector('.select_input_field');
  const fieldMob = selectElem.querySelector('.select_input_field_mob');
  const items = selectElem.querySelectorAll('.multi_select_option');
  const hiddenInput = selectElem.querySelector('input[type="hidden"]');
  // ===== click =============================================================
  selectElem.addEventListener('click', (e) => {
    // Очистка селекта
    const clearBtn = e.target.closest('.select_input_clear') || e.target.closest('.multi_select_list_clear') ? true : false;
    function optionsClear() {
      selected = [];

      hiddenInput.value = '';
      field.value = '';
      field.placeholder = '';

      inputBox.classList.remove('full');

      items.forEach(item => {
        item.classList.remove('active');
        item.hidden = false;
      });

      return;
    }
    if (clearBtn) optionsClear();
    // Открытие / закрытие селекта
    const clickedInputBox = e.target.closest('.multi_select_input');
    if (clickedInputBox) {
      const input = clickedInputBox.querySelector('.select_input_field');

      const isActive = clickedInputBox.classList.contains('active');

      closeMultiSelectList();

      function clickedBoxActivation() {
        clickedInputBox.classList.add('active');
        input.focus();
      }
      
      if (!isActive) clickedBoxActivation();
      else if (e.target.tagName === 'INPUT') clickedBoxActivation();

      return;
    }
    // Выбор опции
    const option = e.target.closest('.multi_select_option');
    if (option) {

      if (e.target.closest('.year')) optionsClear();

      option.classList.toggle('active');
      const value = option.dataset.value;

      if (option.classList.contains('active')) {
        if (!selected.includes(value)) selected.push(value);
      } else {
        selected = selected.filter(item => item !== value);
      }

      if (selected.length !== 0) inputBox.classList.add('full');
      else inputBox.classList.remove('full');

      hiddenInput.value = selected.join(',');

      const remainingCount = inputBox.clientWidth > 250 ? 3 : 1;
      const remaining = selected.length - remainingCount;
      const sliceChers = inputBox.clientWidth > 300 ? 8 : 5;

      field.placeholder = selected.length ? selected.slice(0, remainingCount).map(value => value.length > sliceChers ? value.slice(0, sliceChers) + '..' : value).join(', ') + (remaining > 0 ? ` +${remaining}` : '') : '';
    }

  });
  //  ===== field =============================================================

  // ===== field_old_version =========================================================
  // field.addEventListener('input', () => {
  //   if (!field.classList.contains('input_val')) {
  //     // input.readOnly = window.innerWidth <= 768;
  //   if (window.innerWidth < 900) {field.readOnly = false;return;}
  //     const query = field.value.toLowerCase().trim();
  //     items.forEach(item => {
  //       const text = item.textContent.toLowerCase();
  //       item.hidden = !text.includes(query); // true или false
  //     });
  //   } else {
  //     field.value = field.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
  //     hiddenInput.value = field.value.replace(/\D/g, '');
  //   }
  // });
  // field.addEventListener('blur', () => {
  //   const isInputVal = field.classList.contains('input_val');
  //   if (isInputVal && field.classList.contains('price') && hiddenInput.value) {field.value += ' ₽';}
  //   if (isInputVal && field.classList.contains('mileage') && hiddenInput.value) {field.value += ' км';}
  //   if (isInputVal && field.classList.contains('volume') && hiddenInput.value) {field.value += ' л';}
  // });
  // field.addEventListener('focus', () => {
  //   const isInputVal = field.classList.contains('input_val');
  //   if (isInputVal && field.classList.contains('price')) {field.value = field.value.replace(/\s₽$/, '');}
  //   if (isInputVal && field.classList.contains('mileage')) {field.value = field.value.replace(/\sкм$/, '');}
  //   if (isInputVal && field.classList.contains('volume')) {field.value = field.value.replace(/\sл$/, '');}
  // });
  // ===== field_old_version =========================================================

  // ===== field =============================================================
  // // Обработка ввода
  function handleFieldInput(activeField) {
    if (!activeField) return;
    if (!activeField.classList.contains('input_val')) {
      if (window.innerWidth < 900) {
        if (!activeField.classList.contains('select_input_field_mob')) {activeField.readOnly = false;return;}

        const query = activeField.value.toLowerCase().trim();
        items.forEach(item => {
          const text = item.textContent.toLowerCase();
          item.hidden = !text.includes(query);
        });
        return;
      }
      const query = activeField.value.toLowerCase().trim();
      items.forEach(item => {
        const text = item.textContent.toLowerCase();
        item.hidden = !text.includes(query);
      });
    } else {
      activeField.value = activeField.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
      hiddenInput.value = activeField.value.replace(/\D/g, '');
    }
  }
  // Обработка blur
  function handleFieldBlur(activeField) {
    if (!activeField) return;
    const isInputVal = activeField.classList.contains('input_val');
    if (isInputVal && activeField.classList.contains('price') && hiddenInput.value) {activeField.value += ' ₽';}
    if (isInputVal && activeField.classList.contains('mileage') && hiddenInput.value) {activeField.value += ' км';}
    if (isInputVal && activeField.classList.contains('volume') && hiddenInput.value) {activeField.value += ' л';}
  }
  // Обработка focus
  function handleFieldFocus(activeField) {
    if (!activeField) return;
    const isInputVal = activeField.classList.contains('input_val');
    if (isInputVal && activeField.classList.contains('price')) {activeField.value = activeField.value.replace(/\s₽$/, '');}
    if (isInputVal && activeField.classList.contains('mileage')) {activeField.value = activeField.value.replace(/\sкм$/, '');}
    if (isInputVal && activeField.classList.contains('volume')) {activeField.value = activeField.value.replace(/\sл$/, '');}
  }
  // Подключаем обработчики к обоим полям
  [field, fieldMob].forEach(input => {
    if (!input) return;
    input.addEventListener('input', () => handleFieldInput(input));
    input.addEventListener('blur', () => handleFieldBlur(input));
    input.addEventListener('focus', () => handleFieldFocus(input));
  });
});
// ===== click_outside =========================================================
document.addEventListener('click', (e) => {
  if (!e.target.closest('.multi_select_elem') || e.target.closest('.select_input_clear') || e.target.closest('.multi_select_list_clear') || e.target.closest('.multi_select_list_close')) closeMultiSelectList();
});
// ===== filter_mobile =========================================================
const filterOpenBtn = document.querySelector('.filter_open');
const filterCatBot = document.querySelector('.filter_cat_bot');
const filterClose = document.querySelector('.filter_close');

if(filterOpenBtn) {
  filterOpenBtn.addEventListener('click', (e) => {filterCatBot.classList.add('active');scrollNane();});
  filterClose.addEventListener('click', (e) => {filterCatBot.classList.remove('active');scrollNane();});
}

// function setFilter(name, value) {
//   const input = document.querySelector(
//     `.rb-programms__form input[name="${name}"]`
//   );
//   if (input) {
//     input.value = value;
//   }
// }

// ================================================================================
//  filter
// ================================================================================

// ======================= validate input  =============
const allForms = document.querySelectorAll('.wpcf7-form');
allForms.forEach(form => {
  const phoneInput = form.querySelector('input[type="tel"]');
  const submitButton = form.querySelector('button[type="submit"]');
  const checkbox = form.querySelector('input[type="checkbox"][name^="acceptance"]');
  // деактивируем кнопку
  submitButton.disabled = true;
  checkbox.addEventListener('change', () => {
    if (phoneInput.value.length == 18) { submitButton.disabled = !checkbox.checked; }
  });
  phoneInput.addEventListener('focus', () => {
    if (!phoneInput.value) { phoneInput.value = '+7 '; }
    if (phoneInput.value.length < 18) { phoneInput.classList.remove('wpcf7-not-valid'); }
  });
  phoneInput.addEventListener('blur', () => {
    if (phoneInput.value === '+7 ') { phoneInput.value = ''; phoneInput.classList.remove('wpcf7-not-valid'); }
    if (phoneInput.value.length < 18 && phoneInput.value.length > 3) { phoneInput.classList.add('wpcf7-not-valid'); }
  });
  phoneInput.addEventListener('input', (e) => {
    let input = e.target.value.replace(/\D/g, '');
    let formatted = '';
    if (['7', '8', '9'].includes(input[0])) {
      if (input[0] === '9') input = '7' + input;
      input = input.substring(1);
    }
    formatted = '+7 ';
    if (input.length > 0) { formatted += '(' + input.substring(0, 3); }
    if (input.length >= 4) { formatted += ') ' + input.substring(3, 6); }
    if (input.length >= 7) { formatted += '-' + input.substring(6, 8); }
    if (input.length >= 9) { formatted += '-' + input.substring(8, 10); }
    e.target.value = formatted;
    // делаетм кнопку активной, не активной
    if (phoneInput.value.length == 18 && checkbox.checked) {
      submitButton.disabled = false;
    } else {
      submitButton.disabled = true;
    }
  });
  phoneInput.addEventListener('keydown', (e) => {
    if (e.target.value.length <= 4 && e.keyCode === 8) { e.preventDefault(); }
  });
  form.addEventListener('submit', (e) => {
    if (phoneInput.value.length < 18) {
      // alert('Пожалуйста, введите номер телефона полностью');
      e.preventDefault();
      phoneInput.classList.add('wpcf7-not-valid');
      e.stopImmediatePropagation();
      return false;
    } else {
      phoneInput.classList.remove('wpcf7-not-valid');
    }
  }, true);
});
// ======================= footer_menu ==========================
const footerMenuLinkList = document.querySelectorAll('.footer_mid nav>ul>li.menu-item-has-children a');
function resetSubMenu() {
  footerMenuLinkList.forEach((link) => {
    if (!link.nextElementSibling) return;
    link.classList.remove('active');
    link.nextElementSibling.classList.remove('active');
    link.nextElementSibling.removeAttribute('style');
  });
}
footerMenuLinkList.forEach((link) => {
  link.addEventListener('click', (e) => {
    e.preventDefault();
    if (window.innerWidth > 1000) return;
    const subMenu = e.currentTarget.nextElementSibling;
    if (!subMenu) return;
    const isOpen = subMenu.classList.contains('active');
    resetSubMenu();
    if(!isOpen) {
      subMenu.classList.add('active');
      e.currentTarget.classList.add('active');
      subMenu.setAttribute('style', 'max-height:' + subMenu.scrollHeight + 'px;');
    }
  });
});
// ========================= accordion ==========================
const accordionList = document.querySelectorAll('.accordion');
function resetAccordItems() {
  const accordionItem = document.querySelectorAll('.accordion_item');
  accordionItem.forEach(item => {
    const accItemText = item.querySelector('.accordion_item_text');
    item.classList.remove('active');
    accItemText.removeAttribute('style');
  });
}
function setActiveAccordItem(elem) {
  elem.classList.add('active');
  const elemText = elem.querySelector('.accordion_item_text');
  elemText.style.maxHeight = elemText.scrollHeight + 'px';
}
function initAccordItems() {
  const accordionItem = document.querySelectorAll('.accordion_item');
  accordionItem.forEach(item => {
    if(item.classList.contains('active')) {setActiveAccordItem(item)}
  });
}
initAccordItems();
accordionList.forEach((acc) => {
  acc.addEventListener('click', (e) => {
    const accItem = e.target.closest('.accordion_item');
    if(!accItem) return;
    const isOpen = accItem.classList.contains('active');
    resetAccordItems();
    if(!isOpen) {
      const accItemText  = accItem.querySelector('.accordion_item_text');
      setActiveAccordItem(accItem);
    }
  });
});
// ======================= prod_desc ==========================
document.querySelectorAll('.prod_desc_box').forEach(box => {
  const tabs = box.querySelectorAll('.prod_desc_nav_item');
  const contents = box.querySelectorAll('.prod_desc_inner');
  if (tabs) {
    tabs.forEach(tab => {
      tab.addEventListener('click', (e) => {
        e.target.classList.toggle('active');
        const targetId = tab.dataset.id;
        // Переключаем активный таб
        tabs.forEach(item => item.classList.remove('active'));
        tab.classList.add('active');
        // Переключаем содержимое
        contents.forEach(content => {
          content.classList.toggle('active',content.id === targetId);
        });
      });
    });
  }
});


// // ===================================== old_filter =====================================
// // const filetrOnMain = document.querySelector('.filetr_on_main');
// const multiSelectInput = document.querySelectorAll('.multi_select_input');
// const multi_select_elem = document.querySelectorAll('.multi_select_elem');

// multi_select_elem.forEach(selectElem => {
//   let selected = [];

//   selectElem.addEventListener('click', (e) => {

//     const inputBox = e.target.closest('.multi_select_input');
//     if (inputBox) {
//       const input = inputBox.querySelector('input[type="text"]');
//       const isActive = inputBox.classList.contains('active');
//       closeMultiSelectList();
//       inputBox.classList.toggle('active', !isActive);
//       if (isActive) input.blur();
//       else input.focus();
//       return;
//     }

//     const option = e.target.closest('.multi_select_option');
//     if (option) {
//       option.classList.toggle('active');
//       const inputNow = option.closest('.multi_select_elem').querySelector('input[type="hidden"]');
//       if (option.classList.contains('active')) {
//         if (!selected.includes(option.dataset.value)) selected.push(option.dataset.value);
//       } else {
//         selected = selected.filter(i => i !== option.dataset.value);
//       }
//       inputNow.value = selected.join(',');
//     }

//     const search = e.currentTarget.querySelector('input[type="text"]');
//     const items = e.currentTarget.querySelectorAll('.multi_select_option');
//     search.addEventListener('input', () => {
//     const query = search.value.toLowerCase().trim();
//       items.forEach(item => {
//         const text = item.textContent.toLowerCase();
//         const match = text.includes(query);
//         item.hidden = !match;
//       });
//     });

//     // const options_list = option.closest('.multi_select_list');
//     // console.log(options_list);

//   });
// });

// document.addEventListener('click', (e) => {if (!e.target.closest('.multi_select_elem')) closeMultiSelectList();});

// function closeMultiSelectList() {
//   multiSelectInput.forEach((e) => {e.classList.remove('active');});
// }

// ===============================================================================================

const filetrOnMain = document.querySelector('.filetr_on_main');
  const multiSelectList = document.querySelectorAll('.multi_select_input');

  document.querySelectorAll('.multi_select_elem').forEach(selectElem => {

    let selected = [];
    
    selectElem.addEventListener('click', (e) => {
      
      if (e.target.closest('.multi_select_input') && !e.target.closest('.active')) {
        closeMultiSelectList();
        e.target.classList.toggle('active');
      } else if (e.target.closest('.multi_select_input') && !e.target.closest('.multi_select_list_wrap')) {
        closeMultiSelectList();
      }

      if (e.target.closest('.multi_select_option')) {
        e.target.classList.toggle('active');
        
        const inputNow = e.target.closest('.multi_select_elem').querySelector('input[type="hidden"]');
        if (e.target.closest('.active')) {
          if (!selected.includes(e.target.getAttribute('data-value'))) selected.push(e.target.getAttribute('data-value'));
        } else {
          selected = selected.filter(i => i !== e.target.dataset.value);
        }
        console.log(selected);
        inputNow.setAttribute('value', selected.join(','));
      }
    });

  });
  

  document.addEventListener('click', (e) => {if (!e.target.closest('.multi_select_elem')) closeMultiSelectList();});
  
  function closeMultiSelectList() {
    multiSelectList.forEach((e) => {e.classList.remove('active');});
  }





  // ===============================================================================================


const filetrOnMain = document.querySelector('.filetr_on_main');
const multiSelectList = document.querySelectorAll('.multi_select_input');

document.querySelectorAll('.multi_select_elem').forEach(selectElem => {
  let selected = [];

  selectElem.addEventListener('click', (e) => {

    // Открытие / закрытие списка
    const input = e.target.closest('.multi_select_input');

    if (input) {
      const isActive = input.classList.contains('active');

      closeMultiSelectList();

      input.classList.toggle('active', !isActive);
      return;
    }

    // Выбор опции
    const option = e.target.closest('.multi_select_option');

    if (option) {
      option.classList.toggle('active');

      const value = option.dataset.value;
      const inputNow = selectElem.querySelector('input[type="hidden"]');

      if (option.classList.contains('active')) {
        if (!selected.includes(value)) {
          selected.push(value);
        }
      } else {
        selected = selected.filter(i => i !== value);
      }

      inputNow.value = selected.join(',');
    }
  });
});

// Закрытие при клике вне мультиселекта
document.addEventListener('click', (e) => {
  if (!e.target.closest('.multi_select_elem')) {
    closeMultiSelectList();
  }
});

function closeMultiSelectList() {
  multiSelectList.forEach(e => {
    e.classList.remove('active');
  });
}
