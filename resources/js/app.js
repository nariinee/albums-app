// Импорт Bootstrap
import * as bootstrap from 'bootstrap';

// Делаем Bootstrap глобально доступным
window.bootstrap = bootstrap;

// Инициализация Bootstrap при загрузке DOM
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация tooltips
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltips].map(el => new bootstrap.Tooltip(el));
    
    // Инициализация popovers
    const popovers = document.querySelectorAll('[data-bs-toggle="popover"]');
    [...popovers].map(el => new bootstrap.Popover(el));


    // Инициализация всех модальных окон
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        new bootstrap.Modal(modal);
    });
    
    // Автоматическое скрытие alert через 5 секунд
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Обработка форм с подтверждением
    const confirmForms = document.querySelectorAll('form[data-confirm]');
    confirmForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });
    
    // Toast уведомление
    const loadToast = document.getElementById('loadToast');
    if (loadToast) {
        const toast = new bootstrap.Toast(loadToast);
        const loadButton = document.querySelector('.btn-load');
        if (loadButton) {
            loadButton.addEventListener('click', () => toast.show());
        }
    }
    
    console.log('🎵 Albums App: Bootstrap 5 initialized!');
});