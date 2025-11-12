<?php
$password = '123456';
$stored_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

echo "Testing password verification:<br>";
echo "Password: " . $password . "<br>";
echo "Stored Hash: " . $stored_hash . "<br>";

if (password_verify($password, $stored_hash)) {
    echo "✅ SUCCESS: Password verification works!";
} else {
    echo "❌ FAILED: Password verification failed!";
}
?>