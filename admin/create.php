<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tab_title = $_POST['tab_title'];
    $slide_title = $_POST['slide_title'];
    $description = $_POST['description'];
    $sort_order = $_POST['sort_order'];

    $icon = $_FILES['icon']['name'];
    $image = $_FILES['image']['name'];

    move_uploaded_file($_FILES['icon']['tmp_name'], "../assets/images/$icon");
    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$image");

    $sql = "INSERT INTO slides 
    (tab_title, slide_title, description, icon, image, sort_order)
    VALUES
    ('$tab_title', '$slide_title', '$description', '$icon', '$image', '$sort_order')";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Create Slide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
    <h2>Add Slide</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Tab Title</label>
            <input type="text" name="tab_title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Slide Title</label>
            <input type="text" name="slide_title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Icon</label>
            <input type="file" name="icon" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control">
        </div>

        <button class="btn btn-success">Save</button>
    </form>
</div>

</body>
</html>