<!DOCTYPE HTML>
<?php
session_start();
 
$host     = "localhost";
$username = "root";
$password = "";
$dbname   = "info_data";
 
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
 
$error = "";
 
if (isset($_POST["submit"])) {
    $name = trim($_POST["name"]);
 
    if ($name === "") {
        $error = "Please enter your name.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM information WHERE name = :name LIMIT 1");
        $stmt->execute([':name' => $name]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
 
        if ($user) {
            $_SESSION['logged_in'] = true;
            $_SESSION['user_name'] = $user['name'];
            header("Location: information_form.php");
            exit();
        } else {
            $error = "Name not found";
        }
    }
}
?>
 
<html>
<head>
    <title>LOGIN</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="form-container">
        <h2>LOGIN</h2>
 
        <?php if ($error !== ""): ?>
            <div class="popup error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
 
        <form method="post" action="">
            <label>Name</label><br>
            <input type="text" name="name" required><br><br>
            <button type="submit" name="submit">Login</button>
        </form>
    </div>
</body>
</html>