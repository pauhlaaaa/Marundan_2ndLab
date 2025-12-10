<?php
session_start();

$conn = new mysqli("localhost", "root", "", "chat_app");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $_SESSION['username'] = $username;
        header("Location: chat.php");
        exit();
    } else {
        echo "Invalid login credentials.";
    }
}
?>
<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
