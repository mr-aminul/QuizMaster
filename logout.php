<?php

declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

logout_user();
session_start();
flash('success', 'You have been logged out.');
redirect('index.php');
