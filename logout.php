<?php
<<<<<<< HEAD
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit();
?>
=======
require_once './auth.php';

logout_user();
header('Location: index.php');
exit();
>>>>>>> 78f4d48 (Preparar projeto para Vercel com TiDB)
