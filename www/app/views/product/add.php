<?php
// 1. Cấu hình kết nối Database
$host = 'localhost';
$dbname = 'my_store';
$username = 'root';
$password = ''; // Thường để trống nếu dùng XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}

// 2. Lấy danh sách Categories để hiển thị vào Select box
$stmt_cat = $pdo->query("SELECT id, name FROM category");
$categories = $stmt_cat->fetchAll(PDO::FETCH_OBJ);

$errors = [];

// 3. Xử lý khi người dùng nhấn nút "Lưu sản phẩm"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $category_id = $_POST['category_id'] ?? '';
    $image_path = '';

    // Validate cơ bản
    if (empty($name)) $errors[] = "Tên sản phẩm không được để trống.";
    if (empty($category_id)) $errors[] = "Vui lòng chọn danh mục.";

    // Xử lý upload ảnh (nếu có)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        
        $file_name = time() . '_' . $_FILES['image']['name'];
        $image_path = $upload_dir . $file_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    // 4. Lưu vào Database nếu không có lỗi
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO product (name, description, price, category_id, image) 
                    VALUES (:name, :description, :price, :category_id, :image)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':description' => $description,
                ':price' => $price,
                ':category_id' => $category_id,
                ':image' => $image_path
            ]);
            
            // Chuyển hướng sau khi lưu thành công
            header("Location: /Product");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Lỗi lưu database: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Thêm sản phẩm mới</h3>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên sản phẩm</label>
                                <input type="text" name="name" class="form-control" placeholder="Nhập tên sản phẩm..." required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Mô tả</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Giá sản phẩm</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="price" step="0.01" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label fw-bold">Danh mục</label>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category->id; ?>">
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Hình ảnh</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
                                <a href="/Product" class="btn btn-outline-secondary">Quay lại danh sách</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>