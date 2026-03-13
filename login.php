<?php
session_start();
require 'db.php';

if($_POST){

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);

$user = $stmt->fetch();

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];

header("Location: index.php");

}else{
echo "Неверный логин";
}

}
?>

<link rel="stylesheet" href="style.css">

<div class="form-container">

<h2>Вход</h2>

<form method="POST">

<input name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Пароль" required>

<button>Войти</button>

</form>

</div>