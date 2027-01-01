<?php
session_set_cookie_params(array("httponly" => true, "samesite" => "Lax"));
session_start();
require "conn.php";

$error = "";
if (isset($_POST['login'])) {
    // Look up the account by username
    $username = trim($_POST['username']);
    $stmt = mysqli_prepare($connection, "SELECT username, password, role FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $user, $hash, $role);

    // Compare the typed password with the stored hash
    if (mysqli_stmt_fetch($stmt) && password_verify($_POST['password'], $hash)) {
        session_regenerate_id(true); // new session ID after login
        $_SESSION['username'] = $user;
        $_SESSION['role'] = $role;
        header("Location: index.php");
        exit();
    }
    $error = "Wrong username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Log in</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <main class="container narrow">
    <section class="form-section">
      <h2>Inventory Manager</h2>
      <form class="item-form" method="POST">
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />
        <button type="submit" name="login">Log in</button>
      </form>
      <p class="error-text"><?php echo htmlspecialchars($error); ?></p>
    </section>
  </main>
</body>
</html>
