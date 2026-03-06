<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="mb-3">
                    <a href="/Product" class="text-decoration-none text-secondary">
                        ← Quay lại danh sách
                    </a>
                </div>

                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark py-3">
                        <h4 class="mb-0 text-center">Cập nhật thông tin sản phẩm</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="/Product/update" enctype="multipart/form-data">
                            
                            <input type="hidden" name="id" value="<?php echo $product->id; ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">Tên sản phẩm</label>
                                <input type="text" 
                                       id="name" 
                                       name="name" 
                                       class="form-control form-control-lg" 
                                       value="<?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>" 
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">Mô tả chi tiết</label>
                                <textarea id="description" 
                                          name="description" 
                                          class="form-control" 
                                          rows="4" 
                                          required><?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label fw-bold">Giá bán</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light font-monospace">$</span>
                                    <input type="number" 
                                           id="price" 
                                           name="price" 
                                           step="0.01" 
                                           class="form-control form-control-lg" 
                                           value="<?php echo $product->price; ?>" 
                                           required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="category_id" class="form-label fw-bold">Danh mục</label>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category->id; ?>" 
                                            <?php echo ($category->id == $product->category_id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Hình ảnh</label>
                                <?php if (!empty($product->image)): ?>
                                    <div class="mb-2">
                                        <img src="/<?php echo $product->image; ?>" width="100" class="img-thumbnail">
                                        <p class="small text-muted">Ảnh hiện tại</p>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <input type="hidden" name="existing_image" value="<?php echo $product->image; ?>">
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Lưu thay đổi</button>
                                <a href="/Product" class="btn btn-outline-secondary">Hủy bỏ</a>
                            </div>

                        </form>
                    </div>
                </div>
                
                <p class="text-center text-muted mt-3 small">Đang chỉnh sửa sản phẩm ID: #<?php echo $product->id; ?></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>