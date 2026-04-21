<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lost and Found System</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        form { margin-bottom: 30px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        input, textarea, select, button { width: 100%; padding: 10px; margin: 5px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background-color: #28a745; color: white; cursor: pointer; border: none; font-weight: bold; }
        button:hover { background-color: #218838; }
        .item-card { border-left: 5px solid #007bff; background: #fff; padding: 15px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .tag { display: inline-block; padding: 3px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .lost { background: #ffcccc; color: #cc0000; }
        .found { background: #ccffcc; color: #006600; }
        nav { text-align: center; margin-bottom: 20px; }
        nav a { text-decoration: none; color: #007bff; font-weight: bold; margin: 0 10px; }
    </style>
</head>
<body>

<div class="container">
    <nav>
        <a href="index.php">Home</a> | 
        <a href="report.php">Project Report</a>
    </nav>

    <h1>Lost & Found Portal</h1>

    <?php
    if(isset($_POST['submit'])){
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $desc = mysqli_real_escape_string($conn, $_POST['description']);
        $type = $_POST['type'];
        $category = mysqli_real_escape_string($conn, $_POST['category']);

        $sql = "INSERT INTO items (title, description, type, category) VALUES ('$title', '$desc', '$type', '$category')";
        if(mysqli_query($conn, $sql)){
            echo "<p style='color:green; text-align:center;'>Post added successfully!</p>";
        }
    }
    ?>

    <form action="index.php" method="POST">
        <h3>Report New Item</h3>
        <input type="text" name="title" placeholder="What did you lose or find?" required>
        <input type="text" name="category" placeholder="Category (e.g. Electronics, Keys)">
        <select name="type">
            <option value="lost">I Lost This</option>
            <option value="found">I Found This</option>
        </select>
        <textarea name="description" placeholder="Provide some details..." rows="3"></textarea>
        <button type="submit" name="submit">Post to System</button>
    </form>

    <hr>

    <h2>Recent Reports</h2>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
    while($row = mysqli_fetch_assoc($result)) {
        $typeClass = ($row['type'] == 'lost') ? 'lost' : 'found';
        echo "<div class='item-card'>";
        echo "<h3>" . htmlspecialchars($row['title']) . " <span class='tag $typeClass'>" . $row['type'] . "</span></h3>";
        echo "<p><strong>Category:</strong> " . htmlspecialchars($row['category']) . "</p>";
        echo "<p>" . htmlspecialchars($row['description']) . "</p>";
        echo "<small>Posted on: " . $row['created_at'] . "</small>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>