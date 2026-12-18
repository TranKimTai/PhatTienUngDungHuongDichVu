
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 4 - Tính diện tích</title>
</head>
<body>
    <h2>CHƯƠNG TRÌNH TÍNH DIỆN TÍCH</h2>

    <form method="post">
        <h3>Chọn hình cần tính</h3>

        <input type="radio" name="hinh" value="tron" required>
        Hình tròn <br>

        <input type="radio" name="hinh" value="tamgiac">
        Hình tam giác <br>

        <input type="radio" name="hinh" value="chunhat">
        Hình chữ nhật <br><br>

        Nhập giá trị thứ nhất:
        <input type="number" step="any" name="a" required>
        <br><br>

        Nhập giá trị thứ hai:
        <input type="number" step="any" name="b">
        <br><br>

        <button type="submit">Tính diện tích</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $hinh = $_POST["hinh"];
        $a = (float)$_POST["a"];
        $b = isset($_POST["b"]) && $_POST["b"] !== ""
            ? (float)$_POST["b"]
            : null;

        if ($a <= 0 || ($hinh != "tron" &&
            ($b === null || $b <= 0))) {

            echo "<h3>Kích thước phải lớn hơn 0!</h3>";

        } else {
            switch ($hinh) {
                case "tron":
                    $s = pi() * $a * $a;
                    break;

                case "tamgiac":
                    $s = ($a * $b) / 2;
                    break;

                case "chunhat":
                    $s = $a * $b;
                    break;
            }

            echo "<h3>Diện tích = "
                . round($s, 2)
                . "</h3>";
        }
    }
    ?>
</body>
</html>
