import '../styles/main.css';
import { initHeader } from './header';
import { initBackToTop } from './back-to-top';

document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initBackToTop();
});