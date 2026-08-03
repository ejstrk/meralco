<?php
// This script generates a new secure password hash for 'password123'.
// Run this once in your browser, then delete it for security.

$new_hash = password_hash('password123', PASSWORD_DEFAULT);

echo "<h2>Admin Password Reset Tool</h2>";
echo "<p>Copy the SQL command below and run it in phpMyAdmin:</p>";
echo "<textarea style='width: 100%; height: 100px;' readonly>" .
     "UPDATE users SET password = '" . $new_hash . "' WHERE username = 'admin';" .
     "</textarea>";
echo "<br><br><strong>Instructions:</strong>";
echo "<ol>";
echo "<li>Open <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a>.</li>";
echo "<li>Select the <code>electric_billing</code> database.</li>";
echo "<li>Click the <strong>SQL</strong> tab.</li>";
echo "<li>Paste the command above and click <strong>Go</strong>.</li>";
echo "<li>Now you can login with <strong>admin</strong> / <strong>password123</strong>.</li>";
echo "<li><strong>IMPORTANT:</strong> Delete this file (fix_admin.php) after you are done.</li>";
echo "</ol>";
?>
