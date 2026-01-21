<!DOCTYPE html>
<html lang="en">
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="../css/forgetpassword.css">
    <style>
        .message { margin-top: 10px; font-weight: bold; }
        .error { color: red; }
        .success { color: green; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Forgot Password</h2>

    <label>Email</label>
    <input type="email" id="email" required>

    <label>New Password</label>
    <input type="password" id="new_password" required>

    <label>Confirm New Password</label>
    <input type="password" id="confirm_password" required>

    <button onclick="resetPassword()">Reset Password</button>

    <div id="message" class="message"></div>
</div>

<script>
function resetPassword() {
    const email = document.getElementById("email").value;
    const newPassword = document.getElementById("new_password").value;
    const confirmPassword = document.getElementById("confirm_password").value;
    const message = document.getElementById("message");

    if (newPassword !== confirmPassword) {
        message.innerHTML = "Passwords do not match!";
        message.className = "message error";
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "forgot_password_process.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            message.innerHTML = xhr.responseText;
            message.className = xhr.responseText.includes("successful")
                ? "message success"
                : "message error";
        }
    };

    xhr.send(
        "email=" + encodeURIComponent(email) +
        "&new_password=" + encodeURIComponent(newPassword)
    );
}
</script>

</body>
</html>
