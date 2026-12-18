
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giải phương trình bậc nhất</title>
</head>
<body>
    <h2>GIẢI PHƯƠNG TRÌNH BẬC NHẤT</h2>

    <form method="post">
        Nhập a:
        <input type="number" step="any" name="a" required>
        <br><br>

        Nhập b:
        <input type="number" step="any" name="b" required>
        <br><br>

        <button type="submit">Giải phương trình</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = (float)$_POST["a"];
        $b = (float)$_POST["b"];

        if ($a == 0) {
            if ($b == 0) {
                echo "<h3>Phương trình vô số nghiệm</h3>";
            } else {
                echo "<h3>Phương trình vô nghiệm</h3>";
            }
        } else {
            $x = -$b / $a;
            echo "<h3>Nghiệm x = $x</h3>";
        }
    }
    ?>
</body>
</html>
