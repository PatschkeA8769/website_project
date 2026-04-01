<?php
session_start();
session_destroy();
header('Location: http://localhost:8083/index.php');
exit;
?>