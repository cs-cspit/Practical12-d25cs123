<?php include ('dbconnection.php'); ?>
<!DOCTYPE html>
<html>
<head>
  <title>User Manager</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>User List</h2>
  <a href="insert.php" class="button">Add New User</a><br><br>
  <table>
    <tr>
      <th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['fname']}</td>
        <td>{$row['lname']}</td>
        <td>{$row['email']}</td>
        <td>
          <a href='edit.php?id={$row['id']}' class='button'>Edit</a>
          <a href='read.php?id={$row['id']}' class='button'>View</a>
          <a href='index.php?delete={$row['id']}' class='button' style='background:#dc3545;'>Delete</a>
        </td>
      </tr>";
    }

    // Handle delete
    if (isset($_GET['delete'])) {
      $id = $_GET['delete'];
      $conn->query("DELETE FROM users WHERE id=$id");
      header("Location: index.php");
    }
    ?>
  </table>
</body>
</html>