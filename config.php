<?php
// ==== EDIT THESE ====
// Get these from InfinityFree control panel -> MySQL Databases
define('DB_HOST', 'sqlXXX.infinityfree.com'); // your MySQL hostname
define('DB_NAME', 'epiz_XXXXXXXX_chat');       // your database name
define('DB_USER', 'epiz_XXXXXXXX');            // your MySQL username
define('DB_PASS', 'your_mysql_password');      // your MySQL password

// A secret shared ONLY between this site and your Python bot.
// Make this a long random string. Do NOT reuse it anywhere else.
define('API_SECRET', '1234');
// =====================

function get_db() {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    return $pdo;
}
