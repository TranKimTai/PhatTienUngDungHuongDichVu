
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 10 - Ngày hiện tại</title>
</head>
<body>
    <h2>HIỂN THỊ NGÀY HIỆN TẠI</h2>

    <?php
    date_default_timezone_set("Asia/Ho_Chi_Minh");

    $thu = date("l");
    $ngay = (int)date("j");
    $thang = date("F");
    $nam = date("Y");

    // Xác định hậu tố của ngày
    if ($ngay >= 11 && $ngay <= 13) {
        $hauTo = "th";
    } else {
        switch ($ngay % 10) {
            case 1:
                $hauTo = "st";
                break;
            case 2:
                $hauTo = "nd";
                break;
            case 3:
                $hauTo = "rd";
                break;
            default:
                $hauTo = "th";
        }
    }

    echo "<h3>Today is: ";
    echo "$thu $ngay$hauTo of $thang $nam";
    echo "</h3>";
    ?>
</body>
</html>
