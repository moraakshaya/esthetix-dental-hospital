<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<?php
$uploadDir = __DIR__ . '/uploads/hero-slider/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$message = "";
$slides = [1, 2, 3, 4];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($slides as $i) {
        if (isset($_FILES["slide$i"]) && $_FILES["slide$i"]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES["slide$i"]['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($ext, $allowed)) {
                $target = $uploadDir . "slide$i." . $ext;
                // remove old images with other extensions
                foreach (glob($uploadDir . "slide$i.*") as $old) unlink($old);
                move_uploaded_file($_FILES["slide$i"]['tmp_name'], $target);
                $message = "✅ Slide $i updated successfully!";
            } else {
                $message = "⚠️ Invalid file for Slide $i. Only JPG, PNG, or WEBP allowed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Slider Images</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 40px; }
        h2 { text-align: center; margin-bottom: 25px; }
        form { max-width: 600px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .slide-box { margin-bottom: 20px; text-align: center; border: 1px solid #eee; padding: 15px; border-radius: 8px; }
        .slide-box img { width: 100%; max-width: 500px; border-radius: 8px; margin-bottom: 10px; }
        input[type=file] { margin-top: 10px; }
        button { background: #000; color: #f9d85b; padding: 10px 25px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #f9d85b; color: #000; }
        .msg { text-align: center; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>🦷 Upload / Replace Hero Slider Images</h2>
    <?php if ($message): ?><div class="msg"><?= $message ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?php foreach ($slides as $i): ?>
        <div class="slide-box">
            <h3>Slide <?= $i ?></h3>
            <?php
                $existing = glob($uploadDir . "slide$i.*");
                if ($existing) {
                    $img = 'uploads/hero-slider/' . basename($existing[0]);
                    echo "<img src='$img' alt='Slide $i'>";
                } else {
                    echo "<p>No image uploaded yet.</p>";
                }
            ?>
            <input type="file" name="slide<?= $i ?>" accept="image/*">
        </div>
        <?php endforeach; ?>
        <div style="text-align:center;">
            <button type="submit">Upload / Replace</button>
        </div>
    </form>
</body>
</html>
