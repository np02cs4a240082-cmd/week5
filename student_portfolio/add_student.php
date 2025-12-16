<?php
include "header.php";
require "functions.php";

$message = "";

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = formatName($_POST["name"]);
        $email = $_POST["email"];
        $skills = cleanSkills($_POST["skills"]);

        if (empty($name) || !validateEmail($email)) {
            throw new Exception("Invalid name or email");
        }

        saveStudent($name, $email, $skills);
        $message = "Student added successfully";
    }
} catch (Exception $e) {
    $message = $e->getMessage();
}
?>

<h2>Add Student</h2>
<p><?php echo $message; ?></p>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Skills (comma separated):<br>
    <textarea name="skills" required></textarea><br><br>
    <button type="submit">Save</button>
</form>

<?php include "footer.php"; ?>
