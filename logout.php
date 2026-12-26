<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logoutUser();
session_start();                       // new empty session just to carry the message
setFlash('success', 'You have been logged out.');
redirect('login.php');
