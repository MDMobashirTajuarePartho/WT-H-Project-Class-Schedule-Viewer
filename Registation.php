<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $id = trim($_POST['id']);
    $password = trim($_POST['password']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $dob = $_POST['dob'];
    $user_type = $_POST['user_type']; // "faculty" or "student"

    // Simple validation
    if (empty($username) || empty($id) || empty($password) || empty($email) || empty($user_type) || empty($gender)) {
        $error = "Please fill in all required fields!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address!";
    } else {
        // Store data in session (for demo purpose)
        $_SESSION['users'][$id] = [
            'username' => $username,
            'password' => $password,
            'email' => $email,
            'phone' => $phone,
            'gender' => $gender,
            'address' => $address,
            'dob' => $dob,
            'user_type' => $user_type
        ];

        $success = "Registration successful! You can now login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration - Class Schedule Viewer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h1>Registration</h1>
        <?php
        if (!empty($error)) echo "<p class='error'>$error</p>";
        if (!empty($success)) echo "<p style='color:lightgreen;text-align:center;'>$success</p>";
        ?>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Full Name" required>
            <input type="text" name="id" placeholder="Faculty/Student ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="email" name="email" placeholder="Email" required
                   pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                   title="Enter a valid email address">
            <input type="text" name="phone" placeholder="Phone Number">
             <input type="text" name="address" placeholder="Address">
            
            <label >Gender:</label>
            <label style ="color : black; "><input type="radio" name="gender" value="Male" required> Male</label>
            <label style ="color : black; "><input type="radio" name="gender" value="Female" required> Female</label>
            <label style ="color : black; "><input type="radio" name="gender" value="Other" required> Other</label>

           
            
            <label>Date of Birth:</label>
            <input type="date" name="dob" required>

            <label>User Type:</label>
            <label style ="color : black; "><input type="radio" name="user_type" value="faculty" required> Faculty</label>
            <label style ="color : black; "><input type="radio" name="user_type" value="student" required> Student</label>
            
            <button type="submit">Register</button>
        </form>
        <p style="text-align:center;margin-top:10px;">
            Already registered? <a href="login.php" style="color: red;">Login Here</a>
        </p>
    </div>
</body>
</html>
