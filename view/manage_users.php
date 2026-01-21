<?php
require_once "../config/db.php";
$db = new Database();
$conn = $db->connect();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Users</title>
  <link rel="stylesheet" href="../css/manageuser.css">

</head>
<body>

<button class="secondary" onclick="goBack()">⬅ Back</button>

<h2 id="formTitle">Create User</h2>

<div class="form-box">
  <input type="hidden" id="user_id">

  <input type="text" id="fname" placeholder="First Name" required>
  <input type="text" id="lname" placeholder="Last Name" required>
  <input type="email" id="email" placeholder="Email" required>
  <input type="text" id="username" placeholder="Username" required>

  <br>

  <input type="password" id="password" placeholder="Password">
  <input type="password" id="confirm_password" placeholder="Confirm Password">

  <br>

  <select id="role">
    <option value="admin">Admin</option>
    <option value="teacher">Teacher</option>
    <option value="student">Student</option>
  </select>

  <br><br>

  <button onclick="saveUser()">Save User</button>
  <button class="secondary" onclick="resetForm()">Reset</button>
</div>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Username</th>
      <th>Email</th>
      <th>Role</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody id="userTable"></tbody>
</table>

<script>
function ajaxRequest(method, url, data, callback) {
  const xhr = new XMLHttpRequest();
  xhr.open(method, url, true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      callback(xhr.responseText);
    }
  };
  xhr.send(data);
}

function loadUsers() {
  ajaxRequest("GET", "user_api.php?action=list", null, function(res) {
    document.getElementById("userTable").innerHTML = res;
  });
}

function saveUser() {
  if (password.value !== confirm_password.value) {
    alert("Passwords do not match!");
    return;
  }

  const data =
    `id=${user_id.value}` +
    `&fname=${fname.value}` +
    `&lname=${lname.value}` +
    `&email=${email.value}` +
    `&username=${username.value}` +
    `&password=${password.value}` +
    `&role=${role.value}`;

  ajaxRequest("POST", "user_api.php?action=save", data, function() {
    loadUsers();
    resetForm();
  });
}

function editUser(id, f, l, e, u, r) {
  user_id.value = id;
  fname.value = f;
  lname.value = l;
  email.value = e;
  username.value = u;
  role.value = r;

  password.value = "";
  confirm_password.value = "";

  document.getElementById("formTitle").innerText = "Update User (Password Optional)";
}

function deleteUser(id) {
  if (confirm("Delete this user?")) {
    ajaxRequest("POST", "user_api.php?action=delete", "id=" + id, loadUsers);
  }
}

function resetForm() {
  user_id.value = "";
  fname.value = "";
  lname.value = "";
  email.value = "";
  username.value = "";
  password.value = "";
  confirm_password.value = "";
  role.value = "student";

  document.getElementById("formTitle").innerText = "Create User";
}

function goBack() {
  window.history.back();
}

loadUsers();
</script>

</body>
</html>
