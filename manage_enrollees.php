<?php
session_start();
include 'db_connect.php';

// Check kon logged in ba
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

// Action Logic (Accept/Decline)
if (isset($_POST['action_btn'])) {
    $id = $_POST['enroll_id'];
    $stat = $_POST['status'];
    $feed = $_POST['feedback'];

    $update = "UPDATE enrollments SET status='$stat', admin_feedback='$feed' WHERE id='$id'";
    mysqli_query($conn, $update);
    header("Location: manage_enrollees.php");
    exit();
}

// Kuhaon ang data
$res = mysqli_query($conn, "SELECT enrollments.*, users.fullname FROM enrollments JOIN users ON enrollments.student_id = users.student_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Enrollees</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f0f2f5; }
        .box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .back-link { display: inline-block; margin-bottom: 15px; padding: 10px; background: #333; color: white; text-decoration: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

<div class="box">
    <a href="admin_dash.php" class="back-link">← Back to Dashboard</a>

    <h2>Manage Student Enrollees</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Subject</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?php echo $row['fullname']; ?></td>
            <td><?php echo $row['subject_name']; ?></td>
            <td><b><?php echo $row['status']; ?></b></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="enroll_id" value="<?php echo $row['id']; ?>">
                    <input type="text" name="feedback" placeholder="Note" value="<?php echo $row['admin_feedback']; ?>">

                    <button type="submit" name="action_btn" onclick="this.form.status.value='Approved'">Accept</button>
                    <button type="submit" name="action_btn" onclick="this.form.status.value='Rejected'" style="color:red;">Decline</button>
                     <input type="hidden" name="status" value="">
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>