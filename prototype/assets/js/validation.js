/**
 * File: validation.js
 * Purpose: Client-side validation for user registration and login forms.
 */
document.addEventListener('DOMContentLoaded', () => {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /**
     * Displays an inline error message below an input element.
     * @param {HTMLElement} inputEl
     * @param {string} message
     */
    function showError(inputEl, message) {
        inputEl.classList.add('input-error');
        const errorSpan = document.createElement('span');
        errorSpan.className = 'error-msg';
        errorSpan.textContent = message;
        inputEl.insertAdjacentElement('afterend', errorSpan);
    }

    /**
     * Clears all previous validation error messages and highlights from a form.
     * @param {HTMLFormElement} form
     */
    function clearErrors(form) {
        form.querySelectorAll('.error-msg').forEach((el) => el.remove());
        form.querySelectorAll('.input-error').forEach((el) => el.classList.remove('input-error'));
    }

    // Registration form validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (event) => {
            clearErrors(registerForm);
            let isValid = true;

            const username = registerForm.querySelector('[name="username"]');
            const email = registerForm.querySelector('[name="email"]');
            const password = registerForm.querySelector('[name="password"]');
            const role = registerForm.querySelector('[name="role_id"]');
            const regCode = registerForm.querySelector('[name="reg_code"]');

            if (!username.value.trim()) {
                showError(username, 'Username is required.');
                isValid = false;
            }

            if (!emailRegex.test(email.value.trim())) {
                showError(email, 'Please enter a valid email address.');
                isValid = false;
            }

            if (password.value.length < 8) {
                showError(password, 'Password must be at least 8 characters long.');
                isValid = false;
            }

            if (!role.value.trim()) {
                showError(role, 'Please select a role.');
                isValid = false;
            }

            if (!regCode.value.trim()) {
                showError(regCode, 'Registration code is required.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }

    // Login form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', (event) => {
            clearErrors(loginForm);
            let isValid = true;

            const email = loginForm.querySelector('[name="email"]');
            const password = loginForm.querySelector('[name="password"]');

            if (!emailRegex.test(email.value.trim())) {
                showError(email, 'Please enter a valid email address.');
                isValid = false;
            }

            if (!password.value) {
                showError(password, 'Password is required.');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    }
});