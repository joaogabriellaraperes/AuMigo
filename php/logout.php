<?php
session_start();
session_unset();
session_destroy();
header("Location: /cachorro/index.php");
exit;
?>