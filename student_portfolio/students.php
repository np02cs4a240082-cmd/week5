<?php
include "header.php";

if (file_exists("students.txt")) {
    $students = file("students.txt");

    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);

        echo "<p>";
        echo "<strong>Name:</strong> $name<br>";
        echo "<strong>Email:</strong> $email<br>";
        echo "<strong>Skills:</strong> " . implode(", ", explode(",", $skills));
        echo "</p><hr>";
    }
} else {
    echo "No student records found.";
}

include "footer.php";
?>
