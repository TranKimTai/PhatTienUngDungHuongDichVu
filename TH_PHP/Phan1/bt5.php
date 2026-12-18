
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 5 - Phân loại tam giác</title>
</head>
<body>
    <h2>KIỂM TRA TAM GIÁC</h2>

    <form method="post">
        Cạnh a:
        <input type="number" step="any" name="a" required>
        <br><br>

        Cạnh b:
        <input type="number" step="any" name="b" required>
        <br><br>

        Cạnh c:
        <input type="number" step="any" name="c" required>
        <br><br>

        <button type="submit">Kiểm tra</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = (float)$_POST["a"];
        $b = (float)$_POST["b"];
        $c = (float)$_POST["c"];

        if ($a <= 0 || $b <= 0 || $c <= 0 ||
            $a + $b <= $c ||
            $a + $c <= $b ||
            $b + $c <= $a) {

            echo "<h3>Không phải tam giác</h3>";

        } else {
            $can = ($a == $b || $a == $c || $b == $c);

            $canh = [$a, $b, $c];
            sort($canh);

            $x = $canh[0];
            $y = $canh[1];
            $z = $canh[2];

            $vuong = abs($x*$x + $y*$y - $z*$z) < 0.000001;

            if ($a == $b && $b == $c) {
                $loai = "Tam giác đều";
            } elseif ($vuong && $can) {
                $loai = "Tam giác vuông cân";
            } elseif ($vuong) {
                $loai = "Tam giác vuông";
            } elseif ($can) {
                $loai = "Tam giác cân";
            } else {
                $loai = "Tam giác thường";
            }

            echo "<h3>Kết quả: $loai</h3>";
        }
    }
    ?>
</body>
</html>
