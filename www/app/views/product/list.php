<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-product { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary">Danh sách sản phẩm</h1>
            <a href="/Product/add" class="btn btn-success">+ Thêm sản phẩm mới</a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Mô tả</th>
                            <th>Giá</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($products)): ?>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product->id; ?></td>
                                
                                <td>
                                     <?php if (!empty($product->image)): ?>
                                    <img src="/<?php echo $product->image; ?>" class="img-product" alt="product" onerror="this.src='https://placehold.co/50x50?text=Error'">
                                    <?php else: ?>
                                        <span class="text-muted small">No img</span>
                                    <?php endif; ?>
                                </td>

                                <td class="fw-bold">
                                    <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td class="text-truncate" style="max-width: 250px;">
                                    <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                                </td>

                                <td class="text-danger fw-bold">
                                    <?php echo number_format($product->price, 2); ?> $
                                </td>

                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="/Product/edit/<?php echo $product->id; ?>" class="btn btn-sm btn-warning">Sửa</a>
                                        <a href="/Product/delete/<?php echo $product->id; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">Xóa</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Chưa có sản phẩm nào trong danh sách.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-3 text-end">
             <a href="/Product/cart" class="btn btn-outline-primary">Xem giỏ hàng</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>