// this is used in account.html

const changePasswordForm = document.getElementById("changePasswordForm");
const passwordInput = document.getElementById("password");
const newPasswordInput = document.getElementById("newPassword");
const confirm_newPasswordInput = document.getElementById("confirm_newPassword");

function chkPasswordMatch() {
  if (newPasswordInput.value !== confirm_newPasswordInput.value) {
    registerError.textContent = "Passwords do not match!";
    return false;
  }
  registerError.textContent = "";
  return true;
}

confirm_newPasswordInput.addEventListener("blur", chkPasswordMatch);

function chkPassword() {
  const password = newPasswordInput.value;

  // check length of password, should be 8 or more characterss
  if (password.length < 8) {
    registerError.textContent =
      "Your password is too short." + "\n" + "Please pick a longer password.";
    return false;
  }

  // check for capital letter
  if (!/[A-Z]/.test(password)) {
    registerError.textContent =
      "Your password has no capital letter.  \nPlease amend your password.";
    return false;
  }
  // check for special charac

  if (!/[^A-Za-z0-9]/.test(password)) {
    registerError.textContent =
      "Your password has no special character. \nPlease amend your password.";
    return false;
  }

  registerError.textContent = "";
  return true;
}

// when submitting, validate the form again
function validateForm() {
  if (!chkPasswordMatch()) {
    return false;
  }

  if (!chkPassword()) {
    return false;
  }

  return true;
}
