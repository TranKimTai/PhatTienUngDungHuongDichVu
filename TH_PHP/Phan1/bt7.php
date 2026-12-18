
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 7 - Bảng cửu chương</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(3, 200px);
            gap: 15px;
        }

        .bang {
            border: 1px solid #333;
            padding: 15px;
            border-radius: 8px;
        }

        .bang h3 {
            text-align: center;
            color: blue;
        }

        .bang p {
            margin: 7px;
        }
    </style>
</head>
<body>
    <h2>BẢNG CỬU CHƯƠNG TỪ 2 ĐẾN 10</h2>

    <div class="container">
        <?php
        for ($i = 2; $i <= 10; $i++) {
            echo "<div class='bang'>";
            echo "<h3>Bảng cửu chương $i</h3>";

            for ($j = 1; $j <= 10; $j++) {
                $ketqua = $i * $j;
                echo "<p>$i x $j = $ketqua</p>";
            }

            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
