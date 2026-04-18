<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>Login FINBISKU</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">

<div class="container mt-5 col-4">
    <h3 class="text-center">FINBISKU LOGIN</h3>
    <form method="POST">
        <input class="form-control mb-2" name="username" placeholder="Username">
        <input type="password" class="form-control mb-2" name="password" placeholder="Password">
        <button class="btn btn-primary w-100" name="login">Login</button>
    </form>

<?php
if(isset($_POST['login'])){
    $db = new Database();
    $u = $_POST['username'];
    $p = md5($_POST['password']);

    $q = $db->conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");
    if($q->num_rows > 0){
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
    } else {
        echo "<div class='alert alert-danger mt-2'>Login gagal</div>";
    }
}
?>
</div>
</body>
</html>