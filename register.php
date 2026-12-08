<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // hash the password for security ??
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // insert the user into the user database
    try {
        // check if the email is alr in the database
        $stmt = $pdo->prepare("SELECT userid FROM users WHERE useremail = :email");
        $stmt->execute([":email" => $email]);

        if ($stmt->fetch()) {
            header("Location: register.html?error=exists");
            exit;
        }

        $stmt = $pdo->prepare(
            "INSERT INTO users (useremail, userpassword)
            VALUES (:email,:password)"
        );
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed_password);
        $stmt->execute();
        echo "<h2>Registration successful!</h2>";
        echo "You'll be redirected to login page in 3 seconds";
        header("refresh:3;url=login.html");
    } catch (PDOException $e) {
        error_log("Register failed: " . $e->getMessage());   // details stay in the server log
        echo "Sorry, something went wrong. Please try again later.";
    }
}
