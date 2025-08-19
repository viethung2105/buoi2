<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form GET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-success">Nhập thông tin sách (GET)</h3>
        <form method="get" action="">
            <div class="mb-3">
                <label class="form-label">Tên sách</label>
                <input type="text" class="form-control" name="ten_sach" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tác giả</label>
                <input type="text" class="form-control" name="tac_gia" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nhà xuất bản</label>
                <input type="text" class="form-control" name="nxb" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Năm xuất bản</label>
                <input type="number" class="form-control" name="nam_xb" required>
            </div>
            <button type="submit" class="btn btn-success">Gửi dữ liệu (GET)</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>

    <?php
    if (!empty($_GET)) {
        echo "<div class='card mt-4 p-3 bg-light shadow'>";
        echo "<h4 class='text-success'>Kết quả nhận được (GET):</h4>";
        echo "📖 Tên sách: " . htmlspecialchars($_GET['ten_sach']) . "<br>";
        echo "✍️ Tác giả: " . htmlspecialchars($_GET['tac_gia']) . "<br>";
        echo "🏢 Nhà xuất bản: " . htmlspecialchars($_GET['nxb']) . "<br>";
        echo "📅 Năm xuất bản: " . htmlspecialchars($_GET['nam_xb']) . "<br>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
