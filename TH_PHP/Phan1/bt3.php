
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giải phương trình bậc hai</title>
</head>
<body>
    <h2>GIẢI PHƯƠNG TRÌNH BẬC HAI</h2>

    <form method="post">
        Nhập a:
        <input type="number" step="any" name="a" required>
        <br><br>
        Nhập b:
        <input type="number" step="any" name="b" required>
        <br><br>
        Nhập c:
        <input type="number" step="any" name="c" required>
        <br><br>

        <button type="submit">Giải phương trình</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = (float)$_POST["a"];
        $b = (float)$_POST["b"];
        $c = (float)$_POST["c"];

        if ($a == 0) {
            if ($b == 0) {
                echo ($c == 0)
                    ? "Phương trình vô số nghiệm"
                    : "Phương trình vô nghiệm";
            } else {
                echo "x = " . (-$c / $b);
            }
        } else {
            $delta = $b * $b - 4 * $a * $c;

            if ($delta < 0) {
                echo "Phương trình vô nghiệm thực";
            } elseif ($delta == 0) {
                $x = -$b / (2 * $a);
                echo "Nghiệm kép x = $x";
            } else {
                $x1 = (-$b + sqrt($delta)) / (2 * $a);
                $x2 = (-$b - sqrt($delta)) / (2 * $a);

                echo "<h3>x1 = $x1</h3>";
                echo "<h3>x2 = $x2</h3>";
            }
        }
    }
    ?>
</body>
</html>
