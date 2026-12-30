<?php

echo "PHP Version: " . PHP_VERSION . "<br>";
echo "PHP.ini: " . php_ini_loaded_file() . "<br>";
echo "Extension dir: " . ini_get('extension_dir') . "<br>";

echo "<br>PDO Drivers:<br>";
print_r(PDO::getAvailableDrivers());

echo "<br>PDO MySQL loaded: ";
var_dump(extension_loaded('pdo_mysql'));

echo "<br>MySQLi loaded: ";
var_dump(extension_loaded('mysqli'));

echo "<br>PHP Modules:<br>";
phpinfo(INFO_MODULES);