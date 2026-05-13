<?php
require 'auth.php';
logout();
header('Location: index.php');
exit;
