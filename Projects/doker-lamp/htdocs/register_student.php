<?php

// エラーを画面に表示
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'mysql';
$username = 'data_user';
$password = 'data';
$database = 'data_master';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"] ?? '';
    $class_id = $_POST["class_id"] ?? '';

    $name = trim($name);
    $class_id = filter_var($class_id, FILTER_VALIDATE_INT);

    if (empty($name)) {
        die("名前を入力してください");
    }

    if ($class_id === false) {
        die("class_idを正しく入力してください");
    }

    try {

        // データベースへ接続
        $pdo = new PDO(
            "mysql:host=$host;dbname=$database;charset=utf8mb4",
            $username,
            $password
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        // 学生を登録
        $sql = "INSERT INTO students (student_name, class_id)
                VALUES (:student_name, :class_id)";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam(
            ':student_name',
            $name,
            PDO::PARAM_STR
        );

        $stmt->bindParam(
            ':class_id',
            $class_id,
            PDO::PARAM_INT
        );

        $stmt->execute();

        // 自動採番されたIDを取得
        $student_id = $pdo->lastInsertId();

        echo "登録成功！<br>";
        echo "Student ID: " . htmlspecialchars($student_id) . "<br>";
        echo "名前: " . htmlspecialchars($name) . "<br>";
        echo "Class ID: " . htmlspecialchars($class_id) . "<br>";

        echo "<br>";

        echo '<a href="register_form.html">学生を登録する</a><br>';
        echo '<a href="display_students.php">学生一覧を見る</a>';

    } catch (PDOException $e) {

        echo "データベースエラー：<br>";
        echo htmlspecialchars($e->getMessage());

    } finally {

        $pdo = null;
    }

} else {

    echo "POSTでアクセスしてください";
}

?>