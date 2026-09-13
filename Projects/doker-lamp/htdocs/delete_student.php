<?php

$host = 'mysql';
$username = 'data_user';
$password = 'data';
$database = 'data_master';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        isset($_POST['student_id']) &&
        is_numeric($_POST['student_id'])
    ) {

        $student_id = (int)$_POST['student_id'];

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

            $sql = "DELETE FROM students
                    WHERE student_id = :student_id";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(
                ':student_id',
                $student_id,
                PDO::PARAM_INT
            );

            $stmt->execute();

            if ($stmt->rowCount() > 0) {

                echo "削除成功！<br>";
                echo "Student ID: "
                    . htmlspecialchars($student_id)
                    . " を削除しました。";

            } else {

                echo "Student ID: "
                    . htmlspecialchars($student_id)
                    . " は見つかりませんでした。";
            }

            echo '<br><br>';
            echo '<a href="display_students.php">学生一覧に戻る</a>';

        } catch (PDOException $e) {

            echo "削除失敗: "
                . htmlspecialchars($e->getMessage());

        } finally {

            $pdo = null;
        }

    } else {

        echo "student_idが正しくありません。";
    }

} else {

    echo "POSTでアクセスしてください。";
}
?>