<?php
// Test password generation
echo "Password hash for 'admin123': " . password_hash('admin123', PASSWORD_DEFAULT);
echo "<br>";
echo "Verify test: " . (password_verify('admin123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi') ? 'PASS' : 'FAIL');
?>