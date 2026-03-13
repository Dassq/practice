<?php

require 'db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT posts.*, users.name
FROM posts
JOIN users ON posts.user_id = users.id
WHERE posts.id=?
");

$stmt->execute([$id]);

$post = $stmt->fetch();

$stmt = $pdo->prepare("
SELECT comments.*, users.name
FROM comments
JOIN users ON comments.user_id = users.id
WHERE post_id=?
ORDER BY created_at DESC
");

$stmt->execute([$id]);

$comments = $stmt->fetchAll();

include 'header.php';

?>

<h1><?=$post['title']?></h1>

<p><?=$post['content']?></p>

<h3>Комментарии</h3>

<div id="comments">

<?php foreach($comments as $comment): ?>

<p>

<b><?=$comment['name']?></b>

<?=$comment['content']?>

</p>

<?php endforeach; ?>

</div>

<?php if(isset($_SESSION['user_id'])): ?>

<form id="commentForm">

<input type="hidden" id="post_id" value="<?=$id?>">

<textarea id="comment"></textarea>

<button type="submit">Отправить</button>

</form>

<?php else: ?>

<p>Чтобы оставить комментарий, войдите</p>

<?php endif; ?>

<?php include 'footer.php'; ?>