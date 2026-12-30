jQuery(function ($) {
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
  // // ===================================== carusel_avto =====================================
  // const mediaQuery = window.matchMedia('(min-width: 611px)');
  // let autopark_swiper;
  // function handleBreakpointCaruselAvto(e) {
  //   if (e.matches) { // Desktop — создаём Swiper
  //     if (!autopark_swiper) {
  //       autopark_swiper = new Swiper('.carusel', {
  //         loop:true,
  //         slidesPerView: 2,
  //         spaceBetween: 12,
  //         normalizeSlideIndex: false,
  //         navigation: {nextEl: ".carusel_btn_right",prevEl: ".carusel_btn_left"},
  //         scrollbar: {el: ".carusel .swiper-scrollbar"},
  //         breakpoints: {
  //           1100: {slidesPerView: 4,spaceBetween: 30,scrollbar: {enabled: false}},
  //           840: {slidesPerView: 3,scrollbar: {enabled: false}}
  //         },
  //       });
  //     }
  //   } else { // Mobile — уничтожаем Swiper
  //     if (autopark_swiper) {
  //       autopark_swiper.destroy(true, true);
  //       autopark_swiper = null;
  //     }
  //   }
  // }
  // mediaQuery.addEventListener('change', handleBreakpointCaruselAvto);
  // // Проверяем при первой загрузке
  // handleBreakpointCaruselAvto(mediaQuery);
    // ===================================== carusel_avto =====================================
  const mediaQuery = window.matchMedia('(min-width: 611px)');
  const carusels = document.querySelectorAll('.carusel');
  function handleBreakpointCaruselAvto(e) {
    carusels.forEach((carusel) => {
      const slides = carusel.querySelectorAll('.swiper-wrapper > .swiper-slide');
      const section = carusel.closest('.section_carusel');
      if (e.matches) { // Desktop — создаём Swiper
        if (!carusel.swiper) {
          new Swiper(carusel, {
            loop: false,
            watchOverflow: true,
            // loop: slides.length <= 2 ? false : true,
            // watchOverflow: slides.length <= 2 ? true : false,
            slidesPerView: 2,
            spaceBetween: 12,
            normalizeSlideIndex: false,
            navigation: {nextEl: section.querySelector('.carusel_btn_right'),prevEl: section.querySelector('.carusel_btn_left')},
            scrollbar: {el: section.querySelector('.swiper-scrollbar')},
            breakpoints: {
              840: {slidesPerView: 3,scrollbar: { enabled: false },},
              1100: {slidesPerView: 4,spaceBetween: 30,scrollbar: { enabled: false }}
            }
            // breakpoints: {
            //   840: {loop: slides.length <= 3 ? false : true,watchOverflow: slides.length <= 3 ? true : false,slidesPerView: 3,scrollbar: { enabled: false },},
            //   1100: {loop: slides.length <= 4 ? false : true,watchOverflow: slides.length <= 4 ? true : false,slidesPerView: 4,spaceBetween: 30,scrollbar: { enabled: false }}
            // }
          });
        }
      } else { // Mobile — уничтожаем Swiper
        if (carusel.swiper) carusel.swiper.destroy(true, true);
      }
    });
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
    // const headerMenu = document.querySelector('nav.menu');
    const headerMenu = document.querySelector('.h_menu_row nav.menu');
    // const overlay = document.querySelector('.overlay');

    function openMenu() {
      scrollNane();

      menuButton.classList.toggle('menu_btn--active');
      svgMenuButton.classList.toggle('active');
      headerMenu.classList.toggle('header_menu--active');

      headerResetSubMenu();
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
    const headerMenuLinkList = document.querySelectorAll('.h_menu_row nav>ul>li.menu-item-has-children>a');

    function headerResetSubMenu() {
      headerMenuLinkList.forEach((link) => {
        if (!link.nextElementSibling) return;
        link.classList.remove('active');
        link.nextElementSibling.classList.remove('active');
        link.nextElementSibling.removeAttribute('style');
      });
    }
    
    headerMenuLinkList.forEach((link) => {
      link.addEventListener('click', (e) => {
        if (window.innerWidth > 850) return;
        e.preventDefault();
        
        const subMenu = e.currentTarget.nextElementSibling;
        if (!subMenu) return;
        const isOpen = subMenu.classList.contains('active');
        
        headerResetSubMenu();
        
        if(!isOpen) {
          subMenu.classList.add('active');
          e.currentTarget.classList.add('active');
          subMenu.setAttribute('style', 'max-height:' + subMenu.scrollHeight + 'px;');
        }
      });
    });
  // ================================================================================
  //  filter
  // ================================================================================
  const multiSelectInput = document.querySelectorAll('.multi_select_input');
  const multiSelectElem = document.querySelectorAll('.multi_select_elem');
  // Обновление колличества филшьтров на кнопке Фильтры
  const inputsHidden = document.querySelectorAll('.multi_select_elem input[type="hidden"]');
  const filterCount = document.querySelector('.filter_count');
  const inputTypeNames = {marka:'Марка',model:'Модель',engine:'Двигатель',volume:'Объём',price:'Цена',year:'Год выпуска',mileage:'Пробег',transmission:'Коробка',body:'Кузов',}

  function updateFilterCount() {
    let inputNames = [];
    inputsHidden.forEach(e => { if (e.value && !inputNames.includes(e.name.replace(/_(min|max)$/))) inputNames.push(e.name.replace(/_(min|max)$/)); });
    const i = inputNames.length;
    filterCount.parentElement.classList.toggle('active', i > 0);
    filterCount.style.display = i ? 'flex' : 'none';
    filterCount.textContent = i;
  }
  updateFilterCount();
  // Фильтрация моделей
  const modelElem = document.querySelector('.multi_select_elem.model');
  const data_filter_model = document.querySelector('[data-filter-type="model"]');
  function filterModels(brandId) {
    if (!modelElem) return;
    modelElem.classList.toggle('disabled',!brandId);
    if (data_filter_model) data_filter_model.classList.toggle('disabled',!brandId);
    modelElem.querySelectorAll('.multi_select_option').forEach(option => {
      option.style.display = (option.dataset.brand === brandId) ? '' : 'none';
    });
  }
  const elemMarka = document.querySelector('.multi_select_elem.marka');
  const elemMarkaOption = elemMarka.querySelector('.multi_select_option.active');
  filterModels(elemMarkaOption.dataset.brand);
  // Обработка заполнителя
  function procesPlaceholders() {
    const multiSelectElems = document.querySelectorAll('.multi_select_elem');
    multiSelectElems.forEach(multiSelectElem => {
      const inputBox = multiSelectElem.querySelector('.multi_select_input');
      const hiddenInput = multiSelectElem.querySelector('input[type="hidden"]');
      const filterNameInp = hiddenInput.name.replace(/_(min|max)$/, '')
      const filterTab = document.querySelector(`[data-filter-type="${filterNameInp}"]`);
      const inputField = multiSelectElem.querySelector('.select_input_field');
      
      let values = [];
      values = hiddenInput.value.split(', ').map(v => v.trim()).filter(Boolean);

      const remainingCount = inputBox.clientWidth > 250 ? 3 : 1;
      const remaining = values.length - remainingCount;
      const sliceChers = inputBox.clientWidth > 300 ? 8 : 5;
      
      inputField.placeholder = values.length ? values.slice(0, remainingCount).map(value => (value.length > sliceChers && !inputField.closest('.marka')) ? value.slice(0, sliceChers) + '..' : inputField.closest('.volume') ? value + ' л' : value ).join(', ') + (remaining > 0 ? ` +${remaining}` : '') : '';


      if (filterTab) {
        if (hiddenInput.name.endsWith('_min') || hiddenInput.name.endsWith('_max')) {
          let pref = '';
          if (filterNameInp === 'price') pref =  ' ₽';
          if (filterNameInp === 'mileage') pref = ' км';
          if (filterNameInp === 'volume') pref = ' л';

          const min = document.querySelector(`input[name="${filterNameInp}_min"]`)?.value;
          const max = document.querySelector(`input[name="${filterNameInp}_max"]`)?.value;
          
          filterTab.classList.toggle('full',min || max);
          filterTab.textContent = min || max ? `от ${min ? min + pref : '...'} до ${max ? max + pref : '...'}` : inputTypeNames[filterNameInp];
        }
        else {
          inputBox.classList.toggle('full',values.length);
          filterTab.classList.toggle('full',values.length);
          filterTab.textContent = values.length ? values.slice(0, 1).join(', ') + (values.length > 1 ? ` +${values.length - 1}` : '') : inputTypeNames[filterNameInp];

          if (!values.length) {
            multiSelectElem.querySelectorAll('.multi_select_option').forEach(item => {
              item.classList.remove('active');
              item.hidden = false;
            });
          }
        }
      }
    });
  }
  procesPlaceholders();
  // Закрытие всех селектов
  function closeMultiSelectList() {
    multiSelectInput.forEach(inputBox => {
      const nameFields = ['price','mileage','volume'];
      
      inputBox.classList.remove('active');
      const input = inputBox.querySelector('.select_input_field');
      if (!input) return;
      if (input.classList.contains('input_val')) {
        inputBox.classList.toggle('full', !!input.value.trim());

        const filterType = nameFields.find(name => input.classList.contains(name));
        const filterTab = document.querySelector(`[data-filter-type="${filterType}"]`);
        if (!!input.value.trim()) filterTab.classList.add('full');
        return;
      }
      input.value = '';
    });
    document.querySelectorAll('.select_input_field_mob').forEach(inputMob => {inputMob.value = '';});
    if (filterCount) updateFilterCount();
  }
  closeMultiSelectList();
  // сброс модели
  function filterModelClear() {
    const multiSelectElemModel = document.querySelector('.multi_select_elem.model');
    const inputBox = multiSelectElemModel.querySelector('.multi_select_input');
    const field = multiSelectElemModel.querySelector('.select_input_field');
    const items = multiSelectElemModel.querySelectorAll('.multi_select_option');
    const hiddenInput = multiSelectElemModel.querySelector('input[type="hidden"]');

    hiddenInput.value = '';
    field.value = '';
    field.placeholder = '';

    inputBox.classList.remove('full');

    items.forEach(item => {
      item.classList.remove('active');
      item.hidden = false;
    });
  }
  // сброс фильтра
  function filter_clear() {
    multiSelectElem.forEach(selectElem => {
      const inputBox = selectElem.querySelector('.multi_select_input');
      const field = selectElem.querySelector('.select_input_field');
      const items = selectElem.querySelectorAll('.multi_select_option');
      const hiddenInput = selectElem.querySelector('input[type="hidden"]');

      hiddenInput.value = '';
      field.value = '';
      field.placeholder = '';

      inputBox.classList.remove('full');

      items.forEach(item => {
        item.classList.remove('active');
        item.hidden = false;
      });
    });

    const filterTabs = document.querySelectorAll('[data-filter-type]');
    filterTabs.forEach(filterTabItem => {
      filterTabItem.classList.remove('full');
      filterTabItem.textContent = inputTypeNames[filterTabItem.dataset.filterType];
    });

    filterModels();
  }
  const filterReset = document.querySelector('.filter_reset');
  if(filterReset) filterReset.addEventListener('click', filter_clear);

  multiSelectElem.forEach(selectElem => {
    let selected = [];
    const inputBox = selectElem.querySelector('.multi_select_input');
    const field = selectElem.querySelector('.select_input_field');
    const fieldMob = selectElem.querySelector('.select_input_field_mob');
    const items = selectElem.querySelectorAll('.multi_select_option');
    const hiddenInput = selectElem.querySelector('input[type="hidden"]');

    const filterTypeInp = hiddenInput.name.replace(/_(min|max)$/, '');
    const filterTab = document.querySelector(`[data-filter-type="${filterTypeInp}"]`);
    // ===== click =============================================================
    selectElem.addEventListener('click', (e) => {
      // Очистка селекта
      function optionClear() {
        selected = [];

        hiddenInput.value = '';
        field.value = '';
        field.placeholder = '';

        inputBox.classList.remove('full');
        
        if (filterTab) {
          if (hiddenInput.name.endsWith('_min') || hiddenInput.name.endsWith('_max')) {
            const minMaxInputs = document.querySelectorAll(`input[name*="${filterTypeInp}"]`);
            if (minMaxInputs) {
              minMaxInputs.forEach( item => {
                if (item.value) {
                  filterTab.classList.remove('full');
                  filterTab.textContent = inputTypeNames[filterTypeInp];
                }
              });
            }
          } else {
            filterTab.classList.remove('full');
            filterTab.textContent = inputTypeNames[filterTypeInp];
          }
        }
        items.forEach(item => {
          item.classList.remove('active');
          const isItem = (item.closest('.year') || item.closest('.volume')) ? true : false;
          if (!isItem) item.hidden = false;
        });
        return;
      }

      const clearBtn = e.target.closest('.select_input_clear') || e.target.closest('.multi_select_list_clear') ? true : false;
      if (clearBtn) {
        if (e.target.closest('.marka')) {
          filterModelClear();
          filterModels();
        }
        optionClear();
      }
      // Открытие / закрытие селекта
      if (e.target.closest('.disabled')) return;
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
        selected = hiddenInput.value.split(', ').map(v => v.trim()).filter(Boolean);

        if (e.target.closest('.volume')) optionClear();
        if (e.target.closest('.year')) optionClear();
        if (e.target.closest('.marka')) {
          filterModelClear();
          optionClear();
          filterModels(e.target.dataset.brand);
        }

        option.classList.toggle('active');
        const value = option.dataset.value;

        if (option.classList.contains('active')) {
          if (!selected.includes(value)) selected.push(value);
        } else {
          selected = selected.filter(item => item !== value);
        }

        inputBox.classList.toggle('full',selected.length !== 0);
        if (filterTab) filterTab.classList.toggle('full',selected.length !== 0);

        hiddenInput.value = selected.join(', ');
        field.placeholder = selected.join(', ');
        procesPlaceholders();
        selected = [];
      }
    });
    // ===== field =============================================================
    // Обработка ввода
    function handleFieldInput(activeField) {
      if (!activeField) return;
      if (!activeField.classList.contains('input_val')) {
        if (activeField.closest('.year') || activeField.closest('.volume')) activeField.value = activeField.value.replace(/\D/g, ''); // только цифры
        if (window.innerWidth < 900 && !activeField.classList.contains('select_input_field_mob') && activeField.closest('.filter_on_catalog')) {
          activeField.readOnly = false; return;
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
    }
    // Обработка focus
    function handleFieldFocus(activeField) {
      if (!activeField) return;
      const isInputVal = activeField.classList.contains('input_val');
      if (isInputVal && activeField.classList.contains('price')) {activeField.value = activeField.value.replace(/\s₽$/, '');}
      if (isInputVal && activeField.classList.contains('mileage')) {activeField.value = activeField.value.replace(/\sкм$/, '');}
    }
    // Подключаем обработчики к полям
    [field, fieldMob].forEach(input => {
      if (!input) return;
      input.addEventListener('input', () => handleFieldInput(input));
      input.addEventListener('blur', () => handleFieldBlur(input));
      input.addEventListener('focus', () => handleFieldFocus(input));
    });
  });
  // ===== click_outside =========================================================
  document.addEventListener('click', (e) => {
    if ((!e.target.closest('.multi_select_elem') && !e.target.closest('.filter_data')) || e.target.closest('.select_input_clear') || e.target.closest('.multi_select_list_clear') || e.target.closest('.multi_select_list_close')) closeMultiSelectList();
  });
  // ===== filter_mobile =========================================================
  // const filterOpenBtn = document.querySelector('.filter_open');
  const filterData = document.querySelector('.filter_data');
  const filterCatBot = document.querySelector('.filter_cat_bot');
  const filterClose = document.querySelector('.filter_close');

  if (filterData) {
    // filterOpenBtn.addEventListener('click', (e) => {
    //   filterCatBot.classList.add('active');scrollNane();
    // });
    filterData.addEventListener('click', (e) => {
      if (!e.target.classList.contains('filter_data_item') || e.target.classList.contains('disabled')) return;
      filterCatBot.classList.add('active');
      
      if (!e.target.classList.contains('filter_open')) {
        const activefilter = document.querySelector(`input[name="${e.target.dataset.filterType}"]`);
        if (activefilter) activefilter.closest('.multi_select_elem').querySelector('.multi_select_input').classList.add('active');
      }
      scrollNane();
    });
    filterClose.addEventListener('click', (e) => {filterCatBot.classList.remove('active');scrollNane();procesPlaceholders();});
  }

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
  const footerMenuLinkList = document.querySelectorAll('.footer_mid nav>ul>li.menu-item-has-children>a');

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
});
