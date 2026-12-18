
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 9 - Số nguyên tố</title>
</head>
<body>
    <h2>KIỂM TRA SỐ NGUYÊN TỐ</h2>

    <form method="post">
        Nhập số nguyên:
        <input type="number" name="n"
               step="1" required>

        <button type="submit">Kiểm tra</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $n = filter_var(
            $_POST["n"],
            FILTER_VALIDATE_INT
        );

        if ($n === false) {
            echo "<h3>Vui lòng nhập số nguyên hợp lệ</h3>";
        } else {
            $laSoNguyenTo = true;

            if ($n < 2) {
                $laSoNguyenTo = false;
            } else {
                for ($i = 2; $i <= sqrt($n); $i++) {
                    if ($n % $i == 0) {
                        $laSoNguyenTo = false;
                        break;
                    }
                }
            }

            if ($laSoNguyenTo) {
                echo "<h3>$n là số nguyên tố</h3>";
            } else {
                echo "<h3>$n không phải số nguyên tố</h3>";
            }
        }
    }
    ?>
</body>
</html>
