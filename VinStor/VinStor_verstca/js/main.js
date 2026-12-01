// ===================================== Swiper =====================================
const bunner_slider = new Swiper('.bunner_slider', {
  loop:true,
  slidesPerView: 1,
  pagination: {
    el: ".bunner_pagination",
    clickable: true,
  },
  // autoplay: {
  //   delay: 3000, // Интервал 3 секунды
  //   // disableOnInteraction: false, // Не останавливать после взаимодействия
  //   // pauseOnMouseEnter: true // Пауза при наведении
  // },
});
// ===================================== menu =====================================
  const menuButton = document.querySelector('.menu_btn');
  const svgMenuButton = document.querySelector('.menu_btn .ham');
  const headerMenu = document.querySelector('nav.menu');
  const overlay = document.querySelector('.overlay');

  function openMenu() {
    document.querySelector('body').classList.toggle('scroll-nane');

    menuButton.classList.toggle('menu_btn--active');
    svgMenuButton.classList.toggle('active');
    headerMenu.classList.toggle('header_menu--active');

    // if(headerMenu.classList.contains('header_menu--active'))
    //   headerMenu.setAttribute('style', 'max-height:' + headerMenu.scrollHeight + 'px;');
    // else
    //   headerMenu.setAttribute('style', '');
    
    overlay.classList.toggle('overlay--visible');
  }

  menuButton.addEventListener('click', (e) => {e.preventDefault(); openMenu();});
  overlay.addEventListener('click', (e) => {e.preventDefault(); openMenu();});

  let isExecuted = false;
  window.addEventListener('resize', () => {
    if (window.innerWidth >= 850) {
      // if (!isExecuted && headerMenu.classList.contains('header_menu--active')) {
      if (!isExecuted) {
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
    const input = inputBox.querySelector('input[type="text"]');
    input.blur();
    input.value = '';
  });
  document.querySelectorAll('.multi_select_option').forEach(option => {option.hidden = false;});
}
multi_select_elem.forEach(selectElem => {
  let selected = [];
  const inputBox = selectElem.querySelector('.multi_select_input');
  const search = selectElem.querySelector('input[type="text"]');
  const items = selectElem.querySelectorAll('.multi_select_option');
  const hiddenInput = selectElem.querySelector('input[type="hidden"]');
  // ===== click =============================================================
  selectElem.addEventListener('click', (e) => {
    // Очистка селекта
    const clearBtn = e.target.closest('.select_input_clear');
    if (clearBtn) {
      selected = [];

      hiddenInput.value = '';
      search.value = '';
      search.placeholder = '';

      inputBox.classList.remove('full');

      items.forEach(item => {
          item.classList.remove('active');
          item.hidden = false;
      });

      return;
    }
    // Открытие / закрытие селекта
    const clickedInputBox = e.target.closest('.multi_select_input');
    if (clickedInputBox) {
      const input = clickedInputBox.querySelector('input[type="text"]');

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

      const remaining = selected.length - 3;
      const sliceChers = inputBox.clientWidth > 300 ? 8 : 5;
      search.placeholder = selected.length ? selected.slice(0, 3).map(value => value.length > sliceChers ? value.slice(0, sliceChers) + '..' : value).join(', ') + (remaining > 0 ? ` +${remaining}` : '') : '';
    }

  });
  //  ===== search =============================================================
  search.addEventListener('input', () => {
    const query = search.value.toLowerCase().trim();
    items.forEach(item => {
      const text = item.textContent.toLowerCase();
      item.hidden = !text.includes(query);
    });
  });
});
// ===== click_outside =========================================================
document.addEventListener('click', (e) => {
  if (!e.target.closest('.multi_select_elem')) {closeMultiSelectList();}
});
// ================================================================================
//  filter
// ================================================================================


// ===================================== carusel_avto =====================================
// const mediaQuery = window.matchMedia('(min-width: 768px)');
// let swiper;
// function handleBreakpoint(e) {
//   if (e.matches) {
//     // Desktop — создаём Swiper
//     if (!swiper) {
//       swiper = new Swiper('.swiper', {
//         slidesPerView: 3,
//         spaceBetween: 20,
//       });
//     }
//   } else {
//     // Mobile — уничтожаем Swiper
//     if (swiper) {
//       swiper.destroy(true, true);
//       swiper = null;
//     }
//   }
// }
// mediaQuery.addEventListener('change', handleBreakpoint);
// // Проверяем при первой загрузке
// handleBreakpoint(mediaQuery);
const autopark_swiper = new Swiper('.carusel', {
  slidesPerView: 3,
  spaceBetween: 12,
  normalizeSlideIndex: false,
  navigation: {nextEl: ".carusel_btn_right",prevEl: ".carusel_btn_left"},
  scrollbar: {el: ".carusel .swiper-scrollbar"},
  breakpoints: {
    1100: {slidesPerView: 4,spaceBetween: 30,scrollbar: {enabled: false}},
    740: {scrollbar: {enabled: false}}
  },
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