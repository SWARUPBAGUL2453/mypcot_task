<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Add New Dealer</title>
</head>
<body>
    <div class="container">
        <header class="d-flex justify-content-between my-4">
            <h1>Add New Dealer</h1>
            <div>
                <a href="index.php" class="btn btn-primary">Back</a>
            </div>
        </header>
        <form action="process.php" method="post">
            <div class="form-element my-4">
               <input type="text" class="form-control" name="dealer" placeholder="Deler Name">
           </div>
            <div class="form-element my-4">
                <input type="text" class="form-control" name="product" placeholder="Product Name">
            </div>
            <div class="form-element my-4 ">
                <select name="payment" id="" class="form-control">
                    <option value="">Select Payment Mood</option>
                    <option value="Cash">Cash</option>
                    <option value="Credit">Credit</option>
                    <option value="Partial Payment">Partial Payment</option>
                </select>
            </div>
            <div class="form-element my-4">
                <input type="text" class="form-control" name="description" placeholder="Payment Description">
            </div>
            <div class="form-elemnt">
                <input type="submit" class="btn btn-success" name="create" value="Add Details">
            </div>
        </form>
    </div>
</body>
</html>