<?php 
// 1. Force errors to show on screen
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Check if db.php exists
if (!file_exists('db.php')) {
    die("Error: db.php file is missing in this folder!");
}

include('db.php'); 

// 3. Check if connection is working
if (!$conn) {
    die("Database connection variable is not working.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Report Debug</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #fff; color: #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; }
    </style>
</head>
<body>
    <h1>System Report Page</h1>
    <a href="index.php">Go Back to Home</a>
    <hr>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Type</th>
            <th>Category</th>
        </tr>
        <?php
        // 4. Test the query
        $query = "SELECT * FROM items";
        $result = mysqli_query($conn, $query);

        if (!$result) {
            echo "SQL Error: " . mysqli_error($conn);
        } elseif (mysqli_num_rows($result) == 0) {
            echo "<tr><td colspan='4'>No data found. Please add something via index.php first!</td></tr>";
        } else {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td>{$row['type']}</td>
                        <td>{$row['category']}</td>
                      </tr>";
            }
        }
        ?>
    </table>
</body>
</html>