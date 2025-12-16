<?php
include "header.php";
require "functions.php";

$message = "";

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fileName = uploadPortfolioFile($_FILES["portfolio"]);
        $message = "File uploaded successfully: " . $fileName;
    }
} catch (Exception $e) {
    $message = $e->getMessage();
}
?>

<h2>Upload Portfolio</h2>
<p><?php echo $message; ?></p>

<form method="post" enctype="multipart/form-data">
    Select File:
    <input type="file" name="portfolio" required><br><br>
    <button type="submit">Upload</button>
</form>

<?php include "footer.php"; ?>
