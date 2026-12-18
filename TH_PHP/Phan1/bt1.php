
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 1 - Máy tính đơn giản</title>
</head>
<body>
    <h2>CHƯƠNG TRÌNH MÁY TÍNH</h2>

    <form method="post">
        Số thứ nhất:
        <input type="number" step="any" name="a" required>
        <br><br>

        Số thứ hai:
        <input type="number" step="any" name="b" required>
        <br><br>

        Phép tính:
        <select name="pheptinh">
            <option value="+">Cộng</option>
            <option value="-">Trừ</option>
            <option value="*">Nhân</option>
            <option value="/">Chia</option>
            <option value="%">Chia lấy dư</option>
        </select>

        <br><br>
        <button type="submit">Tính kết quả</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = (float)$_POST["a"];
        $b = (float)$_POST["b"];
        $pheptinh = $_POST["pheptinh"];

        switch ($pheptinh) {
            case "+":
                $ketqua = $a + $b;
                break;
            case "-":
                $ketqua = $a - $b;
                break;
            case "*":
                $ketqua = $a * $b;
                break;
            case "/":
                $ketqua = ($b == 0)
                    ? "Không thể chia cho 0"
                    : $a / $b;
                break;
            case "%":
                $ketqua = ($b == 0)
                    ? "Không thể chia cho 0"
                    : fmod($a, $b);
                break;
            default:
                $ketqua = "Phép tính không hợp lệ";
        }

        echo "<h3>Kết quả: $ketqua</h3>";
    }
    ?>
</body>
</html>
