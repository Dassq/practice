<?php
session_start();
require 'db.php';


if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
die("Нет доступа");
}


$id = $_GET['id'] ?? 0;


$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);

$post = $stmt->fetch();

if(!$post){
die("Пост не найден");
}


if($_POST){

$title = $_POST['title'];
$content = $_POST['content'];

$image = $post['image'];


if(isset($_FILES['image']) && $_FILES['image']['name']){

$filename = time() . "_" . $_FILES['image']['name'];

$uploadPath = "uploads/" . $filename;

move_uploaded_file(
$_FILES['image']['tmp_name'],
$uploadPath
);

$image = $uploadPath;

}


$stmt = $pdo->prepare(
"UPDATE posts SET title=?, content=?, image=? WHERE id=?"
);

$stmt->execute([
$title,
$content,
$image,
$id
]);

header("Location: index.php");
exit;

}

include 'header.php';
?>

<div class="form-container">

<h2>Редактировать пост</h2>

<form method="POST" enctype="multipart/form-data">

<label>Заголовок</label>

<input name="title" value="<?=htmlspecialchars($post['title'])?>" required>

<label>Текст</label>

<textarea name="content" required><?=htmlspecialchars($post['content'])?></textarea>

<?php if($post['image']): ?>

<p>Текущее изображение:</p>

<img src="<?=$post['image']?>" style="max-width:300px;">

<?php endif; ?>

<label>Новое изображение</label>

<input type="file" name="image">

<button>Сохранить изменения</button>

</form>

</div>

<?php include 'footer.php'; ?>