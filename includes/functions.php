<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function get_all_products()
{
    global $conn;
    $products = [];
    $query = mysqli_query($conn, "SELECT * FROM products");
    while ($row = mysqli_fetch_assoc($query)) {
        $products[] = $row;
    }
    return $products;
}
function get_products_by_category($category)
{
    global $conn;
    $products = [];
    $category = mysqli_real_escape_string($conn, $category);
    $query = mysqli_query($conn, "SELECT * FROM products WHERE category='$category'");
    while ($row = mysqli_fetch_assoc($query)) {
        $products[] = $row;
    }

    return $products;
}
function get_product_by_id($id)
{
    global $conn;
    $id = mysqli_real_escape_string($conn, $id);
    $query = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
    if (mysqli_num_rows($query) == 1) {
        return mysqli_fetch_assoc($query);
    }
    return null;
}
function category_label($slug) {
    $map = [
        'ulang-tahun' => 'Buket Ulang Tahun',
        'wisuda'      => 'Buket Wisuda',
        'pernikahan'  => 'Buket Pernikahan',
        'papan'       => 'Bunga Papan'
    ];
    return $map[$slug] ?? $slug;
}
function format_rupiah($num) {
    return 'Rp' . number_format($num, 0, ',', '.');
}
function current_user(){
    global $conn;

    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $id = (int)$_SESSION['user_id'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    if (mysqli_num_rows($query) > 0) {
        return mysqli_fetch_assoc($query);
    }
    return null;
}
function is_logged_in() {
    return current_user() !== null;
}
function register_user($name, $email, $password)
{
    global $conn;
    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $cek = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );
    if (mysqli_num_rows($cek) > 0) {
        return [
            'ok' => false,
            'msg' => 'Email sudah terdaftar, silakan Login.'
        ];
    }
    $password = password_hash($password, PASSWORD_DEFAULT);
    mysqli_query($conn,"
        INSERT INTO users
        (name,email,password)
        VALUES
        (
            '$name',
            '$email',
            '$password'
        )
    ");
    return ['ok' => true];
}
function login_user($email, $password)
{
    global $conn;
    $email = mysqli_real_escape_string($conn, $email);
    $query = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if (mysqli_num_rows($query) == 1) {
        $user = mysqli_fetch_assoc($query);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            return true;}}
    return false;}
function logout_user(){
    unset($_SESSION['user_id']);
    unset($_SESSION['user_email']);
    unset($_SESSION['user_name']);
}
function require_login_redirect() {
    if (!is_logged_in()) {
        header('Location: login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}
function cart_items() {
    return $_SESSION['cart'] ?? [];
}
function cart_add($product_id, $qty = 1) {
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }
}
function cart_update($product_id, $qty) {
    if ($qty <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }
}
function cart_remove($product_id) {
    unset($_SESSION['cart'][$product_id]);
}
function cart_clear() {
    $_SESSION['cart'] = [];
}
function cart_count() {
    $total = 0;
    foreach (cart_items() as $qty) $total += $qty;
    return $total;
}
function cart_detail() {
    $items = [];
    $subtotal = 0;
    foreach (cart_items() as $id => $qty) {
        $product = get_product_by_id($id);
        if (!$product) continue;
        $lineTotal = $product['price'] * $qty;
        $subtotal += $lineTotal;
        $items[] = [
            'product' => $product,
            'qty' => $qty,
            'line_total' => $lineTotal
        ];
    }
    return ['items' => $items, 'subtotal' => $subtotal];
}
function payment_methods() {
    return [
        'gopay' => [
            'label' => 'GoPay', 'group' => 'E-Money',
            'primary' => '#00AED6', 'dark' => '#00798C', 'light' => '#E5F9FC',
            'logo_text' => 'Go', 'logo_text2' => 'Pay'
        ],
        'dana' => [
            'label' => 'DANA', 'group' => 'E-Money',
            'primary' => '#118EEA', 'dark' => '#0C5FA3', 'light' => '#E8F2FE',
            'logo_text' => 'DA', 'logo_text2' => 'NA'
        ],
        'shopeepay' => [
            'label' => 'ShopeePay', 'group' => 'E-Money',
            'primary' => '#EE4D2D', 'dark' => '#B3371A', 'light' => '#FFEDE8',
            'logo_text' => 'Shopee', 'logo_text2' => 'Pay'
        ],
        'mandiri' => [
            'label' => 'Bank Mandiri', 'group' => 'Bank',
            'primary' => '#003A70', 'dark' => '#001F3D', 'light' => '#FFF6DD', 'accent' => '#FFD200',
            'logo_text' => 'mandiri', 'logo_text2' => ''
        ],
        'bca' => [
            'label' => 'BCA', 'group' => 'Bank',
            'primary' => '#0058A3', 'dark' => '#003B6E', 'light' => '#EAF2FB', 'accent' => '#FFCB05',
            'logo_text' => 'BCA', 'logo_text2' => ''
        ],
        'bri' => [
            'label' => 'BRI', 'group' => 'Bank',
            'primary' => '#00529C', 'dark' => '#003864', 'light' => '#FFF1E6', 'accent' => '#F47920',
            'logo_text' => 'BRI', 'logo_text2' => ''
        ],
    ];
}
function get_payment_method($key) {
    $methods = payment_methods();
    return $methods[$key] ?? null;
}
function create_order($method, $items, $total)
{
    global $conn;
    $user_id = $_SESSION['user_id'];
    mysqli_query($conn,"
        INSERT INTO orders
        (user_id,total,method,status)
        VALUES
        (
            '$user_id',
            '$total',
            '$method',
            'paid'
        )
    ");
    $order_id = mysqli_insert_id($conn);

    foreach ($items as $item) {
        $name = mysqli_real_escape_string($conn, $item['name']);
        $qty = $item['qty'];
        $subtotal = $item['total'];
        $produk = mysqli_query($conn,"
            SELECT id,price
            FROM products
            WHERE name='$name'
        ");
        $produk = mysqli_fetch_assoc($produk);
        mysqli_query($conn,"
            INSERT INTO order_items
            (order_id,product_id,quantity,price,subtotal)
            VALUES
            (
                '$order_id',
                '".$produk['id']."',
                '$qty',
                '".$produk['price']."',
                '$subtotal'
            )
        ");
    }
    return $order_id;
}