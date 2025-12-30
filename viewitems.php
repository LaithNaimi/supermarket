<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shop Items</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 .justify-content-center">
        <div class="container">
            <a href="viewcart.php" class="btn btn-light text-success me-2">View Cart</a>
            <a href="home.php" class="btn btn-light text-success">Home</a>
            <a href="wishlist.php" class="btn btn-light text-success me-2">View Wish List</a>
        </div>
    </nav>

    <div class="container">
        <h1 class="text-center text-success mb-4">Available Items</h1>

        <?php
        $conn = mysqli_connect('localhost', 'root', '', 'super_market');

        if (!$conn)
            echo '<div class="alert alert-danger">Database connection failed.</div>';

        $q = "select  * from items";
        $result = mysqli_query($conn, $q);

        if (mysqli_num_rows($result) > 0) {
            echo "<table class='table table-bordered table-hover align-middle text-center'>
            <thead class='table-success'><tr>
                <th>Item Name</th>
                <th>Price (JD)</th>
                <th>Expiry Date</th>
                <th>Details</th>
            </tr></thead><tbody>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>$row[iname]</td>
                    <td>$row[price]</td>
                    <td>$row[iexp]</td>
                    <td>
                        <a href='buyitem.php?itemid=$row[iid]' class='btn btn-outline-success btn-sm'>
                            View
                            <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-arrow-right-circle ms-1' viewBox='0 0 16 16'>
                                <path fill-rule='evenodd' d='M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z'/>
                            </svg>
                        </a>
                    </td>
                  </tr>";
            }
            echo '</tbody></table>';
        } else
            echo '<div class="alert alert-danger">No items found.</div>';
        mysqli_close($conn);
        ?>
    </div>

</body>

</html>