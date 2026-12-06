// Mobile menu toggle
var toggle = document.getElementById('navToggle');
var nav = document.getElementById('mainNav');

if (toggle && nav) {
    toggle.addEventListener('click', function () {
        nav.classList.toggle('open');
    });
}

// Ask before submitting any form that has a data-confirm message
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});
