<?php
// api/tailieu.php: RESTful API cho bảng Tai_lieu (GET, POST, PUT, DELETE)
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once dirname(__DIR__) . '/app/core/database.php';

function json_response(int $status, $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function get_json_input(): array {
    $raw = file_get_contents('php://input');
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function get_ma_tl_param(array $body = []): string {
    if (!empty($_GET['ma_tl'])) {
        return trim((string)$_GET['ma_tl']);
    }
    if (!empty($_SERVER['PATH_INFO'])) {
        return trim((string)$_SERVER['PATH_INFO'], '/');
    }
    if (!empty($body['Ma_TL'])) {
        return trim((string)$body['Ma_TL']);
    }
    return '';
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    // 1. GET: Tìm hết, Tìm theo tên (?ten=...), hoặc lấy theo mã (?ma_tl=...)
    if ($method === 'GET') {
        $ma_tl = get_ma_tl_param();
        if ($ma_tl !== '') {
            $stmt = $kn->prepare('SELECT Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia FROM Tai_lieu WHERE Ma_TL = ? LIMIT 1');
            $stmt->bind_param('s', $ma_tl);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$row) {
                json_response(404, ['message' => 'Không tìm thấy tài liệu']);
            }
            $row['Gia'] = (int)$row['Gia'];
            json_response(200, $row);
        }

        $ten = trim((string)($_GET['ten'] ?? ''));
        if ($ten !== '') {
            $needle = '%' . $ten . '%';
            $stmt = $kn->prepare('SELECT Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia FROM Tai_lieu WHERE Ten_TL LIKE ? ORDER BY Ma_TL ASC');
            $stmt->bind_param('s', $needle);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $rows = $kn->query('SELECT Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia FROM Tai_lieu ORDER BY Ma_TL ASC')->fetch_all(MYSQLI_ASSOC);
        }

        foreach ($rows as &$r) {
            $r['Gia'] = (int)$r['Gia'];
        }
        json_response(200, $rows);
    }

    // 2. POST: Thêm tài liệu mới
    if ($method === 'POST') {
        $body = get_json_input();
        $ma_tl   = trim((string)($body['Ma_TL'] ?? ''));
        $ten_tl  = trim((string)($body['Ten_TL'] ?? ''));
        $ngay_xb = trim((string)($body['Ngay_XB'] ?? ''));
        $tac_gia = trim((string)($body['Tac_Gia'] ?? ''));
        $gia     = filter_var($body['Gia'] ?? null, FILTER_VALIDATE_INT);

        if ($ma_tl === '' || $ten_tl === '' || $ngay_xb === '' || $tac_gia === '' || $gia === false || $gia < 0) {
            json_response(400, ['message' => 'Vui lòng nhập đầy đủ Ma_TL, Ten_TL, Ngay_XB, Tac_Gia và Gia hợp lệ']);
        }

        $stmt = $kn->prepare('INSERT INTO Tai_lieu (Ma_TL, Ten_TL, Ngay_XB, Tac_Gia, Gia) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssi', $ma_tl, $ten_tl, $ngay_xb, $tac_gia, $gia);
        $stmt->execute();
        $stmt->close();

        json_response(201, [
            'message' => 'Thêm tài liệu thành công',
            'data' => [
                'Ma_TL' => $ma_tl,
                'Ten_TL' => $ten_tl,
                'Ngay_XB' => $ngay_xb,
                'Tac_Gia' => $tac_gia,
                'Gia' => (int)$gia
            ]
        ]);
    }

    // 3. PUT: Sửa tài liệu theo Ma_TL
    if ($method === 'PUT') {
        $body    = get_json_input();
        $ma_tl   = get_ma_tl_param($body);
        $ten_tl  = trim((string)($body['Ten_TL'] ?? ''));
        $ngay_xb = trim((string)($body['Ngay_XB'] ?? ''));
        $tac_gia = trim((string)($body['Tac_Gia'] ?? ''));
        $gia     = filter_var($body['Gia'] ?? null, FILTER_VALIDATE_INT);

        if ($ma_tl === '' || $ten_tl === '' || $ngay_xb === '' || $tac_gia === '' || $gia === false || $gia < 0) {
            json_response(400, ['message' => 'Dữ liệu cập nhật không hợp lệ']);
        }

        $stmt = $kn->prepare('UPDATE Tai_lieu SET Ten_TL = ?, Ngay_XB = ?, Tac_Gia = ?, Gia = ? WHERE Ma_TL = ?');
        $stmt->bind_param('sssis', $ten_tl, $ngay_xb, $tac_gia, $gia, $ma_tl);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) {
            // Kiểm tra xem Ma_TL có tồn tại không (trường hợp dữ liệu không đổi)
            $chk = $kn->prepare('SELECT 1 FROM Tai_lieu WHERE Ma_TL = ? LIMIT 1');
            $chk->bind_param('s', $ma_tl);
            $chk->execute();
            $exists = $chk->get_result()->num_rows > 0;
            $chk->close();
            if (!$exists) {
                json_response(404, ['message' => 'Không tìm thấy tài liệu để sửa']);
            }
        }

        json_response(200, [
            'message' => 'Cập nhật tài liệu thành công',
            'data' => [
                'Ma_TL' => $ma_tl,
                'Ten_TL' => $ten_tl,
                'Ngay_XB' => $ngay_xb,
                'Tac_Gia' => $tac_gia,
                'Gia' => (int)$gia
            ]
        ]);
    }

    // 4. DELETE: Xóa tài liệu theo Ma_TL
    if ($method === 'DELETE') {
        $body  = get_json_input();
        $ma_tl = get_ma_tl_param($body);

        if ($ma_tl === '') {
            json_response(400, ['message' => 'Thiếu mã tài liệu (Ma_TL) cần xóa']);
        }

        $stmt = $kn->prepare('DELETE FROM Tai_lieu WHERE Ma_TL = ?');
        $stmt->bind_param('s', $ma_tl);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();

        if ($affected === 0) {
            json_response(404, ['message' => 'Không tìm thấy tài liệu để xóa']);
        }

        json_response(200, ['message' => 'Xóa tài liệu thành công', 'Ma_TL' => $ma_tl]);
    }

    json_response(405, ['message' => 'Phương thức HTTP không được hỗ trợ']);
} catch (mysqli_sql_exception $e) {
    $code = ($e->getCode() === 1062) ? 409 : 500;
    $msg = ($e->getCode() === 1062) ? 'Mã tài liệu (Ma_TL) đã tồn tại' : ('Lỗi CSDL: ' . $e->getMessage());
    json_response($code, ['message' => $msg]);
}
