<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    session_regenerate_id(true);
    $_SESSION['client_name'] = $name;
    setcookie('remember_name', $name, time() + 86400 * 30);

    header("Location: dashboard.php");
    exit;
}
?>

<form method="POST">
    Enter your name:
    <input type="text" name="name"
    value="<?php echo htmlspecialchars($_COOKIE['remember_name'] ?? ''); ?>"
    required>
    <button type="submit">Login</button>
</form>