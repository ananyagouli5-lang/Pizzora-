<?php
session_start();//destroys session and logout
session_destroy();
header("Location: login.php");
exit();
?>