<?php
session_start();
require 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin'){
die("Нет доступа");
}

if($_POST){

$title = $_POST['title'];
$content = $_POST['content'];

$image = "";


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
"INSERT INTO posts(title,content,image,user_id)
VALUES(?,?,?,?)"
);

$stmt->execute([
$title,
$content,
$image,
$_SESSION['user_id']
]);

header("Location: index.php");
exit;

}

include 'header.php';
?>

<div class="form-container">

<h2>Новый пост</h2>

<form method="POST" enctype="multipart/form-data">

<input name="title" placeholder="Заголовок" required>

<textarea name="content" placeholder="Текст поста" required></textarea>

<label>Загрузить изображение</label>

<input type="file" name="image">

<button>Опубликовать</button>

</form>

</div>

<?php include 'footer.php'; ?>