<?php
require_once 'config/db.php';

$result = $conn->query("SELECT * FROM slides ORDER BY sort_order ASC");

$slides = [];
while($row = $result->fetch_assoc()){
    $slides[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WPoets Assignment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container py-5 desktop-view">

    <h1 class="page-title">DelphianLogic in Action</h1>

    <p class="page-subtitle">
        Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo
    </p>

    <div class="main-wrapper">
        <div class="row align-items-stretch g-0">

            <!-- Column 1 Tabs -->
            <div class="col-lg-3">
                <div class="tabs-wrapper">
                    <?php foreach($slides as $index => $slide): ?>
                        <div class="tab-item <?= $index == 0 ? 'active' : '' ?>"
                             data-slide="<?= $index ?>">

                            <img src="assets/images/<?= $slide['icon'] ?>">
                            <span><?= $slide['tab_title'] ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="col-lg-4">
                <div class="content-slider">
                    <?php foreach($slides as $slide): ?>
                        <div class="content-slide">
                            <span class="badge">
                                DIGITAL LEARNING INFRASTRUCTURE
                            </span>

                            <h2><?= $slide['slide_title'] ?></h2>

                            <a href="#">Learn More →</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Column 3 -->
            <div class="col-lg-5">
                <div class="image-slider">
                    <?php foreach($slides as $slide): ?>
                        <div class="image-slide">
                            <img src="assets/images/<?= $slide['image'] ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Mobile View -->
<div class="container mobile-view py-4">

    <div class="accordion" id="mobileAccordion">

        <?php foreach($slides as $index => $slide): ?>
        <div class="accordion-item">

            <h2 class="accordion-header">
                <button class="accordion-button <?= $index != 0 ? 'collapsed' : '' ?>"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse<?= $index ?>">

                    <?= $slide['tab_title'] ?>
                </button>
            </h2>

            <div id="collapse<?= $index ?>"
                 class="accordion-collapse collapse <?= $index == 0 ? 'show' : '' ?>">

                <div class="accordion-body mobile-slide"
                     style="background-image:url('assets/images/<?= $slide['image'] ?>')">

                    <h3><?= $slide['slide_title'] ?></h3>
                    <p><?= $slide['description'] ?></p>

                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>

<script src="assets/js/main.js"></script>

</body>
</html>