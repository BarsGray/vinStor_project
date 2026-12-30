<?php
/* Plugin Name: My Custom Functions */

if (!defined('ABSPATH')) {exit;}
if (!defined('_S_VERSION')) {define('_S_VERSION', '0.0.0');}
if (!defined('FRONT_PAGE')) {define('FRONT_PAGE', get_option('page_on_front'));}
if (!defined('TEMPLATE_URL')) {define('TEMPLATE_URL', get_template_directory_uri());}

if (!defined('SVG_PHONE')) {define('SVG_PHONE', '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.00586 3.72587C2.00586 2.77585 2.776 2.00587 3.72587 2.00586H5.38091C6.11008 2.00592 6.76591 2.44983 7.03672 3.12685L7.67124 4.7124C7.9147 5.32106 7.80396 6.01419 7.38495 6.51701L7.04351 6.92643C6.83785 7.17357 6.85461 7.53747 7.08279 7.76566L8.23551 8.91913C8.46322 9.14685 8.82703 9.16328 9.07474 8.9569L9.48416 8.61547C9.98741 8.19608 10.68 8.08684 11.288 8.32993L12.8743 8.96446L12.9982 9.0196C13.605 9.31743 13.9953 9.93655 13.9953 10.6203V12.2753L13.9862 12.4513C13.8981 13.3184 13.1658 13.9952 12.2753 13.9953C6.60382 13.9953 2.0059 9.39746 2.00586 3.72587ZM3.16613 3.72587C3.16617 8.75668 7.24465 12.835 12.2753 12.835C12.5842 12.835 12.835 12.5845 12.835 12.2753V10.6203C12.835 10.3655 12.6801 10.1363 12.4438 10.0416L10.8574 9.40711C10.6449 9.3221 10.4031 9.36059 10.2275 9.50682L9.81804 9.84825C9.15391 10.4017 8.19594 10.3955 7.54131 9.85505L7.41441 9.73948L6.26169 8.58601C5.61001 7.9342 5.56137 6.89211 6.15216 6.18313L6.4936 5.77371C6.62197 5.61961 6.66785 5.41523 6.6205 5.22455L6.59406 5.14372L5.95954 3.55817C5.86493 3.32165 5.63562 3.16619 5.38091 3.16613H3.72587C3.41666 3.16613 3.16613 3.41678 3.16613 3.72587Z" fill="#0055FF"/></svg>');}
if (!defined('SVG_TG')) {define('SVG_TG', '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.89469 7.34283C6.0726 6.00611 8.1915 5.12524 9.2518 4.6994C12.2794 3.48394 12.9084 3.27266 13.3184 3.26567C13.4087 3.26444 13.6101 3.28581 13.7408 3.38817C13.8511 3.47449 13.8814 3.59122 13.8958 3.67302C13.9103 3.75523 13.9286 3.94143 13.9141 4.08735C13.7502 5.75126 13.0404 9.78895 12.6793 11.6526C12.5264 12.4414 12.2253 12.7057 11.9341 12.7316C11.3013 12.7879 10.8205 12.3276 10.2074 11.9395C9.24797 11.3328 8.7059 10.9547 7.77462 10.3624C6.69814 9.67756 7.39607 9.30146 8.00925 8.68653C8.16979 8.52541 10.9589 6.0764 11.013 5.85444C11.0198 5.82648 11.0262 5.7229 10.9623 5.66823C10.8985 5.61356 10.8044 5.63247 10.7367 5.64727C10.6404 5.66823 9.10788 6.64611 6.13862 8.58089C5.70342 8.86945 5.30911 9.00961 4.9561 9.00263C4.5669 8.9944 3.8183 8.79012 3.26175 8.61542C2.57915 8.40127 2.03666 8.28782 2.08393 7.92405C2.10819 7.73455 2.37859 7.54095 2.89469 7.34283Z" fill-rule="evenodd" clip-rule="evenodd" fill="#0055FF"/></svg>');}
if (!defined('SVG_VK')) {define('SVG_VK', '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.59109 11.9687C4.0712 11.9687 1.49316 8.98921 1.38574 4.03125H3.64982C3.72419 7.67026 5.39329 9.21168 6.71538 9.5295V4.03125H8.84733V7.1697C10.1529 7.03463 11.5244 5.60445 11.9871 4.03125H14.119C13.7637 5.96994 12.2764 7.40012 11.2187 7.98808C12.2764 8.46481 13.9704 9.71224 14.6149 11.9687H12.2681C11.7641 10.4591 10.5082 9.29113 8.84733 9.13223V11.9687H8.59109Z" fill="#0055FF"/></svg>');}
if (!defined('SVG_FOOTER_TG')) {define('SVG_FOOTER_TG', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.53092 12.1661C8.55755 10.4724 11.2423 9.35625 12.5858 8.81668C16.422 7.27662 17.2189 7.00892 17.7385 7.00006C17.8529 6.9985 18.1081 7.02558 18.2737 7.15527C18.4134 7.26464 18.4518 7.41255 18.4701 7.51619C18.4884 7.62036 18.5116 7.85629 18.4933 8.04118C18.2856 10.1495 17.3862 15.2655 16.9286 17.6269C16.7349 18.6263 16.3535 18.9612 15.9844 18.994C15.1826 19.0654 14.5735 18.4821 13.7966 17.9904C12.581 17.2217 11.8941 16.7425 10.7141 15.992C9.35015 15.1243 10.2345 14.6478 11.0114 13.8686C11.2148 13.6645 14.7489 10.5614 14.8174 10.2802C14.826 10.2448 14.8341 10.1135 14.7532 10.0443C14.6722 9.97499 14.553 9.99895 14.4672 10.0177C14.3453 10.0443 12.4034 11.2833 8.6412 13.7348C8.08978 14.1004 7.59016 14.278 7.14288 14.2692C6.64973 14.2587 5.70121 13.9999 4.99602 13.7785C4.13112 13.5072 3.44375 13.3635 3.50364 12.9025C3.53438 12.6624 3.877 12.4171 4.53092 12.1661Z" fill-rule="evenodd" clip-rule="evenodd" fill="#0055FF"/></svg>');}
if (!defined('SVG_FOOTER_VK')) {define('SVG_FOOTER_VK', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.7815 17.25C6.80241 17.25 3.3921 13.3086 3.25 6.75H6.245C6.34338 11.5638 8.55132 13.6029 10.3002 14.0233V6.75H13.1204V10.9017C14.8475 10.723 16.6618 8.83108 17.2739 6.75H20.094C19.624 9.31456 17.6565 11.2065 16.2574 11.9842C17.6565 12.6149 19.8974 14.265 20.75 17.25H17.6456C16.9788 15.253 15.3175 13.708 13.1204 13.4977V17.25H12.7815Z" fill="#0055FF"/></svg>');}
if (!defined('SVG_MENU_BTN')) {define('SVG_MENU_BTN', '<svg class="ham hamRotate ham8" viewBox="0 0 100 100" width="30"><path class="line top" d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20" /><path class="line middle" d="m 30,50 h 40" /><path class="line bottom" d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20" /></svg>');}
if (!defined('SVG_CARUSEL_ARR_LEFT')) {define('SVG_CARUSEL_ARR_LEFT', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.1992 4.80078L8.70633 11.2937C8.3158 11.6842 8.3158 12.3174 8.70633 12.7079L15.1992 19.2008" stroke-width="2" stroke="#383838"/></svg>');}
if (!defined('SVG_CARUSEL_ARR_RIGHT')) {define('SVG_CARUSEL_ARR_RIGHT', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8.7998 4.80078L15.2927 11.2937C15.6832 11.6842 15.6832 12.3174 15.2927 12.7079L8.7998 19.2008" stroke-width="2" stroke="#383838"/></svg>');}
if (!defined('SVG_FIRE')) {define('SVG_FIRE', '<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><use xlink:href="#stroke0_172_10851" fill="url(#paint0_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint1_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint2_linear_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint3_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint4_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint5_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint6_radial_172_10851)"/><use xlink:href="#stroke0_172_10851" fill="url(#paint7_radial_172_10851)"/><g filter="url(#filter0_i_172_10851)"><use xlink:href="#stroke1_172_10851" fill="url(#paint8_radial_172_10851)"/><use xlink:href="#stroke1_172_10851" fill="url(#paint9_radial_172_10851)"/><use xlink:href="#stroke1_172_10851" fill="url(#paint10_radial_172_10851)"/></g><use xlink:href="#stroke2_172_10851" fill="url(#paint11_linear_172_10851)"/><use xlink:href="#stroke2_172_10851" fill="url(#paint12_radial_172_10851)"/><g filter="url(#filter1_f_172_10851)"><path d="M16.2722 16.4301C19.4559 11.7689 21.3178 6.72666 21.8863 5.48242C21.0572 11.8553 18.641 16.5211 14.0929 22.5298C10.4545 27.3367 9.79752 31.4518 9.82911 32.4533C8.69209 24.8059 12.2927 22.2567 16.2722 16.4301Z" fill="url(#paint13_linear_172_10851)"/></g><g filter="url(#filter2_f_172_10851)"><path d="M13.5244 11.3901C11.7369 13.6089 8.18372 19.7633 8.2717 26.6305C10.0337 19.5872 14.1508 17.3676 13.5244 11.3901Z" fill="url(#paint14_linear_172_10851)"/></g><defs><filter id="filter0_i_172_10851" x="13.0771" y="16.502" width="20.6914" height="25.3047" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dx="1.40625"/><feGaussianBlur stdDeviation="0.703125"/><feComposite in2="hardAlpha" operator="arithmetic" k2="-1" k3="1"/><feColorMatrix type="matrix" values="0 0 0 0 0.952941 0 0 0 0 0.615686 0 0 0 0 0.364706 0 0 0 1 0"/><feBlend mode="normal" in2="shape" result="effect1_innerShadow_172_10851"/></filter><filter id="filter1_f_172_10851" x="6.10059" y="1.9668" width="19.3018" height="34.002" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feGaussianBlur stdDeviation="1.75781" result="effect1_foregroundBlur_172_10851"/></filter><filter id="filter2_f_172_10851" x="4.05176" y="7.17188" width="13.7559" height="23.6777" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"/><feGaussianBlur stdDeviation="2.10938" result="effect1_foregroundBlur_172_10851"/></filter><radialGradient id="paint0_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(32.9198 27.5885) rotate(-179.474) scale(23.5108 35.4559)"><stop stop-color="#FF953D"/><stop offset="1" stop-color="#FF5141"/></radialGradient><radialGradient id="paint1_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(14.1788 21.999) rotate(-157.937) scale(14.2232 24.543)"><stop stop-color="#CE5327"/><stop offset="1" stop-color="#CE5327" stop-opacity="0"/></radialGradient><linearGradient id="paint2_linear_172_10851" x1="25.1292" y1="41.6465" x2="25.1292" y2="34.6361" gradientUnits="userSpaceOnUse"><stop stop-color="#FF7583"/><stop offset="1" stop-color="#FF7583" stop-opacity="0"/></linearGradient><radialGradient id="paint3_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(6.73279 20.2617) rotate(24.0149) scale(4.2689 35.3362)"><stop stop-color="#FFAA7B"/><stop offset="1" stop-color="#FFAA7B" stop-opacity="0"/></radialGradient><radialGradient id="paint4_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(12.7184 9.06858) rotate(77.3196) scale(5.28049 6.58883)"><stop stop-color="#FF5E47"/><stop offset="1" stop-color="#FF5E47" stop-opacity="0"/></radialGradient><radialGradient id="paint5_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(22.5066 2.35156) rotate(87.8819) scale(13.9389 12.9019)"><stop stop-color="#FF2F3C"/><stop offset="1" stop-color="#FF2F3C" stop-opacity="0"/></radialGradient><radialGradient id="paint6_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(19.0292 7.0723) rotate(25.3285) scale(3.16105 6.34359)"><stop stop-color="#FF846C"/><stop offset="1" stop-color="#FF846C" stop-opacity="0"/></radialGradient><radialGradient id="paint7_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.046 11.7617) rotate(113.224) scale(3.13276 0.717909)"><stop stop-color="#FFA682"/><stop offset="1" stop-color="#FFA682" stop-opacity="0"/></radialGradient><radialGradient id="paint8_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(29.1849 34.0817) rotate(-168.558) scale(13.79 17.1725)"><stop stop-color="#FFDA2F"/><stop offset="1" stop-color="#FF8E41"/></radialGradient><radialGradient id="paint9_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(17.0804 12.3794) rotate(69.0442) scale(19.4459 16.8959)"><stop stop-color="#FD5639"/><stop offset="1" stop-color="#FE5533" stop-opacity="0"/></radialGradient><radialGradient id="paint10_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(26.4823 28.9292) rotate(174.239) scale(13.4732 32.9881)"><stop offset="0.627719" stop-color="#D7812D" stop-opacity="0"/><stop offset="1" stop-color="#D7812D"/></radialGradient><linearGradient id="paint11_linear_172_10851" x1="22.7197" y1="15.1562" x2="22.7197" y2="20.1713" gradientUnits="userSpaceOnUse"><stop stop-color="#F95131"/><stop offset="1" stop-color="#F95131" stop-opacity="0"/></linearGradient><radialGradient id="paint12_radial_172_10851" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(31.634 26.4177) rotate(143.063) scale(22.075 15.9739)"><stop offset="0.772305" stop-color="#F18A52" stop-opacity="0"/><stop offset="1" stop-color="#F18A52"/></radialGradient><linearGradient id="paint13_linear_172_10851" x1="20.6476" y1="6.41558" x2="10.5548" y2="31.821" gradientUnits="userSpaceOnUse"><stop stop-color="#FF7558"/><stop offset="1" stop-color="#F38758"/></linearGradient><linearGradient id="paint14_linear_172_10851" x1="13.1495" y1="11.7606" x2="7.70602" y2="27.347" gradientUnits="userSpaceOnUse"><stop stop-color="#FF815B"/><stop offset="1" stop-color="#FF9C6D"/></linearGradient><path id="stroke0_172_10851" d="M17.3853 12.4362C18.8127 10.1604 19.8289 8.01604 20.5223 6.21714C21.1564 4.57195 23.3611 3.88698 24.6134 5.12814C32.9077 13.3484 35.7016 19.8372 36.2845 27.2734C36.7356 34.8789 32.9974 41.6465 22.9642 41.6465C13.5444 41.6465 6.59295 35.0723 7.53821 24.6523C7.99636 19.6021 9.67522 15.5273 11.3259 12.661C12.4136 10.7724 14.9802 10.7374 16.4001 12.3908L16.4934 12.4994C16.7374 12.7836 17.1863 12.7535 17.3853 12.4362Z"/><path id="stroke1_172_10851" d="M14.0236 27.8952C15.5356 24.2971 18.3904 20.3751 20.7361 17.7014C22.0945 16.1532 24.422 16.095 25.8481 17.5812C29.5821 21.4725 30.8556 25.1065 31.9525 29.2702C33.2173 34.0713 31.9525 41.807 22.4354 41.807C14.2393 41.807 11.4001 34.1385 14.0236 27.8952Z"/><path id="stroke2_172_10851" d="M14.0236 27.8952C15.5356 24.2971 18.3904 20.3751 20.7361 17.7014C22.0945 16.1532 24.422 16.095 25.8481 17.5812C29.5821 21.4725 30.8556 25.1065 31.9525 29.2702C33.2173 34.0713 31.9525 41.807 22.4354 41.807C14.2393 41.807 11.4001 34.1385 14.0236 27.8952Z"/></defs></svg>');}
if (!defined('SVG_ARROW_ALL')) {define('SVG_ARROW_ALL', '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 3L11.2929 7.29289C11.6834 7.68342 11.6834 8.31658 11.2929 8.70711L7 13" stroke-width="2" stroke-linecap="round" stroke="#383838"/></svg>');}
// if (!defined('SVG_SEARCH_RST')) {define('SVG_SEARCH_RST', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.4614 6.264C16.8134 5.91203 17.384 5.9121 17.736 6.264C18.088 6.616 18.088 7.18657 17.736 7.53857L13.2741 11.9996L17.736 16.4614C18.088 16.8134 18.088 17.384 17.736 17.736C17.384 18.088 16.8134 18.088 16.4614 17.736L11.9996 13.2741L7.53857 17.736C7.18657 18.088 6.616 18.088 6.264 17.736C5.9121 17.384 5.91203 16.8134 6.264 16.4614L10.725 11.9996L6.264 7.53857C5.912 7.18657 5.912 6.616 6.264 6.264C6.616 5.912 7.18657 5.912 7.53857 6.264L11.9996 10.725L16.4614 6.264Z" fill="#353535"/></svg>');}
// if (!defined('SVG_PLACE')) {define('SVG_PLACE', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.88889 6.85714L10.3179 10.8105L10.3197 10.812C10.9225 11.2382 11.2241 11.4515 11.5545 11.5339C11.8464 11.6067 12.1533 11.6067 12.4453 11.5339C12.7759 11.4514 13.0784 11.2375 13.6823 10.8105C13.6823 10.8105 17.1645 8.23366 19.1111 6.85714M4 15.2573V8.74302C4 7.78293 4 7.30253 4.19377 6.93583C4.36421 6.61326 4.63598 6.3512 4.97049 6.18685C5.35077 6 5.84897 6 6.84462 6H17.1557C18.1514 6 18.6485 6 19.0288 6.18685C19.3633 6.3512 19.636 6.61326 19.8064 6.93583C20 7.30217 20 7.78199 20 8.74021V15.2602C20 16.2184 20 16.6976 19.8064 17.0639C19.636 17.3865 19.3633 17.649 19.0288 17.8133C18.6489 18 18.152 18 17.1583 18H6.8417C5.84799 18 5.3504 18 4.97049 17.8133C4.63598 17.649 4.36421 17.3865 4.19377 17.0639C4 16.6972 4 16.2174 4 15.2573Z" stroke="#353535" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>');}
// if (!defined('SVG_MAIL')) {define('SVG_MAIL', '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.0005 6.68445C11.2924 6.68445 10.6002 6.89233 10.0114 7.28179C9.4226 7.67125 8.9637 8.2248 8.69271 8.87245C8.42173 9.5201 8.35083 10.2328 8.48897 10.9203C8.62712 11.6078 8.96811 12.2394 9.46883 12.7351C9.96954 13.2308 10.6075 13.5683 11.302 13.7051C11.9965 13.8419 12.7164 13.7717 13.3706 13.5034C14.0248 13.2351 14.584 12.7808 14.9774 12.198C15.3708 11.6151 15.5808 10.9298 15.5808 10.2288C15.5808 9.2888 15.2036 8.38727 14.5321 7.72258C13.8607 7.05788 12.95 6.68445 12.0005 6.68445ZM12.0005 12.001C11.6464 12.001 11.3003 11.8971 11.0059 11.7023C10.7115 11.5076 10.4821 11.2308 10.3466 10.907C10.2111 10.5832 10.1757 10.2269 10.2447 9.88309C10.3138 9.53932 10.4843 9.22355 10.7347 8.9757C10.985 8.72786 11.304 8.55907 11.6512 8.49069C11.9985 8.42231 12.3584 8.45741 12.6855 8.59154C13.0127 8.72567 13.2922 8.95282 13.4889 9.24425C13.6856 9.53569 13.7906 9.87832 13.7906 10.2288C13.7906 10.6988 13.602 11.1496 13.2663 11.4819C12.9306 11.8143 12.4753 12.001 12.0005 12.001Z" fill="#353535"/><path d="M12 22.634C11.2463 22.6378 10.5026 22.4628 9.83129 22.1236C9.15994 21.7845 8.58044 21.291 8.14132 20.6846C4.73018 16.0264 3 12.5245 3 10.2756C3 7.91264 3.94821 5.64643 5.63604 3.97555C7.32387 2.30466 9.61305 1.36597 12 1.36597C14.3869 1.36597 16.6761 2.30466 18.364 3.97555C20.0518 5.64643 21 7.91264 21 10.2756C21 12.5245 19.2698 16.0264 15.8587 20.6846C15.4196 21.291 14.8401 21.7845 14.1687 22.1236C13.4974 22.4628 12.7537 22.6378 12 22.634ZM12 3.30031C10.1315 3.30242 8.34005 4.03818 7.01878 5.34618C5.69752 6.65419 4.95429 8.42761 4.95216 10.2774C4.95216 12.0585 6.64654 15.3521 9.72203 19.5513C9.98312 19.9073 10.3256 20.197 10.7216 20.3968C11.1175 20.5966 11.5556 20.7008 12 20.7008C12.4444 20.7008 12.8825 20.5966 13.2784 20.3968C13.6744 20.197 14.0169 19.9073 14.278 19.5513C17.3535 15.3521 19.0478 12.0585 19.0478 10.2774C19.0457 8.42761 18.3025 6.65419 16.9812 5.34618C15.66 4.03818 13.8685 3.30242 12 3.30031Z" fill="#353535"/></svg>');}
// if (!defined('SVG_BREAD_BTN')) {define('SVG_BREAD_BTN', '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.39844 3.60254L5.70789 7.29309C5.31736 7.68361 5.31736 8.31678 5.70789 8.7073L9.39844 12.3979" stroke="#282828" stroke-width="2"/></svg>');}
// if (!defined('SVG_CHEVRON_TITLE_LINK')) {define('SVG_CHEVRON_TITLE_LINK', '<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13 6L24.2929 17.2929C24.6834 17.6834 24.6834 18.3166 24.2929 18.7071L13 30" stroke="#282828" stroke-width="3"/></svg>');}
// if (!defined('SVG_CHEVRON_DOC_DOWN')) {define('SVG_CHEVRON_DOC_DOWN', '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.59961 3.60242L10.2902 7.29297C10.6807 7.68349 10.6807 8.31666 10.2902 8.70718L6.59961 12.3977" stroke="#7E7E7E" stroke-width="2"></path></svg>');}

add_filter('wp_speculation_rules_configuration',function(){return null;});
add_filter('wp_img_tag_add_auto_sizes','__return_false');
add_action('after_setup_theme', function() { add_theme_support( 'html5', [ 'script', 'style' ] ); } );

add_theme_support('post-thumbnails');
add_image_size('size_400_400', 400, 400, true);
add_image_size('size_600_600', 600, 600, true);
register_nav_menus();

add_action('wp_enqueue_scripts', 'vinstor_th_scripts_style');
function sh_print($item) {
	echo '<pre>';
	print_r($item);
	echo '</pre>';
}
function vinstor_th_scripts_style() {
	wp_enqueue_script('swiper', TEMPLATE_URL . '/js/swiper-bundle.min.js', array('jquery'), null, true);
	wp_enqueue_script('fancybox', TEMPLATE_URL . '/js/fancybox.umd.js', array('jquery'), null, true);
	wp_enqueue_script('main', TEMPLATE_URL . '/js/main.js', array('jquery'), _S_VERSION, true);

	wp_enqueue_style('swiper-bundle', TEMPLATE_URL . '/css/swiper-bundle.min.css', array(), null, 'all');
	wp_enqueue_style('fancybox', TEMPLATE_URL . '/css/fancybox.css', array(), null, 'all');
	wp_enqueue_style('vinstor_th-style', get_stylesheet_uri(), array(), _S_VERSION);
}

add_filter('site_transient_update_plugins','filter_plugin_updates');
function filter_plugin_updates($value){
	unset($value->response['all-in-one-seo-pack/all_in_one_seo_pack.php']);
	return $value;
}

add_action('admin_head','admin_head');
function admin_head() {
	echo '<style type="text/css">#wpwrap #edittag{max-width:100%;}.term-description-wrap{display:none;}</style>';
}

// add_action('template_redirect','template_redirect');
// function template_redirect() {
// 	if(is_page(12)) {wp_safe_redirect(get_category_link(4), 301); exit;}
// }

function breadcrumbs($sep = ' / ', $args = array(), $l10n = array()) {
	static $inst;
	if (!$inst)
		$inst = new Breadcrumbs();
	if (is_array($sep)) {
		$args = $sep;
		$sep = isset($args['sep']) ? $args['sep'] : ' / ';
	}
	echo $inst->get_crumbs($sep, $l10n, $args);
}

// add_action('kama_breadcrumbs_home_after','add_tax_custom',10,5);
// function add_tax_custom($false,$linkpatt,$sep,$ptype,$q_obj){
// 	if(!is_search()){
// 		$data_taxs=array(
// 			'service' => 15,
// 		);
// 		foreach($data_taxs as $post_type=>$id_page){
// 			if(isset($ptype->name) && $ptype->name==$post_type){
// 				$page=get_post($id_page);
// 				if($q_obj->name==$post_type)
// 					return $home_after=sprintf($linkpatt,get_permalink($page),$page->post_title); 
// 				else
// 					return $home_after=sprintf($linkpatt,get_permalink($page),$page->post_title) . $sep;
// 			}
// 		}
// 	}
// }
function merge_numbers($num) {return str_replace([' ', '-', '(', ')'],'',(string) ($num ?? ''));}

function register_cars() {
	$post_labels = [
		'name'          => 'Автомобили',
		'singular_name' => 'Автомобиль',
		'add_new'       => 'Добавить новый',
		'add_new_item'  => 'Добавить новый автомобиль',
		'edit_item'     => 'Редактировать',
		'menu_name'     => 'Автомобили',

    'featured_image'        => 'Основное фото',
    'set_featured_image'    => 'Установить фото автомобиля',
    'remove_featured_image' => 'Удалить фото автомобиля',
    'use_featured_image'    => 'Использовать как фото автомобиля',
	];
	$post_args = [
		'labels'        => $post_labels,
		'public'        => true,
		'has_archive'   => 'catalog',
		'menu_position' => 5,
		'menu_icon'     => 'dashicons-car',
		'supports'      => ['title', 'editor', 'thumbnail'],
		'rewrite'       => ['slug' => 'catalog'],
		'show_in_rest'  => true,
		'capability_type' => 'post',
	];
	register_post_type('cars', $post_args);

	$taxonomies = [
		'cars_region' => ['name' => 'Регион','add'  => 'Добавить',],
		'cars_marka_model' => ['name' => 'Марка и модель','add'  => 'Добавить марку или модель',],
		'cars_engine' => ['name' => 'Двигатель','add'  => 'Добавить двигатель',],
		'cars_body' => ['name' => 'Кузов','add'  => 'Добавить кузов',],
		'cars_transmission' => ['name' => 'Коробка передач','add'  => 'Добавить коробку передач',],
		'cars_condition' => ['name' => 'Состояние','add'  => 'Добавить состояние',],
		'cars_actions' => ['name' => 'Популярность','add'  => 'Добавить',],
	];
	foreach ($taxonomies as $taxonomy => $labels) {
		register_taxonomy($taxonomy, ['cars'], [
			'labels' => [
				'name'          => $labels['name'],
				'singular_name' => $labels['name'],
				'menu_name'     => $labels['name'],
				'all_items'     => 'Все',
				'add_new_item'  => $labels['add'],
				'edit_item'     => 'Редактировать',
				'update_item'   => 'Обновить',
				'search_items'  => 'Поиск: ' . mb_strtolower($labels['name']),
				'not_found'     => 'Ничего не найдено',
			],
			'public'            => false,
			'hierarchical'      => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => false,
		]);
	}
}
add_action('init', 'register_cars');

function register_rewiews() {
	$post_labels = array(
		'name' => 'Отзывы',
		'singular_name' => 'Отзыв',
		'add_new' => 'Добавить',
		'add_new_item' => 'Добавить',
		'edit_item' => 'Редактировать',
		'menu_name' => 'Отзывы',
	);
	$post_args = array(
		'labels' => $post_labels,
		'public' => false,
		'show_ui' => true,
		'has_archive' => false,
		'menu_position' => 6,
		'menu_icon' => 'dashicons-feedback',
		'supports' => array('title', 'editor'),
		'rewrite' => array('slug' => 'rewiews'),
		'show_in_rest' => true,
		'capability_type' => 'post',
	);
	register_post_type('rewiews', $post_args);
}
add_action('init', 'register_rewiews');

add_action('template_redirect', function () {if (is_page(19)) nocache_headers();});

function get_car_param_tax($tax) {
	$terms = get_the_terms(get_the_ID(), $tax);
	return ($terms && !is_wp_error($terms)) ? implode(', ', wp_list_pluck($terms, 'name')) : '';
}

add_action('admin_head-post.php', 'cars_hide_parent_categories');
add_action('admin_head-post-new.php', 'cars_hide_parent_categories');
function cars_hide_parent_categories() {
    $screen = get_current_screen();
    if (!$screen || $screen->post_type !== 'cars') return;
		// Скрываем из редактирование автомобиля: Добавление родительской категории, Добавить категорию, Табы выбора "Все, Часто используемые"
    echo '<style>
			#newcars_engine_parent,#newcars_body_parent,#newcars_transmission_parent,#newcars_condition_parent,#newcars_region_parent,
			#cars_actions-adder,#cars_condition-adder,
			#cars_actions-tabs,#cars_condition-tabs
			{ display: none; }
		</style>';
}
