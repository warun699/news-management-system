<?php
require __DIR__ . '/includes/app.php';
requirePost();

// Rotate to a fresh anonymous session for the sign-out message.
$_SESSION = [];
session_regenerate_id(true);
flash('success', 'You are signed out.');
redirect('index.php');
