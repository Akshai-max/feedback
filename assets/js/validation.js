document.addEventListener('DOMContentLoaded', () => {
    const forms = [
        document.getElementById('registerForm'),
        document.getElementById('loginForm'),
        document.getElementById('feedbackForm')
    ].filter(Boolean);

    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            if (!form.checkValidity()) {
                e.preventDefault();
                form.reportValidity();
            }
        });
    });
});

