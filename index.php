<?php
require 'db.php';
session_start();

$stmt = $pdo->prepare("
SELECT posts.*, users.name 
FROM posts
JOIN users ON posts.user_id = users.id
ORDER BY posts.created_at DESC
");

$stmt->execute();
$posts = $stmt->fetchAll();

include 'header.php';
?>

<h1>Блог</h1>

<?php foreach($posts as $post): ?>

<div class="post">

<?php if(!empty($post['image'])): ?>

<img src="<?=$post['image']?>" class="post-image">

<?php endif; ?>

<div class="post-content">

<h2>
<a href="post.php?id=<?=$post['id']?>">
<?=htmlspecialchars($post['title'])?>
</a>
</h2>

<p>
<?=substr(htmlspecialchars($post['content']),0,200)?>...
</p>

<p class="meta">
Автор: <?=htmlspecialchars($post['name'])?> |
<?=$post['created_at']?>
</p>

<?php if(isset($_SESSION['role']) && $_SESSION['role']=="admin"): ?>

<a class="btn" href="edit_post.php?id=<?=$post['id']?>">Редактировать</a>

<?php endif; ?>

</div>

</div>

<?php endforeach; ?>

<?php include 'footer.php'; ?>