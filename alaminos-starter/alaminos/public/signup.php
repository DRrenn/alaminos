<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account – Municipality of Alaminos</title>
    <link rel="stylesheet" href="../assets/scss/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
</head>
<body class="register-body">

    <main class="register-wrapper">
        <div class="register-card">

            <!-- CARD TOP -->
            <div class="register-card-top">
                <div class="register-logo-circle">
                     <img src="assets/img/logoalaminos.jpg" alt="Municipality of Alaminos Logo">
                </div>
                <div class="register-brand-info">
                    <div class="register-brand-title">Municipality of Alaminos</div>
                    <div class="register-brand-sub">Laguna</div>
                </div>
                <div class="register-card-heading">Create your account</div>
            </div>

            <!-- FORM BODY -->
            <div class="register-form-body">

                <div class="register-field-row">
                    <div class="register-field-group">
                        <label class="register-field-label" for="reg-firstname">First Name <span class="register-required">*</span></label>
                        <input class="register-field-input" id="reg-firstname" name="first_name" type="text" placeholder="First name" autocomplete="given-name" required>
                    </div>
                    <div class="register-field-group">
                        <label class="register-field-label" for="reg-lastname">Last Name <span class="register-required">*</span></label>
                        <input class="register-field-input" id="reg-lastname" name="last_name" type="text" placeholder="Last name" autocomplete="family-name" required>
                    </div>
                </div>

                <div class="register-field-group">
                    <label class="register-field-label" for="reg-username">Username <span class="register-required">*</span></label>
                    <input class="register-field-input" id="reg-username" name="username" type="text" placeholder="Choose a username" autocomplete="username" required>
                </div>

                <div class="register-field-group">
                    <label class="register-field-label" for="reg-password">Password <span class="register-required">*</span></label>
                    <div class="register-input-wrap">
                        <input class="register-field-input register-has-icon" id="reg-password" name="password" type="password" placeholder="Create a password" autocomplete="new-password" required>
                        <button class="register-eye-btn" id="regTogglePw" type="button" aria-label="Show password">
                            <svg id="regEyeIcon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="register-field-group">
                    <label class="register-field-label" for="reg-confirm-password">Confirm Password <span class="register-required">*</span></label>
                    <div class="register-input-wrap">
                        <input class="register-field-input register-has-icon" id="reg-confirm-password" name="confirm_password" type="password" placeholder="Re-enter your password" autocomplete="new-password" required>
                        <button class="register-eye-btn" id="regToggleConfirm" type="button" aria-label="Show confirm password">
                            <svg id="regConfirmEyeIcon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <span class="register-match-msg" id="regMatchMsg"></span>
                </div>

                <button class="register-btn-submit" type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                    Create Account
                </button>

                <div class="register-divider">
                    <div class="register-divider-line"></div>
                    <span class="register-divider-text">already have an account?</span>
                    <div class="register-divider-line"></div>
                </div>

                <button class="register-btn-back" type="button" onclick="window.location.href='login.php'">
                    Sign In Instead
                </button>

            </div>

            <p class="register-footer-note">
                All fields marked <span class="register-required">*</span> are required. Registration is subject to approval by the General Services Office.
            </p>

        </div>
    </main>

    <footer class="register-page-footer">
        <p>&copy; 2025 Municipality of Alaminos, Laguna. All rights reserved.</p>
    </footer>

    <script>
        // Eye toggle helper
        function makeEyeToggle(btnId, inputId) {
            const btn   = document.getElementById(btnId);
            const input = document.getElementById(inputId);
            const eyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
            const eyeOff  = `<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;
            btn.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? eyeOff : eyeOpen;
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        }

        makeEyeToggle('regTogglePw', 'reg-password');
        makeEyeToggle('regToggleConfirm', 'reg-confirm-password');

        // Password match check
        const pwInput      = document.getElementById('reg-password');
        const confirmInput = document.getElementById('reg-confirm-password');
        const matchMsg     = document.getElementById('regMatchMsg');

        function checkMatch() {
            if (confirmInput.value === '') {
                matchMsg.textContent = '';
                matchMsg.className = 'register-match-msg';
                return;
            }
            if (pwInput.value === confirmInput.value) {
                matchMsg.textContent = '✓ Passwords match';
                matchMsg.className = 'register-match-msg register-match-ok';
            } else {
                matchMsg.textContent = '✗ Passwords do not match';
                matchMsg.className = 'register-match-msg register-match-error';
            }
        }

        pwInput.addEventListener('input', checkMatch);
        confirmInput.addEventListener('input', checkMatch);
    </script>

</body>
</html>