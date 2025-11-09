<?php
require_once __DIR__ . '/../inc/auth.php';
session_destroy();
redirect('/login.php');
