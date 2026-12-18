
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 8 - Bảng cửu chương</title>
</head>
<body>
    <h2>IN BẢNG CỬU CHƯƠNG</h2>

    <form method="post">
        Nhập số từ 1 đến 10:
        <input type="number" name="n"
               min="1" max="10" step="1" required>

        <button type="submit">Hiển thị</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n = filter_var(
            $_POST["n"],
            FILTER_VALIDATE_INT
        );

        if ($n === false || $n < 1 || $n > 10) {
            echo "<h3>Số nhập không hợp lệ!</h3>";
        } else {
            echo "<h3>Bảng cửu chương $n</h3>";

            for ($i = 1; $i <= 10; $i++) {
                $ketqua = $n * $i;
                echo "$n x $i = $ketqua <br>";
            }
        }
    }
    ?>
</body>
</html>
