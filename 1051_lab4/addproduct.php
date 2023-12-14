<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
    <link rel="stylesheet" href="css/addproduct.css">
</head>
<body>
<div class="container">
    <h1 class="footer">Add Nike Product Details</h1>
    <form class="form" name="AddBag" method="post" action="addproductprocess.php">
        <label>Product Name</label>
        <input class="input" name="bagname" type="text">

        <label>Category</label>
        <input type="radio" name="bagcat" value="Men's Fashion">Men's Fashion
        <input type="radio" name="bagcat" value="Women's Fashion">Women's Fashion<br><br>

        <label>Color</label>
        <input type="radio" name="bagcolor" value="Blue">Blue
        <input type="radio" name="bagcolor" value="White">White
        <input type="radio" name="bagcolor" value="Black">Black
        <input type="radio" name="bagcolor" value="Yellow">Yellow<br><br>

        <label>Quantity</label>
        <input class="input" name="bagqty" type="number" min="1" max="50">

        <label>Price</label>
        <input class="input" name="bagprice" type="number" min=1 max=100000>

        <input class="add" name="add" type="submit" value="Add">
        <input class="clear" name="clear" type="reset" value="Clear">
    </form>

    <div class="footer">
        <p>
            <a href="index.php" class="button">Cancel</a>
        </p>
    </div>
</div>

</body>
</html>
