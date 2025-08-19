<?php


function getAllManufacturers() {
    require "connectdb.php";
    $sql = "SELECT * FROM manufacter";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function getAllCategories() {
    require "connectdb.php";
    $sql = "SELECT * FROM category";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function getAllDiscounts() {
    require "connectdb.php";
    $sql = "SELECT * FROM discount";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function getAllStatuses() {
    require "connectdb.php";
    $sql = "SELECT * FROM statuses";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["productName"];
    $description = $_POST["productDescription"];
    $price = $_POST["productPrice"];
    $manufacturerId = $_POST["productManufacturer"];
    $categoryId = $_POST["productCategory"];
    $discountId = $_POST["productDiscount"];
    $statusId = $_POST["productStatus"];

    if (empty($name) || empty($description) || empty($price) || empty($manufacturerId) || empty($categoryId) || empty($discountId) || empty($statusId)) {
        $error_message = "Все поля должны быть заполнены.";
    } else {
        require "connectdb.php";
        $sql = "INSERT INTO product (id_manufacter, id_category, id_discount, id_status, name_product, cost, description) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $result = mysqli_query($conn, $sql);
        echo "<script>
        alert(\"Товар добавлен.\");
        location.href = 'admin_product.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление товара</title>
    <style>
        .modal-dialog {
        max-width: 800px;
        }

        .modal-content {
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 1rem 1.5rem;
        border-top-left-radius: inherit;
        border-top-right-radius: inherit;
        }

        .modal-title {
        font-size: 1.5rem;
        font-weight: 500;
        }

        .modal-body {
        padding: 1.5rem;
        }

        .form-label {
        font-size: 1.2rem;
        font-weight: 500;
        }

        .form-control {
        font-size: 1.2rem;
        height: calc(2.25rem + 2px);
        }

        .form-select {
        appearance: none;
        background-color: #fff;
        background-image: none;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        font-size: 1.2rem;
        height: calc(2.25rem + 2px);
        padding: 0.375rem 1.5rem 0.375rem 0.75rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
        font-size: 1.2rem;
        padding: 0.5rem 1rem;
        border-radius: 0.25rem;
        }

        .btn-primary:hover {
        background-color: #0069d9;
        border-color: #0062cc;
        }

    </style>
</head>
<body>

<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Добавить товар
</button>


<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Добавление товара</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="addProduct.php" method="post">
            <div class="mb-3">
                <label for="productName" class="form-label">Название товара</label>
                <input type="text" class="form-control" id="productName" name="productName">
            </div>
            <div class="mb-3">
                <label for="productDescription" class="form-label">Описание товара</label>
                <textarea class="form-control" id="productDescription" name="productDescription"></textarea>
            </div>
            <div class="mb-3">
                <label for="productPrice" class="form-label">Цена товара</label>
                <input type="number" class="form-control" id="productPrice" name="productPrice">
            </div>
            <div class="mb-3">
                <label for="productManufacturer" class="form-label">Производитель</label>
                <select class="form-select" id="productManufacturer" name="productManufacturer">
                    <?php
                    $manufacturers = getAllManufacturers();
                    foreach ($manufacturers as $manufacturer) {
                        echo "<option value='{$manufacturer['id_manufacter']}'>{$manufacturer['name_manufacter']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="productCategory" class="form-label">Категория</label>
                <select class="form-select" id="productCategory" name="productCategory">
                    <?php
                    $categories = getAllCategories();
                    foreach ($categories as $category) {
                        echo "<option value='{$category['id_category']}'>{$category['name_category']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="productDiscount" class="form-label">Скидка</label>
                <select class="form-select" id="productDiscount" name="productDiscount">
                    <?php
                    $discounts = getAllDiscounts();
                    foreach ($discounts as $discount) {
                        echo "<option value='{$discount['id_discount']}'>{$discount['amount']}%</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="productStatus" class="form-label">Статус</label>
                <select class="form-select" id="productStatus" name="productStatus">
                    <?php
                    $statuses = getAllStatuses();
                    foreach ($statuses as $status) {
                        echo "<option value='{$status['id_status']}'>{$status['name_status']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> -->
</body>
</html>
