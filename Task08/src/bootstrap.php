<?php

declare(strict_types=1);


date_default_timezone_set('Europe/Moscow');

define('DATABASE_PATH', dirname(__DIR__) . '/data/sto.db');
define('INIT_SCRIPT_PATH', dirname(__DIR__) . '/data/db_init.sql');

const SLOT_STEP_MINUTES = 15;

require __DIR__ . '/helpers.php';
require __DIR__ . '/database.php';
require __DIR__ . '/validation.php';
