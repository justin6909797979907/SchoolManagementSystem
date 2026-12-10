<?php

// Base URL
if (!defined('BASE_URL')) {
    define(
        'BASE_URL',
        rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\')
    );
}

// Config path
if (!defined('CONFIG_PATH')) {
    define('CONFIG_PATH', BASE_URL . '/config');
}
