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
// ===================================== filter =====================================
const filetrOnMain = document.querySelector('.filetr_on_main');
const multiSelectInput = document.querySelectorAll('.multi_select_input');
const multi_select_elem = document.querySelectorAll('.multi_select_elem');

multi_select_elem.forEach(selectElem => {
  let selected = [];

  selectElem.addEventListener('click', (e) => {

    const inputBox = e.target.closest('.multi_select_input');
    if (inputBox) {
      const input = inputBox.querySelector('input[type="text"]');
      const isActive = inputBox.classList.contains('active');
      closeMultiSelectList();
      inputBox.classList.toggle('active', !isActive);
      if (isActive) input.blur();
      else input.focus();
      return;
    }

    const option = e.target.closest('.multi_select_option');
    if (option) {
      option.classList.toggle('active');
      const inputNow = option.closest('.multi_select_elem').querySelector('input[type="hidden"]');
      if (option.classList.contains('active')) {
        if (!selected.includes(option.dataset.value)) selected.push(option.dataset.value);
      } else {
        selected = selected.filter(i => i !== option.dataset.value);
      }
      inputNow.value = selected.join(',');
    }

    const search = e.currentTarget.querySelector('input[type="text"]');
    const items = e.currentTarget.querySelectorAll('.multi_select_option');
    search.addEventListener('input', () => {
    const query = search.value.toLowerCase().trim();
      items.forEach(item => {
        const text = item.textContent.toLowerCase();
        const match = text.includes(query);
        item.hidden = !match;
      });
    });

    // const options_list = option.closest('.multi_select_list');
    // console.log(options_list);

  });
});



// const search = select.querySelector('.custom-select__search');
// // Поиск

// Фильтрация
function filterItems() {
  const query = search.value.toLowerCase().trim();
  // let visibleCount = 0;

  items.forEach(item => {
    const text = item.textContent.toLowerCase();
    const match = text.includes(query);
    item.hidden = !match;
    // if (match) {
    //   visibleCount++;
    // }
  });
  // empty.classList.toggle('visible', visibleCount === 0);
  // selectedIndex = -1;
  updateHighlight();
}



document.addEventListener('click', (e) => {if (!e.target.closest('.multi_select_elem')) closeMultiSelectList();});

function closeMultiSelectList() {
  multiSelectInput.forEach((e) => {e.classList.remove('active');});
}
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