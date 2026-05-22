document.addEventListener('DOMContentLoaded', function() {

    const form = document.getElementById('regForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {

        const login    = document.querySelector('input[name="login"]').value;
        const password = document.querySelector('input[name="password"]').value;
        const fio      = document.querySelector('input[name="fio"]').value;
        const phone    = document.querySelector('input[name="phone"]').value;
        const email    = document.querySelector('input[name="email"]').value;

        if (!login || !password || !fio || !phone || !email) {
            alert('Заполните все поля!');
            e.preventDefault();
            return;
        }

        if (!/^[a-zA-Z0-9]+$/.test(login)) {
            alert('Логин — только латиница и цифры!');
            e.preventDefault();
            return;
        }

        if (login.length < 6) {
            alert('Логин минимум 6 символов!');
            e.preventDefault();
            return;
        }

        if (password.length < 8) {
            alert('Пароль минимум 8 символов!');
            e.preventDefault();
            return;
        }

        if (!/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/.test(phone)) {
            alert('Телефон в формате +7(999)000-00-00');
            e.preventDefault();
            return;
        }
    });

    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            let val = this.value.replace(/\D/g, '');
            if (val.length > 11) val = val.slice(0, 11);
            let result = '';
            if (val.length >= 1) result = '+7';
            if (val.length >= 2) result += '(' + val.slice(1, 4);
            if (val.length >= 5) result += ')' + val.slice(4, 7);
            if (val.length >= 8) result += '-' + val.slice(7, 9);
            if (val.length >= 10) result += '-' + val.slice(9, 11);
            this.value = result;
        });
    }

});
