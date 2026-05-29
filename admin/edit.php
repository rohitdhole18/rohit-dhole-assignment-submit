<?php
require_once '../config/db.php';

$id = $_GET['id'];

// Fetch existing record
$result = $conn->query("SELECT * FROM slides WHERE id = $id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tab_title = $_POST['tab_title'];
    $slide_title = $_POST['slide_title'];
    $description = $_POST['description'];
    $sort_order = $_POST['sort_order'];

    $icon = $row['icon'];
    $image = $row['image'];

    // Update icon if uploaded
    if (!empty($_FILES['icon']['name'])) {
        $icon = $_FILES['icon']['name'];
        move_uploaded_file($_FILES['icon']['tmp_name'], "../assets/images/$icon");
    }

    // Update image if uploaded
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$image");
    }

    $sql = "UPDATE slides SET
        tab_title='$tab_title',
        slide_title='$slide_title',
        description='$description',
        icon='$icon',
        image='$image',
        sort_order='$sort_order'
        WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Slide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h2>Edit Slide</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Tab Title</label>
            <input type="text" name="tab_title" class="form-control"
                   value="<?= $row['tab_title'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Slide Title</label>
            <input type="text" name="slide_title" class="form-control"
                   value="<?= $row['slide_title'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= $row['description'] ?></textarea>
        </div>

        <div class="mb-3">
            <label>Current Icon</label><br>
            <img src="../assets/images/<?= $row['icon'] ?>" width="60">
            <input type="file" name="icon" class="form-control mt-2">
        </div>

        <div class="mb-3">
            <label>Current Image</label><br>
            <img src="../assets/images/<?= $row['image'] ?>" width="120">
            <input type="file" name="image" class="form-control mt-2">
        </div>

        <div class="mb-3">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                   value="<?= $row['sort_order'] ?>">
        </div>

        <button class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Back</a>

    </form>
</div>

</body>
</html>