<?php
include("C:\Users\User\Desktop\html\new.php\new.php");
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>  Sri Lakshmi Balaji Crackers  </title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fffbe8;
      text-align: center;
    }
    h1 {
      background: #ff8800;
      color: white;
      padding: 15px;
      border-radius: 10px;
    }
    .product {
      border: 1px solid #ccc;
      border-radius: 10px;
      width: 200px;
      text-align: center;
      padding: 10px;
      margin: 10px;
      display: inline-block;
      background: white;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    img {
      width: 100%;
      border-radius: 10px;
      height: 150px;
      object-fit: cover;
    }
    .price {
      color: green;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h1>  Sri Lakshmi Balaji Crackers  </h1>

  <div class="product-list">
    <?php
    if (mysqli_num_rows($result) > 0) {
      while($row = mysqli_fetch_assoc($result)) {
        echo "<div class='product'>";
        echo "<img src='" . $row['image_url'] . "' alt='" . $row['name'] . "'>";
        echo "<h3>" . $row['name'] . "</h3>";
        echo "<p class='price'>₹" . $row['price'] . "</p>";
        echo "<p>" . $row['description'] . "</p>";
        echo "</div>";
      }
    } else {
      echo "<p>No products found.</p>";
    }
    mysqli_close($conn);
    ?>
  </div>
</body>
</html>

