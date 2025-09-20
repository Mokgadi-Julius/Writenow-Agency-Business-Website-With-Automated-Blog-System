<?php
session_start();
session_destroy();
header('Location: login.php');  // Notice it's login.php not login.php
exit();
?>