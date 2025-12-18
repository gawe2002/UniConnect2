<?php
session_start();
session_destroy();
header("Location: tutor_signin.html");
?>
