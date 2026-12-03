<?php
/**
 * destroys the active user session and redirects to the public landing page
 */
require_once __DIR__ . '/classes/Auth.php';
Auth::logout();
