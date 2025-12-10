<?php

$conn = new mysqli("localhost", "root", "", "chat_app");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
 
    if (!empty($username) && !empty($password)) {
     
        $query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if ($conn->query($query) === TRUE) {
            echo "Registration successful. <a href='login.php'>Login here</a>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
</form>
