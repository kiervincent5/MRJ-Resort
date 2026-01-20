<?php

include 'FUNC/config.php';

session_start();
session_unset();
session_destroy();

header('location:index.php');

?>