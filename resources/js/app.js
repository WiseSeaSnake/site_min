import './bootstrap';                       // axios-настройка Laravel (не путать с Bootstrap CSS!)
import * as bootstrap from 'bootstrap';     // JS Bootstrap (dropdown, tooltip, modal, ...)
import 'bootstrap-icons/font/bootstrap-icons.css'; // иконки

// Делаем bootstrap доступным глобально (для inline-скриптов в Blade)
window.bootstrap = bootstrap;
