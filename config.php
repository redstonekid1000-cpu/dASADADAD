<?php
// Let Render provide the database details via environment variables
define('DB_HOST', getenv('DB_HOST') ?: 'localhost'); 
define('DB_NAME', getenv('DB_NAME') ?: 'my_database');       
define('DB_USER', getenv('DB_USER') ?: 'root');            
define('DB_PASS', getenv('DB_PASS') ?: '');      

// Let Render provide the secret
define('API_SECRET', getenv('API_SECRET') ?: '1234');
?>
