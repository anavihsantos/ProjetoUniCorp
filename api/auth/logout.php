<?php
session_start();
session_unset();
session_destroy();
header('Location: ../../index.html');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
exit;
?>