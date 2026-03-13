<?php
require 'db.php';

if($_POST){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
"INSERT INTO users(name,email,password) VALUES(?,?,?)"
);

$stmt->execute([$name,$email,$hash]);

header("Location: login.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-container">

<h2>Регистрация</h2>

<form method="POST">

<input name="name" placeholder="Имя" required>

<input name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Пароль" required>

<button>Зарегистрироваться</button>

</form>

</div>