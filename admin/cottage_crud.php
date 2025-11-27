<?php
require '../connection/conn.php';


// === Delete Cottage ===
if (isset($_POST['delete_cottage'])) {
    $id = intval($_POST['delete_id']);
    $res = $conn->query("SELECT images FROM cottages WHERE id=$id");
    if ($res && $row = $res->fetch_assoc()) {
        $imgs = json_decode($row['images'], true) ?? [];
        foreach ($imgs as $img) {
            $path = __DIR__ . '/uploads/' . $img;
            if (file_exists($path)) unlink($path);
        }
    }
    $conn->query("DELETE FROM cottages WHERE id=$id");
    header("Location: ./dashboard.php?section=cottages&deleted=1");
    exit;
}

// === ADD or EDIT Cottage ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $cap = intval($_POST['capacity'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);

    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $images = [];
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $i => $filename) {
            $tmp = $_FILES['images']['tmp_name'][$i];
            $newName = time() . '_' . uniqid() . '.' . pathinfo($filename, PATHINFO_EXTENSION);
            if (move_uploaded_file($tmp, $uploadDir . $newName)) {
                $images[] = $newName;
            }
        }
    }
    $imagesJSON = !empty($images) ? json_encode($images) : null;

    if ($id > 0) {
        // === Edit existing cottage
        if ($imagesJSON) {
            $stmt = $conn->prepare("UPDATE cottages SET name=?, description=?, capacity=?, price=?, images=? WHERE id=?");
            $stmt->bind_param("ssiisi", $name, $desc, $cap, $price, $imagesJSON, $id);
        } else {
            $stmt = $conn->prepare("UPDATE cottages SET name=?, description=?, capacity=?, price=? WHERE id=?");
            $stmt->bind_param("ssiii", $name, $desc, $cap, $price, $id);
        }
        $stmt->execute();
        header("Location: ./dashboard.php?section=cottages&updated=1");
        exit;
    } else {
        // === Add new cottage
        $stmt = $conn->prepare("INSERT INTO cottages (name, description, capacity, price, images) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiis", $name, $desc, $cap, $price, $imagesJSON);
        $stmt->execute();
        header("Location: ./dashboard.php?section=cottages&success=1");
        exit;
    }
}
?>
