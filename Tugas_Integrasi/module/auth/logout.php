<?php

$auth = new Auth($conn);
$auth->logout();

header("Location: " . BASE_URL . "/auth/login");
exit;

?>