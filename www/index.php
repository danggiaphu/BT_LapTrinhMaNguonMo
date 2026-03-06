<?php
// index.php

// 1. Lấy và làm sạch URL
$url = isset($_GET['url']) ? $_GET['url'] : '';
$url = rtrim($url, '/');
$parts = explode('/', $url);

// 2. Định nghĩa Controller và Action mặc định
// Nếu URL trống, $parts[0] sẽ là 'Product'
$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'ProductController';
$actionName = !empty($parts[1]) ? $parts[1] : 'index';
$params = array_slice($parts, 2);

// 3. Đường dẫn file controller
$controllerFile = "app/controllers/" . $controllerName . ".php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controllerObject = new $controllerName();
        
        // Kiểm tra hàm (action) có tồn tại không
        if (method_exists($controllerObject, $actionName)) {
            // Gọi hàm và truyền tham số (ví dụ: ID khi sửa/xóa)
            call_user_func_array([$controllerObject, $actionName], $params);
        } else {
            die("Lỗi: Action '$actionName' không tồn tại trong $controllerName.");
        }
    } else {
        die("Lỗi: Lớp '$controllerName' không được định nghĩa.");
    }
} else {
    // Nếu không tìm thấy controller nào, có thể hiển thị lỗi 404 hoặc mặc định về Product
    die("Lỗi: Không tìm thấy file Controller tại $controllerFile.");
}