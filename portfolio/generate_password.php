<?php
// Generate correct password hash
$password = '123456';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>Password Hash Generator</h2>";
echo "Plain Password: " . $password . "<br>";
echo "Hashed Password: " . $hashed_password . "<br>";
echo "Hash Length: " . strlen($hashed_password) . " characters<br>";

// Test verification
if (password_verify($password, $hashed_password)) {
    echo "✅ VERIFICATION: Password matches the hash!<br>";
} else {
    echo "❌ VERIFICATION: Password does NOT match the hash!<br>";
}

// Test the old hash
$old_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
echo "<br>Testing old hash: " . $old_hash . "<br>";
if (password_verify($password, $old_hash)) {
    echo "✅ OLD HASH: Password matches!<br>";
} else {
    echo "❌ OLD HASH: Password does NOT match!<br>";
}
?>