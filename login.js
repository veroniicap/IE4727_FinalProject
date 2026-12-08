// this is used in login.html only!

// gets the inputs from the login.html
const loginForm = document.getElementById("loginForm");
const emailInput = document.getElementById("email");
const passwordInput = document.getElementById("password");
const loginError = document.getElementById("loginError")

loginForm.addEventListener("submit", async function (e) {
    e.preventDefault;
    loginError.textContent = "";

    const email = emailInput.value.trim();
    const password = passwordInput.value;

    // if either the email or the password is empty, the website
    // will prompt the user to fill it in.
    if (email === "" || password === "") {
        loginError.textContent = "Please enter your email and password.";
        return;
    }


    // if the email and password is filled, the code will try to log
    // the user in. NEED TO CHECK HOW TO KEEP THE USER LOGGED IN!
    try {
        // need to compare input with the SQL database! INSERT HERE
        
        if (result.success) {
            window.location.href = "adminpanel.php";
        } else {
            loginError.textContent = result.message;
        }
    }

    catch (err) {
        loginError.textContent = "Something went wrong. Please try again."
    }
});