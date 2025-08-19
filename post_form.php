<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form POST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-warning">Nhập thông tin sách (POST)</h3>
        <form method="post" action="">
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
            <button type="submit" class="btn btn-warning">Gửi dữ liệu (POST)</button>
            <a href="index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>

    <?php
    if (!empty($_POST)) {
        echo "<div class='card mt-4 p-3 bg-light shadow'>";
        echo "<h4 class='text-warning'>Kết quả nhận được (POST):</h4>";
        echo "📖 Tên sách: " . htmlspecialchars($_POST['ten_sach']) . "<br>";
        echo "✍️ Tác giả: " . htmlspecialchars($_POST['tac_gia']) . "<br>";
        echo "🏢 Nhà xuất bản: " . htmlspecialchars($_POST['nxb']) . "<br>";
        echo "📅 Năm xuất bản: " . htmlspecialchars($_POST['nam_xb']) . "<br>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>
