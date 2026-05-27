<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Dealer List</title>
</head>

<body>
    <div class="container">
        <header class="d-flex justify-content-between my-4">
            <h1>Dealer List</h1>
            <div>
                
                    <a href="create.php" class="btn btn-primary">Add New Dealer</a>
                
                
                    <a href="logout.php" class="btn btn-danger">
                        Logout
                    </a>
                
            </div>

        </header>
        <?php
        session_start();

        if (!isset($_SESSION["user"])) {

            header("Location: login.php");
            exit();
        }



        if (isset($_SESSION["create"])) {
        ?>
            <div class="alert alert-success">
                <?php
                echo $_SESSION["create"];
                // unset($_SESSION["create"]);
                unset($_SESSION["create"]);
                ?>
            </div>
        <?php
        }


        ?>
        <?php
        // session_start();
        if (isset($_SESSION["edit"])) {
        ?>
            <div class="alert alert-success">
                <?php
                echo $_SESSION["edit"];
                unset($_SESSION["edit"]);
                ?>
            </div>
        <?php
        }


        ?>
        <?php
        // session_start();
        if (isset($_SESSION["delete"])) {
        ?>
            <div class="alert alert-success">
                <?php
                echo $_SESSION["delete"];
                unset($_SESSION["delete"]);
                ?>
            </div>
        <?php
        }


        ?>


        <form action="" method="GET" class="mb-4">

            <div class="row">

                <div class="col-md-10">
                    <input
                        type="search"
                        name="search"
                        class="form-control"
                        placeholder="Search dealer, product or payment mode..."
                        value="<?php
                                if (isset($_GET['search'])) {
                                    echo $_GET['search'];
                                }
                                ?>">
                </div>

                <div class="col-md-2 d-flex gap-2">

                    <button type="submit" class="btn btn-primary w-100">
                        Search
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Reset
                    </a>

                </div>

            </div>

        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Dealer</th>
                    <th>Product</th>
                    <th>Payment Mode</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                include("connect.php");
                // $sql = "SELECT * FROM dealer";
                if (isset($_GET['search'])) {

                    $search = mysqli_real_escape_string($conn, $_GET['search']);

                    $sql = "SELECT * FROM dealer 
            WHERE dealer LIKE '%$search%' 
            OR product LIKE '%$search%' 
            OR payment LIKE '%$search%'";
                } else {
                    $sql = "SELECT * FROM dealer";
                }
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_array($result)) {

                ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo $row["dealer"]; ?></td>
                        <td><?php echo $row["product"]; ?></td>
                        <td><?php echo $row["payment"]; ?></td>


                        <td>
                            <a href="readMore.php?id=<?php echo $row["id"]; ?>" class="btn btn-info">Read more</a>
                            <a href="edit.php?id=<?php echo $row["id"]; ?>" class="btn btn-warning">Edit</a>
                            <a href="delete.php?id=<?php echo $row["id"]; ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php
                }



                ?>
            </tbody>

        </table>
    </div>
</body>

</html>