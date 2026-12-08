<?php
session_start();
require_once "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_SESSION["useremail"];
    $currentPassword = $_POST["currentpassword"];
    $newPassword = $_POST["newPassword"];
    $confirmPassword = $_POST["confirm_newPassword"];

    // update the password for the user
    try {
        // retrieve the password (which is hashed)
        $stmt = $pdo->prepare(
        "SELECT userpassword FROM users WHERE useremail = :email");
        $stmt->bindParam(":email",$email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // verify the current password
        if (!$user || !password_verify($currentPassword, $user["userpassword"])) {
            die("Current password is incorrect. <a href='account.php'>Go back</a>");
        }

        // hash the new password and update the password!
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET userpassword = :password WHERE useremail = :email");
        $stmt->bindParam(":password", $newHash);
        $stmt->bindParam(":email",$email);
        $stmt->execute();
        header("refresh:3;url=account.php");
        echo "<h2>Password changed successfully!</h2>";
        echo "You'll be redirected back in 3 seconds.";
    }
    catch(PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
?>