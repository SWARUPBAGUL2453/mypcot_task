<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Dealer Details</title>
    <style>
      .dealer-details{
        background-color: #f5f5f5;
        padding: 50px;

      }
    </style>
</head>
<body>
    <div class="container">
            <header class="d-flex justify-content-between my-4">
            <h1>Dealer List</h1>
            <div>
                <a href="index.php" class="btn btn-primary">Back</a>
            </div>
        </header>
        <div class="dealer-details my-4">
            <?php 
            if(isset($_GET["id"])){
                $id = $_GET["id"];
                include("connect.php");
                $sql = "SELECT * FROM dealer WHERE id=$id";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_array($result);
            ?>
            <h2>Dealer</h2>
            <p><?php echo $row["dealer"]; ?></p>
            <h2>Description</h2>
            <p><?php echo $row["description"]; ?></p>
            <h2>Payment Mode</h2>
            <p><?php echo $row["payment"]; ?></p>
            <h2>Product</h2>
            <p><?php echo $row["product"]; ?></p>

            <?php
            }

            ?>
        </div>
    </div>
</body>
</html>