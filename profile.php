<?php
function createProfile($name, $role = "student", $status = "active") {
    echo "Name: $name<br>Role: $role<br>Status: $status<br><br>";
}

createProfile("Saistha");
createProfile("Nami", "teacher");
createProfile("Erica", "admin", "inactive");
?>