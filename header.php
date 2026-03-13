<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>My Blog</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav>

<div class="nav-container">

<a class="logo" href="index.php">MyBlog</a>

<div class="menu">

<a href="index.php">Главная</a>

<?php if(isset($_SESSION['user_id'])): ?>

<?php if($_SESSION['role']=='admin'): ?>

<a href="add_post.php">Новый пост</a>

<?php endif; ?>

<a href="logout.php">Выйти</a>

<?php else: ?>

<a href="login.php">Войти</a>
<a href="register.php">Регистрация</a>

<?php endif; ?>

</div>

</div>

</nav>

<div class="container">