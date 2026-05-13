document.addEventListener("DOMContentLoaded", function () {

    // ===== БЛОКИРОВКА КНОПОК ФОРМ ПРИ ОТПРАВКЕ =====
    const forms = document.querySelectorAll("form");
    forms.forEach(form => {
        form.addEventListener("submit", (e) => {
            // Не блокируем, если это не основные формы (чтобы не ломать PHP)
            const button = form.querySelector("button[type='submit']");
            if (button) {
            button.disabled = true;
            button.textContent = "Отправка...";
        }
        });
    });

    // ===== ФУНКЦИОНАЛ ФОРМ ВХОДА/РЕГИСТРАЦИИ =====
    const loginBtn = document.getElementById('login-btn');
    const registerBtn = document.getElementById('register-btn');
    const loginForm = document.getElementById('login-form');
    const registerForm = document.getElementById('register-form');
    const closeLogin = document.getElementById('close-login');
    const closeRegister = document.getElementById('close-register');
    const showRegister = document.getElementById('show-register');
    const showLogin = document.getElementById('show-login');

    if (loginBtn) loginBtn.addEventListener('click', () => loginForm.style.display = 'flex');
    if (registerBtn) registerBtn.addEventListener('click', () => registerForm.style.display = 'flex');

    // Кнопки "Заказать услугу" (используем делегирование)
    document.body.addEventListener('click', function(e) {
        if (e.target.classList.contains('vxod-btn') || e.target.closest('.vxod-btn')) {
            // Находим родительскую кнопку, если клик был по вложенному элементу
            const btn = e.target.closest('.vxod-btn');
            if (btn && btn.id !== 'login-btn' && btn.id !== 'register-btn') {
                loginForm.style.display = 'flex';
            }
        }
    });

    if (closeLogin) closeLogin.addEventListener('click', () => loginForm.style.display = 'none');
    if (closeRegister) closeRegister.addEventListener('click', () => registerForm.style.display = 'none');

    if (showRegister) {
        showRegister.addEventListener('click', (e) => {
            e.preventDefault();
            loginForm.style.display = 'none';
            registerForm.style.display = 'flex';
        });
    }
    if (showLogin) {
        showLogin.addEventListener('click', (e) => {
            e.preventDefault();
            registerForm.style.display = 'none';
            loginForm.style.display = 'flex';
        });
    }

    // Закрытие форм при клике вне формы
    window.addEventListener('click', (e) => {
        if (e.target === loginForm) loginForm.style.display = 'none';
        if (e.target === registerForm) registerForm.style.display = 'none';
    });

    // ===== АНИМАЦИЯ СЧЕТЧИКА СТАТИСТИКИ =====
    function animateCounter() {
        const counters = document.querySelectorAll('.stat-number');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-count');
            if (!target) return; // Пропускаем, если нет data-count
            const updateCounter = () => {
                const current = +counter.innerText;
                const increment = target / 50; // Плавность
                if (current < target) {
                    counter.innerText = Math.ceil(current + increment);
                    setTimeout(updateCounter, 20);
                } else {
                    counter.innerText = target;
                    counter.classList.add('animated');
                }
            };
            updateCounter();
        });
    }

    function isElementInViewport(el) {
        if (!el) return false;
        const rect = el.getBoundingClientRect();
        return (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.bottom >= 0
        );
    }

    function handleScroll() {
        const statsSection = document.querySelector('.about-stats');
        if (statsSection && isElementInViewport(statsSection)) {
            animateCounter();
            window.removeEventListener('scroll', handleScroll);
        }
    }

    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Проверить при загрузке

    // ===== ПЛАВНАЯ ПРОКРУТКА К ЯКОРЯМ =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            e.preventDefault();
            const targetElement = document.querySelector(href);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
});