<?php
echo "<h2>PHP Info</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Extension dir: " . ini_get('extension_dir') . "<br>";

echo "<h2>Loaded Configuration</h2>";
phpinfo(INFO_CONFIGURATION);

echo "<h2>MySQLi Detailed Check</h2>";
if (extension_loaded('mysqli')) {
    echo "✓ MySQLi extension is loaded<br>";
    
    // Test connection
    $link = @mysqli_connect('mysql', 'user', 'password', 'app_web1');
    if ($link) {
        echo "✓ MySQL connection successful<br>";
        echo "Server version: " . mysqli_get_server_info($link) . "<br>";
        mysqli_close($link);
    } else {
        echo "✗ MySQL connection failed: " . mysqli_connect_error() . "<br>";
    }
} else {
    echo "✗ MySQLi extension NOT loaded<br>";
    
    // Try manual load
    $ext_path = ini_get('extension_dir') . '/mysqli.so';
    echo "Trying to load from: " . $ext_path . "<br>";
    if (file_exists($ext_path)) {
        if (dl($ext_path)) {
            echo "✓ Manually loaded mysqli successfully<br>";
        } else {
            echo "✗ Manual load failed<br>";
        }
    } else {
        echo "✗ Extension file not found<br>";
    }
}
?>