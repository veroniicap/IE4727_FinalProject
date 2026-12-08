// this is used in register.html only!

// gets the inputs from the register.html
const registerForm = document.getElementById("registerForm");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirm_password");

const registerError = document.getElementById("registerError");

// email checker
function chkEmail(event) {
  // get the target node of the event
  var myEmail = event.currentTarget;

  // test the format of the input email address
  var pos = myEmail.value.search(/^[\w.-]+@(\w+.){1,3}\w{2,3}$/);

  if (pos != 0) {
    alert(
      "The email address you entered (" +
        myEmail.value +
        ") is invalid. \n" +
        "The correct form is: \n" +
        "username@domain.ext \n" +
        "Please check and amend your email address.",
    );
    myEmail.focus();
    myEmail.select();
    return false;
  }

  // check username, cannot start/end with a period or comma
  var username = myEmail.value.split("@")[0];

  if (
    username.charAt(0) === "." ||
    username.charAt(username.length - 1) == "." ||
    username.charAt(0) === "," ||
    username.charAt(username.length - 1) == ","
  ) {
    alert(
      "The email address you entered is invalid. Please ensure the username does not start or end with a period or comma.",
    );
    myEmail.focus();
    myEmail.select();
    return false;
  }
  return true;  
}

function chkPassword() {
  const password = passwordInput.value;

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

passwordInput.addEventListener("blur", chkPassword);

function chkPasswordMatch() {
  if (passwordInput.value !== confirmPasswordInput.value) {
    registerError.textContent = "Passwords do not match!";
    return false;
  }
  registerError.textContent = "";
  return true;
}

confirmPasswordInput.addEventListener("blur", chkPasswordMatch);

// when submitting, validate the form again
function validateForm() {
  if (!chkEmail({ currentTarget: emailInput })) {
    return false;
  }

  if (!chkPasswordMatch()) {
    return false;
  }

  if (!chkPassword()) {
    return false;
  }

  return true;
}

// show an error passed back from register.php
const messages = {
  exists: "An account with that email already exists. \nPlease login or use a different email."
};

const error = new URLSearchParams(window.location.search).get("error");

if (error && messages[error]) {
  registerError.textContent = messages[error];
  history.replaceState(null, "", "register.html");
}