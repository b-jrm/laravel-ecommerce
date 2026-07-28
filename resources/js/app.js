import './bootstrap';
// import 'flowbite';
// import Swiper from 'swiper/bundle';

import Alpine from 'alpinejs';
import focus from '@alpinejs/focus'

window.Alpine = Alpine;

Alpine.plugin(focus);

// Store Data Global With Alpine Js
// Alpine.store('ecommerce', {
//     example: 'tienda-alpine',
//     items: ['first', 'second', 'third'],
//     // Code ETC ...
// });

Alpine.start();
