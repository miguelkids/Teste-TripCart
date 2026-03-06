<?php
echo "<h1>PHP Environment Check</h1>";
echo "<b>PHP Version:</b> " . phpversion() . "<br>";
echo "<b>Loaded php.ini:</b> " . php_ini_loaded_file() . "<br>";
echo "<b>Extension Dir:</b> " . ini_get('extension_dir') . "<br>";
echo "<b>PDO Drivers:</b> <pre>" . print_r(PDO::getAvailableDrivers(), true) . "</pre>";
echo "<b>Loaded Extensions:</b> <pre>" . print_r(get_loaded_extensions(), true) . "</pre>";
echo "<b>PATH Variable:</b> <pre>" . getenv('PATH') . "</pre>";
echo "<b>System Time:</b> " . date('Y-m-d H:i:s') . "<br>";
