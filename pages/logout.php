<?php
session_start();
session_destroy();
header('Location: /CSE370_cineportal_project/index.php');
exit;
