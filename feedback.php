<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'super_market');

if (isset($_POST['submit'])) {
    $itemid  = $_POST['itemid'];
    $rating  = $_POST['rating'];
    $comment = $_POST['comment'];
    $userid  = $_SESSION['nationalid'];
    $q = "insert into feedback (userId, itemid, rating, comment) values ('$userid', $itemid, $rating, '$comment')";
    mysqli_query($conn, $q);
    echo "<div class='alert alert-success'>Feedback submitted!</div>";
}
$q = "select iid, iname from items";
$result = mysqli_query($conn, $q);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submit Feedback</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-info mb-4">
        <div class="container">
            <span class="navbar-brand">Customer Feedback</span>
            <a href="home.php" class="btn btn-light text-info">Home</a>
        </div>
    </nav>

    <div class="container">

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title text-info mb-4">Submit Feedback</h4>
                <form method="POST">
                    <div class="mb-3">
                        <label for="itemid" class="form-label">Select Item</label>
                        <select name="itemid" class="form-select" required>
                            <?php
                            while ($item = mysqli_fetch_assoc($result)) {
                                echo "<option value='$item[iid]'>$item[iname]</option>";
                            }
                            mysqli_close($conn);
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="rating" class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="5">5 - Very Good</option>
                            <option value="4">4 - Good</option>
                            <option value="3">3 - Average</option>
                            <option value="2">2 - Bad</option>
                            <option value="1">1 - Very Bad</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Comment</label>
                        <textarea name="comment" class="form-control" rows="4" placeholder="Leave a comment..."></textarea>
                    </div>

                    <button type="submit" name="submit" class="btn btn-info">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>