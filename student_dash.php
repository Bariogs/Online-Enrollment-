<?php
session_start();

// --- DEBUGGING BAR (Pang-check kung naay sulod ang session) ---
// Kung okay na ang tanan, pwede na ni nimo i-delete gikan sa line 6 hangtod 10
if (!isset($_SESSION['school_id'])) {
    $debug_msg = "<span style='color:red;'>WALA NAKITA ANG ID SA SESSION!</span>";
} else {
    $debug_msg = "<span style='color:green;'>ID FOUND: " . $_SESSION['school_id'] . "</span>";
}

// Proteksyon: Check kung student ba gyud ang naka-login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Enrollment System</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; display: flex; flex-direction: column; align-items: center; justify-content: >
        /* Debug bar style */
        .debug-bar { background: #333; color: white; padding: 10px; width: 100%; text-align: center; position: absolute; top: 0; font-size: 12px; }

        .card { background: white; width: 380px; padding: 40px; border-radius: 15px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; border-top: 8px solid>        .profile-img { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 5px solid #e9ecef; margin-bottom: 20px; }
        .name { font-size: 24px; font-weight: bold; color: #2d3436; margin: 0; }
        .id-badge { display: inline-block; background: #007bff; color: white; padding: 5px 20px; border-radius: 50px; font-weight: 600; margin: 15px 0; font-size: 18px>        .info-box { text-align: left; background: #f8f9fa; padding: 15px; border-radius: 10px; margin-top: 20px; }
        .info-row { font-size: 14px; color: #636e72; margin-bottom: 10px; border-bottom: 1px solid #dfe6e9; padding-bottom: 5px; }
        .info-row b { color: #2d3436; float: right; }
        .logout { display: block; margin-top: 30px; color: #ff7675; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .logout:hover { color: #d63031; text-decoration: underline; }
    </style>
    </head>
<body>

    <div class="debug-bar">
        System Debug: <?php echo $debug_msg; ?> | Logged in as: <?php echo $_SESSION['username'] ?? 'Guest'; ?>
    </div>

    <div class="card">
        <?php
            $pic = (!empty($_SESSION['pix'])) ? $_SESSION['pix'] : 'default.png';
        ?>
        <img src="uploads/<?php echo $pic; ?>" class="profile-img" alt="Student Photo">

        <p class="name"><?php echo $_SESSION['fullname'] ?? 'Student Name'; ?></p>

        <div class="id-badge">
            <?php echo $_SESSION['school_id'] ?? 'NO ID ASSIGNED'; ?>
        </div>

        <div class="info-box">
            <div class="info-row">Username: <b><?php echo $_SESSION['username'] ?? 'N/A'; ?></b></div>
            <div class="info-row">Role: <b><?php echo ucfirst($_SESSION['role'] ?? 'student'); ?></b></div>
            <div class="info-row">Status: <b style="color: #2ecc71;">Active / Enrolled</b></div>
        </div>

        <a href="logout.php" class="logout">Sign Out From System</a>
    </div>

</body>
</html>