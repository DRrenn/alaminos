<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Municipality of Alaminos</title>
    <link rel="stylesheet" href="../assets/scss/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
</head>
<body class="login-body">

    <main class="login-wrapper">
        <div class="login-card">

            <!-- CARD TOP -->
            <div class="login-card-top">
                <div class="login-logo-circle">
                    <img src="assets/img/logoalaminos.jpg" alt="Municipality of Alaminos Logo">
                </div>
                <div class="login-brand-info">
                    <div class="login-brand-title">Municipality of Alaminos</div>
                    <div class="login-brand-sub">Laguna</div>
                </div>
                <div class="login-card-heading">Sign in to your account</div>
            </div>

            <!-- FORM BODY -->
            <div class="login-form-body">

                <div class="login-field-group">
                    <label class="login-field-label" for="login-username">Username <span class="login-required">*</span></label>
                    <input class="login-field-input" id="login-username" name="username" type="text" placeholder="Enter your username" autocomplete="username" required>
                </div>

                <div class="login-field-group">
                    <label class="login-field-label" for="login-password">Password <span class="login-required">*</span></label>
                    <div class="login-input-wrap">
                        <input class="login-field-input login-has-icon" id="login-password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button class="login-eye-btn" id="loginTogglePw" type="button" aria-label="Show password">
                            <svg id="loginEyeIcon" xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <a href="#" class="login-forgot-link">Forgot password?</a>
                </div>

                <button class="login-btn-submit" type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Sign In
                </button>


            </div>

            <p class="login-footer-note">
                Access is restricted to authorized personnel of the Municipality of Alaminos.
            </p>

        </div>
    </main>

    <footer class="login-page-footer">
        <p>&copy; 2025 Municipality of Alaminos, Laguna. All rights reserved.</p>
    </footer>

    <script>
        const loginTogglePw = document.getElementById('loginTogglePw');
        const loginPwInput  = document.getElementById('login-password');
        const loginEyeIcon  = document.getElementById('loginEyeIcon');

        const eyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
        const eyeOff  = `<svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

        loginTogglePw.addEventListener('click', () => {
            const show = loginPwInput.type === 'password';
            loginPwInput.type = show ? 'text' : 'password';
            loginTogglePw.innerHTML = show ? eyeOff : eyeOpen;
            loginTogglePw.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    </script>

</body>
</html>