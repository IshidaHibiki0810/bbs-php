<?php
$error = "";
$posts = [];
$nameValue = $_POST["name"] ?? "";
$commentValue = $_POST["comment"] ?? "";

// DB接続テスト
$dsn = "mysql:host=localhost;dbname=bbs_db;charset=utf8mb4";
$user = "root";
$password = "";

try {
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB接続エラー: " . $e->getMessage());
}


//フォーム送信時
if ($_SERVER["REQUEST_METHOD"] === "POST"){

    $name = trim($_POST["name"] ?? "");
    $comment = trim($_POST["comment"] ?? "");

    if ($name === "" || $comment === ""){
        $error = "名前とコメントを入力してください。";
    } elseif (mb_strlen($comment) > 50){
        $error = "コメントは50文字以内で入力してください。";
    } else {
        $stmt = $pdo -> prepare("INSERT INTO posts (name, comment, created_at) VALUES (:name, :comment, :created_at)");
        $stmt->execute([
            ":name" => $name,
            ":comment" => $comment,
            ":created_at" => date("Y-m-d H:i:s")
        ]);

        // 再読み込み対策
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }
}

//投稿一覧取得
$stmt = $pdo->query("SELECT * FROM posts ORDER BY id DESC");
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>簡易掲示板（ファイル保存）</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>簡易掲示板</h1>

<form method="post">
    <div>
        名前：<br>
        <input 
        type="text" 
        name="name"
        value="<?= htmlspecialchars($nameValue, ENT_QUOTES, 'UTF-8') ?>"
        >
    </div>
<br>
<div>
    コメント：<br>
    <textarea name="comment" rows="4" cols="40"><?= htmlspecialchars($commentValue, ENT_QUOTES, 'UTF-8') ?></textarea>
</div>
<br>
<button type="submit">投稿</button>
</form>

<?php if($error): ?>
    <p class="error"><?= $error ?></p>
<?php endif; ?>

<hr>

<h2>投稿一覧</h2>

<?php if (empty($posts)): ?>
    <p>まだ投稿はありません。</p>
<?php else: ?>
    <?php foreach (array_reverse($posts) as $post): ?>
        <?php if (!isset($post["name"], $post["comment"], $post["created_at"])) continue; ?>

        <div class="post">
            <strong><?= htmlspecialchars($post["name"], ENT_QUOTES, "UTF-8") ?></strong>
            <small>(<?= $post["created_at"] ?>)</small>
            <p><?= nl2br(htmlspecialchars($post["comment"], ENT_QUOTES, "UTF-8")) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>