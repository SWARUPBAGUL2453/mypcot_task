<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Edit Dealer Information</title>
</head>
<body>
    <div class="container">
        <header class="d-flex justify-content-between my-4">
            <h1>Edit Dealer Information</h1>
            <div>
                <a href="index.php" class="btn btn-primary">Back</a>
            </div>
        </header>

          <?php 
            if(isset($_GET["id"])){
                $id = $_GET["id"];
                include("connect.php");
                $sql = "SELECT * FROM dealer WHERE id=$id";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_array($result);
            
            ?>
            
        <form action="process.php" method="post">
            <div class="form-element my-4">
               <input type="text" class="form-control" name="dealer" placeholder="Deler Name" value="<?php echo $row["dealer"]?>">
           </div>
            <div class="form-element my-4">
                <input type="text" class="form-control" name="product" placeholder="Product Name" value="<?php echo $row["product"]?>">
            </div>
            <div class="form-element my-4 ">
                <select name="payment" id="" class="form-control">
                    <option value="">Select Payment Mood</option>
                    <option value="Cash" <?php if($row["payment"] == "Cash"){echo "selected";}?>>Cash</option>
                    <option value="Credit" <?php if($row["payment"] == "Credit"){echo "selected";}?>>Credit</option>
                    <option value="Partial Payment" <?php if($row["payment"] == "Partial Payment"){echo "selected";}?>>Partial Payment</option>
                </select>
            </div>
            <div class="form-element my-4">
                <input type="text" class="form-control" name="description" placeholder="Payment Description" value="<?php echo $row["description"]?>">
            </div>
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="form-elemnt">
                <input type="submit" class="btn btn-success" name="edit" value="Update Details">
            </div>
        </form>
        <?php
            }
        ?>
    </div>
</body>
</html>