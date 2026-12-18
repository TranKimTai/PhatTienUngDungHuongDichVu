<?php
// app/models/CartModel.php: Giỏ hàng Session dùng Ma_TL từ bảng Tai_lieu.
function cart_raw(): array {
    return is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
}
function cart_count(): int {
    $sum = 0;
    foreach (cart_raw() as $id => $qty) {
        if (is_string($id) && trim($id) !== '') $sum += max(0, min(99, (int)$qty));
    }
    return $sum;
}
function cart_set(string $id, int $qty): void {
    $id = trim($id);
    if ($id === '') return;
    $cart = cart_raw();
    if ($qty <= 0) unset($cart[$id]); else $cart[$id] = min($qty, 99);
    $_SESSION['cart'] = $cart;
}
function cart_add(string $id, int $qty = 1): void {
    $id = trim($id);
    if ($id === '') return;
    $cart = cart_raw();
    cart_set($id, min(99, max(0, (int)($cart[$id] ?? 0)) + $qty));
}
function cart_rows(mysqli $db): array {
    $items = [];
    $cart = cart_raw();
    if (!$cart) return [];
    $stmt = $db->prepare('SELECT Ma_TL, Ten_TL, Gia FROM Tai_lieu WHERE Ma_TL = ?');
    foreach ($cart as $key => $count) {
        $id = trim((string)$key);
        if ($id === '') continue;
        $qty = max(0, min(99, (int)$count));
        if ($qty === 0) continue;
        $stmt->bind_param('s', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if (!$row) {
            unset($_SESSION['cart'][$key]);
            continue;
        }
        $unit = max(0, (int)$row['Gia']);
        $items[] = [
            'id' => $row['Ma_TL'],
            'name' => $row['Ten_TL'],
            'image' => '',
            'price' => $unit,
            'qty' => $qty,
            'total' => $unit * $qty
        ];
    }
    $stmt->close();
    return $items;
}
function cart_totals(array $items): array {
    $quantity = 0; $total = 0;
    foreach ($items as $row) {
        $quantity += $row['qty'];
        $total += $row['total'];
    }
    return ['quantity' => $quantity, 'subtotal' => $total, 'total' => $total];
}
function vnd(int $amount): string {
    return number_format($amount, 0, ',', '.') . 'đ';
}
