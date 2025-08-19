<?php
    require "connectdb.php";
    $category_id = isset($_GET['category']) ? $_GET['category'] : '';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : '';
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $query = "SELECT p.*, c.name_category, m.name_manufacter
    FROM product p
    JOIN category c ON p.id_category = c.id_category
    JOIN manufacter m ON p.id_manufacter = m.id_manufacter";

    if (!empty($search)) {
        $query .= " WHERE p.name_product LIKE '%$search%'";
    }

    if (!empty($category_id)) {
        if (!empty($search)) {
           $query .= " AND p.id_category = $category_id";
        } else {
            $query .= " WHERE p.id_category = $category_id";
        }
    }

    if (!empty($sort)) {
        $query .= " ORDER BY p.cost $sort";
    }

    $result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cafe Street</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: rgb(246, 234, 218);
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
        }
        header img {
            height: 50px;
        }
        header nav {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        header nav li {
            margin-left: 20px;
        }
        header nav a {
            color: #fff;
            text-decoration: none;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 900px;
            max-height: 900px;
            margin: 0 auto;
            padding: 20px;
        }
        .card {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            overflow: hidden;
            position: relative;
            width: calc(33.333% - 20px);
        }
        .card img {
            display: block;
            height: 200px;
            object-fit: cover;
            margin: 0 auto;
            width: 100%;
        }
        .card h3 {
            margin: 0;
            padding: 10px;
        }
        /* .card .views {
            background-color: #333;
            border-radius: 5px;
            color: #fff;
            font-size: 12px;
            padding: 2px 5px;
            position: absolute;
            top: 10px;
            right: 10px;
        } */
        .card .types {
            display: flex;
            /* justify-content: space-between; */
            margin: 10px 0;
            padding: 0 10px;
        }
        .card .types span {
            background-color: #333;
            border-radius: 5px;
            color: #fff;
            margin-left: 5px;
            font-size: 12px;
            padding: 2px 5px;
        }
        .card .cart {
            background-color: #333;
            border-radius: 50%;
            height: 30px;
            position: absolute;
            right: 10px;
            bottom: 3px;
            width: 30px;
        }
        .card .price {
            background-color: rgb(246, 234, 218);
            color: #333;
            border-radius: 15%;
            height: 20px;
            position: absolute;
            left: 10px;
            bottom: 3px;
            width: 50px;
        }
        .price .currency {
            font-size: 12px;
            font-weight: bold;
            
            color: #333;
        }

        .search-bar {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            flex-basis: 50%;
        }

        .search-bar input[type="text"] {
            padding: 10px;
            border: none;
            border-radius: 5px 0 0 5px;
            font-size: 16px;
            color: #333;
            width: 200px;
        }

        .search-bar button {
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 0 5px 5px 0;
            padding: 10px;
            cursor: pointer;
        }

        .search-bar button:hover {
            background-color: #555;
        }

        .filters,
        .sort-by {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            flex-basis: 25%;
        }

        .filters span,
        .sort-by span {
            font-size: 14px;
            font-weight: bold;
            margin-right: 10px;
        }

        .filters select,
        .sort-by select {
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
            cursor: pointer;
            width: 150px;
        }

        .filters select option,
        .sort-by select option {
            padding: 10px;
            font-size: 16px;
            color: #333;
        }
        .container_component {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 20px;
        }

    </style>
</head>
<body>
    <header>
        <img src="images/cofee_logo.jpeg" alt="Cafe Street" width="60" height="50">
        <h1 >Cafe Street</h1>
        <nav>
            <ul>
                <li><a href="#">About us</a></li>
                <li><a href="#">Our products</a></li>
                <li><a href="#">Delivery</a></li>
            </ul>
        </nav>
    </header>
    <div class="container_component">
        <div class="search-bar">
            <form action="main.php" method="get">
                <input type="text" name="search" placeholder="Поиск по названию продукта">
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
        </div>

        <div class="filters">
            <span>Категория:</span>
                <form action="main.php" method="get">
                    <select name="category">
                        <option value="">Все категории</option>
                        <?php
                        $query_categories = mysqli_query($conn, "SELECT * FROM category");
                        while ($category = mysqli_fetch_assoc($query_categories)):
                        ?>
                            <option value="<?= $category['id_category'] ?>" <?= ($_GET['category'] == $category['id_category']) ? 'selected' : '' ?>><?= $category['name_category'] ?></option>
                        <?php endwhile; ?>
                    </select>
                <button type="submit">Фильтровать</button>
            </form>
        </div>

        <div class="sort-by">
            <span>Сортировать по:</span>
            <form action="main.php" method="get">
                <select name="sort">
                    <option value="">Сортировать по цене</option>
                    <option value="ASC">По возрастанию</option>
                    <option value="DESC">По убыванию</option>
                </select>
                <button type="submit">Сортировать</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <?php while ($product = mysqli_fetch_assoc($result)): ?>
            <div class="card">

                <img src="images/<?= $product['image_path'] ?>" alt="<?= $product['name_product'] ?>">
                <h3><?= $product['name_product'] ?></h3>
                <div class="types">
                    <span><?= $product['name_category'] ?></span>
                    <span ><?= $product['name_manufacter'] ?></span>
                </div>
                <div style="display:flex; justify-content: space-between;margin: 20px;">
                   <img src="images/basket.png" alt="Cart" class="cart">
                   <div class="price"><?= $product['cost'] ?> <span class="currency">руб.</span></div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
