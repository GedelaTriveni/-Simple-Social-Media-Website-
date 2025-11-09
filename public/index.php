<?php
require_once __DIR__ . '/../inc/auth.php';
if (current_user()) {
    redirect('/feed.php');
} else {
    redirect('/login.php');
}
