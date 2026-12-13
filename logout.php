<?php
require_once __DIR__ . '/includes/init.php';

$_SESSION = [];
session_destroy();
session_start();

redirect_with_message('index.php', 'You have been logged out.');

