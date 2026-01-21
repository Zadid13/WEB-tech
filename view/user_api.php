<?php
require_once "../config/db.php";
$db = new Database();
$conn = $db->connect();

$action = $_GET['action'] ?? '';

/* LIST USERS */
if ($action === "list") {
  $res = $conn->query("SELECT id, fname, lname, email, username, role FROM users");

  while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['id']}</td>
      <td>{$row['fname']} {$row['lname']}</td>
      <td>{$row['username']}</td>
      <td>{$row['email']}</td>
      <td>{$row['role']}</td>
      <td>
        <button onclick=\"editUser(
          '{$row['id']}',
          '{$row['fname']}',
          '{$row['lname']}',
          '{$row['email']}',
          '{$row['username']}',
          '{$row['role']}'
        )\">Edit</button>
        <button class='delete' onclick=\"deleteUser({$row['id']})\">Delete</button>
      </td>
    </tr>";
  }
}

/* CREATE / UPDATE USER */
if ($action === "save") {
  $id = $_POST['id'];
  $password = $_POST['password'];

  if ($id) {
    if (!empty($password)) {
      $hashed = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $conn->prepare(
        "UPDATE users SET fname=?, lname=?, email=?, username=?, role=?, password=? WHERE id=?"
      );
      $stmt->bind_param(
        "ssssssi",
        $_POST['fname'],
        $_POST['lname'],
        $_POST['email'],
        $_POST['username'],
        $_POST['role'],
        $hashed,
        $id
      );
    } else {
      $stmt = $conn->prepare(
        "UPDATE users SET fname=?, lname=?, email=?, username=?, role=? WHERE id=?"
      );
      $stmt->bind_param(
        "sssssi",
        $_POST['fname'],
        $_POST['lname'],
        $_POST['email'],
        $_POST['username'],
        $_POST['role'],
        $id
      );
    }
  } else {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare(
      "INSERT INTO users (fname, lname, email, username, password, role)
       VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
      "ssssss",
      $_POST['fname'],
      $_POST['lname'],
      $_POST['email'],
      $_POST['username'],
      $hashed,
      $_POST['role']
    );
  }

  $stmt->execute();
}

/* DELETE USER */
if ($action === "delete") {
  $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
  $stmt->bind_param("i", $_POST['id']);
  $stmt->execute();
}
