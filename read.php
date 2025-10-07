<?php include ('dbconnection.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>View User</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
  <style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f6f8;
    color: #333;
    padding: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 30px;
    max-width: 400px;
    width: 100%;
    text-align: left;
  }

  .card h2 {
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 24px;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
  }

  .card p {
    margin: 10px 0;
    font-size: 16px;
  }

  .card p strong {
    display: inline-block;
    width: 100px;
    color: #555;
  }

  .back-link {
    display: inline-block;
    margin-top: 20px;
    padding: 8px 14px;
    background-color: #007BFF;
    color: white;
    text-decoration: none;
    border-radius: 6px;
  }

  .back-link:hover {
    background-color: #0056b3;
  }
</style>
</head>
<body>
  <?php
  if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM users WHERE id=$id");

    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
      echo "<div class='card'>
              <h3>User Details</h3>
              <p><strong>ID:</strong> {$row['id']}</p>
              <p><strong>First Name:</strong> {$row['fname']}</p>
              <p><strong>Last Name:</strong> {$row['lname']}</p>
              <p><strong>Email:</strong> {$row['email']}</p>
              <a href='index.php'>Back to List</a>
            </div>";
    } else {
      echo "<p>User not found.</p>";
    }
  } else {
    echo "<p>No user ID provided.</p>";
  }
  ?>
</body>
</html>