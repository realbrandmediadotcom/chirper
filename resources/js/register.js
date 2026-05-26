function setupPasswordToggle(buttonId, inputId) {
    const button = document.getElementById(buttonId);
    const input = document.getElementById(inputId);

    if (!button || !input) return;

    button.addEventListener("click", () => {
        const type = input.type === "password" ? "text" : "password";

        input.type = type;

        button.textContent = type === "password" ? "👁" : "🙈";
    });
}

/*
|--------------------------------------------------------------------------
| Register Page
|--------------------------------------------------------------------------
*/

setupPasswordToggle("toggleRegisterPassword", "registerPassword");
setupPasswordToggle("toggleConfirmRegisterPassword", "confirmRegisterPassword");

/*
|--------------------------------------------------------------------------
| Login Page
|--------------------------------------------------------------------------
*/

setupPasswordToggle("toggleLoginPassword", "loginPassword");

/*
|--------------------------------------------------------------------------
| Change Password Page
|--------------------------------------------------------------------------
*/

setupPasswordToggle("toggleChangeNewPassword", "ChangenewPassword");
setupPasswordToggle("toggleConfirmChangePassword", "confirmChangePassword");

/*
|--------------------------------------------------------------------------
| Edit Password Page
|--------------------------------------------------------------------------
*/

setupPasswordToggle("toggleEditNewPassword", "EditnewPassword");
setupPasswordToggle("toggleConfirmEditPassword", "confirmEditPassword");
