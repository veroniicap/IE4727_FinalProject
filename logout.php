<?php
session_start();
session_destroy();
header("Location: login.html"); // redirect to the login page after logging out
exit;
?>