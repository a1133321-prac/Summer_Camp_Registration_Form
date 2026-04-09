<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Registration Success!</h2>";
    echo "<h3>Review your information:</h3>";
    
    // use htmlspecialchars() to predend XSS
    echo "Name: " . htmlspecialchars($_POST["Name"]) . "<br>";
    echo "ID: " . htmlspecialchars($_POST["ID"]) . "<br>";
    echo "Gender: " . htmlspecialchars($_POST["Gender"] ?? 'Not specified') . "<br>";
    echo "Phone: " . htmlspecialchars($_POST["phone"]) . "<br>";
    
    // handle multiple choice
    if (isset($_POST["Skills"])) {
        echo "Skills: " . htmlspecialchars($_POST["Skills"]) . "<br>";
    }

    echo "Email: " . htmlspecialchars($_POST["email"]) . "<br>";
    echo "Questions: " . nl2br(htmlspecialchars($_POST["questions"])) . "<br>";
    
    echo "<br><a href='login.php'>Logout and Back to Login</a>";
} else {
    header("Location: form.php");
    exit();
}
?>