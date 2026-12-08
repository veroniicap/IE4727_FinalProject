<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // hash the password for security 
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // check the password and email
    try {
        $stmt = $pdo->prepare(
            "SELECT u.userid, u.useremail, u.userpassword,
                    COALESCE(a.adminlevel, 0) AS adminlevel
             FROM users u
             LEFT JOIN adminusers a ON a.userid = u.userid
             WHERE u.useremail = :email"
        );
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["userpassword"])) {
            session_regenerate_id(true);
            $_SESSION["useremail"] = $user["useremail"];
            $_SESSION["adminlevel"] = (int)$user["adminlevel"];

            if ($_SESSION["adminlevel"] >= 1) {
                header("Location: adminpanel.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            // wrong email or password: go back to the login page with an error code
            header("Location: login.html?error=invalid");
            exit;
        }
    } catch (PDOException $e) {
        error_log("Login failed: " . $e->getMessage());   // keep the details in the server log
        header("Location: login.html?error=server");
        exit;
    }
}
