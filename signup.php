<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Enrollment System</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f0f2f5; }
        .card { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        label { font-size: 0.8em; color: #666; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 10px; }
        button:hover { background: #218838; }
        .link { text-align: center; margin-top: 15px; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align:center;">Create Account</h2>
        <form action="process.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <label>Profile Picture:</label>
            <input type="file" name="profile_pix" accept="image/*" required>

            <button type="submit" name="signup_btn">Register Now</button>
        </form>
        <div class="link">
            Naa nay account? <a href="login.php">Login na</a>
        </div>
    </div>
</body>
</html>

