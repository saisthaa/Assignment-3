<?php
$email = "SAISTHA.pradhan@EXAMPLE.com";
echo "Original: $email<br>";

$cleaned = strtolower(trim($email));
echo "Cleaned: $cleaned<br>";

if (strpos($cleaned, "@") !== false) {
    echo "Valid email format<br>";
    list($username, $domain) = explode("@", $cleaned);
    echo "Username: $username<br>";
    echo "Domain: $domain";
} else {
    echo "Invalid email format";
}
?>