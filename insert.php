<?php include 'dbconnection.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Add User</title>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet"> -->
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

  .form-card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 30px;
    max-width: 500px;
    width: 100%;
  }

  .form-card h2 {
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 24px;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
  }

  input[type="text"],
  input[type="email"] {
    width: 100%;
    padding: 10px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
  }

  input[type="submit"] {
    background-color: #28a745;
    color: #333;
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 10px;
  }

  input[type="submit"]:hover {
    background-color: #218838;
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
  <div class="form-card">
  <h2>Add New User</h2>
  <form method="post">
    <input type="text" name="fname" placeholder="First Name" required>
    <input type="text" name="lname" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="submit" value="Add User">
  </form>
</div>
  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO users (fname, lname, email) VALUES ('$fname', '$lname', '$email')");
    header("Location: index.php");
  }
  ?>
</body>
</html>