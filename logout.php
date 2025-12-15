<?php
session_start();
session_unset();
session_destroy();
header("Location: ../Pages/LoginPages/login.html");
exit();
?>
