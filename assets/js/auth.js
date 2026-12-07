document.addEventListener("DOMContentLoaded", () => {

    // =====================================
    // PASSWORD VISIBILITY
    // =====================================

    function setupPasswordToggle(inputId, buttonId) {

        const input = document.getElementById(inputId);
        const button = document.getElementById(buttonId);

        button?.addEventListener("click", () => {

            if (!input) return;

            const show = input.type === "password";

            input.type = show ? "text" : "password";

            button.innerHTML = show
                ? '<i class="bi bi-eye-slash"></i>'
                : '<i class="bi bi-eye"></i>';

            button.setAttribute(
                "aria-label",
                show ? "Hide password" : "Show password"
            );

        });

    }

    setupPasswordToggle("password", "togglePassword");

    setupPasswordToggle(
        "confirmPassword",
        "toggleConfirmPassword"
    );


    // =====================================
    // LOGIN
    // =====================================

    const login = document.getElementById("login-form");

    login?.addEventListener("submit", async e => {

        e.preventDefault();

        const data = Object.fromEntries(new FormData(login));

        const button = document.getElementById("loginButton");
        const original = button?.innerHTML;

        try {

            if (button) {
                button.disabled = true;
                button.innerHTML = `
                    <span>Signing in...</span>
                    <span class="spinner-border spinner-border-sm"></span>
                `;
            }

            const result = await API.login(data);

            localStorage.setItem(
                "cb-demo-user",
                JSON.stringify(result.user || { email: data.email })
            );

            location.href = "index.html";

        } catch (err) {

            UI.message(
                "form-message",
                err.message || "Login failed."
            );

            if (button) {
                button.disabled = false;
                button.innerHTML = original;
            }

        }

    });


    // =====================================
    // REGISTER
    // =====================================

    const register = document.getElementById("register-form");

    register?.addEventListener("submit", async e => {

        e.preventDefault();

        const data = Object.fromEntries(new FormData(register));

        const button = document.getElementById("registerButton");
        const original = button?.innerHTML;

        // Validate password match
        if (data.password !== data.confirmPassword) {

            UI.message(
                "form-message",
                "Passwords do not match."
            );

            return;

        }

        // Remove confirmation field before sending to API
        delete data.confirmPassword;

        try {

            if (button) {
                button.disabled = true;
                button.innerHTML = `
                    <span>Creating account...</span>
                    <span class="spinner-border spinner-border-sm"></span>
                `;
            }

            const result = await API.register(data);

            localStorage.setItem(
                "cb-demo-user",
                JSON.stringify(
                    result.user || {
                        name: data.name,
                        email: data.email
                    }
                )
            );

            location.href = "index.html";

        } catch (err) {

            UI.message(
                "form-message",
                err.message || "Registration failed."
            );

            if (button) {
                button.disabled = false;
                button.innerHTML = original;
            }

        }

    });

});