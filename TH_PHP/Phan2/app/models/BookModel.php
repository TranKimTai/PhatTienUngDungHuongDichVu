<?php
// app/models/BookModel.php: Truy vấn hiển thị bảng Tai_lieu cho website.
function book_find(mysqli $db, string $ma_tl): ?array {
    $stmt = $db->prepare('SELECT Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia FROM Tai_lieu WHERE Ma_TL = ? LIMIT 1');
    $stmt->bind_param('s', $ma_tl);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $item ?: null;
}

function book_search(mysqli $db, string $q = ''): array {
    if ($q === '') {
        return $db->query('SELECT Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia FROM Tai_lieu ORDER BY Ma_TL ASC')->fetch_all(MYSQLI_ASSOC);
    }
    $sql = 'SELECT Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia FROM Tai_lieu
            WHERE Ten_TL LIKE ? OR Tac_Gia LIKE ? OR Ma_TL LIKE ?
            ORDER BY Ma_TL ASC';
    $needle = '%' . $q . '%';
    $stmt = $db->prepare($sql);
    $stmt->bind_param('sss', $needle, $needle, $needle);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}
