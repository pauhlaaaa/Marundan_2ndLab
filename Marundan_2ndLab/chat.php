<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "chat_app");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = $_POST['message'];
    $username = $_SESSION['username'];
    
 
    $query = "SELECT id FROM users WHERE username = '$username'";
    $result = $conn->query($query);
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    
   
    $query = "INSERT INTO messages (user_id, message) VALUES ($user_id, '$message')";
    $conn->query($query);
}


$query = "SELECT users.username, messages.message, messages.timestamp 
          FROM messages 
          JOIN users ON messages.user_id = users.id 
          ORDER BY messages.timestamp ASC";
$result = $conn->query($query);
?>

<h1>Chat Room</h1>
<form method="POST">
    <textarea name="message" placeholder="Type a message..." required></textarea><br>
    <button type="submit">Send</button>
</form>

<div>
    <?php while ($row = $result->fetch_assoc()): ?>
        <p><strong><?php echo $row['username']; ?>:</strong> <?php echo $row['message']; ?> <em><?php echo $row['timestamp']; ?></em></p>
    <?php endwhile; ?>
</div>

<a href="logout.php">Logout</a>
