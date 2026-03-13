<?php

session_start();

require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$text = htmlspecialchars($data['text']);

$post_id = $data['post_id'];

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
INSERT INTO comments(content,user_id,post_id)
VALUES(?,?,?)
");

$stmt->execute([$text,$user_id,$post_id]);

echo "<p>$text</p>";