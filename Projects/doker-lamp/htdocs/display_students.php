<?php

$host = 'mysql';
$username = 'data_user';
$password = 'data';
$database = 'data_master';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // 学生一覧を取得
    $sql = "SELECT student_id, student_name, class_id
            FROM students
            ORDER BY student_id";

    $stmt = $pdo->query($sql);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die("データベース接続エラー: " . htmlspecialchars($e->getMessage()));

}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>学生一覧</title>
</head>

<body>

<h1>学生一覧</h1>

<a href="register_form.html">学生を登録する</a>

<br>
<br>

<?php if (count($students) > 0): ?>

<table border="1">

    <thead>

        <tr>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Class ID</th>
            <th>Delete</th>
        </tr>

    </thead>

    <tbody>

        <?php foreach ($students as $student): ?>

        <tr>

            <td>
                <?= htmlspecialchars($student['student_id']) ?>
            </td>

            <td>
                <?= htmlspecialchars($student['student_name']) ?>
            </td>

            <td>
                <?= htmlspecialchars($student['class_id']) ?>
            </td>

            <td>

                <form
                    method="post"
                    action="delete_student.php"
                >

                    <input
                        type="hidden"
                        name="student_id"
                        value="<?= htmlspecialchars($student['student_id']) ?>"
                    >

                    <button
                        type="submit"
                        onclick="return confirm('ID: <?= htmlspecialchars($student['student_id']) ?> を削除しますか？');"
                    >
                        DELETE
                    </button>

                </form>

            </td>

        </tr>

        <?php endforeach; ?>

    </tbody>

</table>

<?php else: ?>

<p>学生データがありません。</p>

<?php endif; ?>

</body>
</html>