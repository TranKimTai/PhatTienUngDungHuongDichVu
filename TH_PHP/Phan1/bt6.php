
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 6 - Số ngày trong tháng</title>
</head>
<body>
    <h2>KIỂM TRA SỐ NGÀY TRONG THÁNG</h2>

    <form method="post">
        Nhập tháng:
        <input type="number" name="thang" required>
        <br><br>

        Nhập năm:
        <input type="number" name="nam" min="1" required>
        <br><br>

        <button type="submit">Kiểm tra</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $thang = filter_var(
            $_POST["thang"],
            FILTER_VALIDATE_INT
        );

        $nam = filter_var(
            $_POST["nam"],
            FILTER_VALIDATE_INT
        );

        if ($thang === false || $thang < 1 ||
            $thang > 12 || $nam === false || $nam < 1) {

            echo "<h3>Tháng hoặc năm không hợp lệ!</h3>";

        } else {
            switch ($thang) {
                case 1: case 3: case 5: case 7:
                case 8: case 10: case 12:
                    $songay = 31;
                    break;

                case 4: case 6: case 9: case 11:
                    $songay = 30;
                    break;

                case 2:
                    $nhuan = ($nam % 400 == 0) ||
                             ($nam % 4 == 0 &&
                              $nam % 100 != 0);

                    $songay = $nhuan ? 29 : 28;
                    break;
            }

            echo "<h3>Tháng $thang năm $nam";
            echo " có $songay ngày</h3>";
        }
    }
    ?>
</body>
</html>
