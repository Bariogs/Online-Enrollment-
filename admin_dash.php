<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 1. PAYMENT LOGIC
if (isset($_POST['pay_btn'])) {
    $enroll_id = mysqli_real_escape_string($conn, $_POST['enroll_id']);
    $payment_amount = (float)$_POST['payment_amount'];
    $date_now = date("Y-m-d H:i:s");

    $update_sql = "UPDATE enrollments SET
                   amount_paid = amount_paid + $payment_amount,
                   date_paid = '$date_now',
                   status = 'Approved',
                   admin_feedback = 'Paid ₱" . number_format($payment_amount, 2) . " on " . date("M d, Y") . "'
                   WHERE id = '$enroll_id'";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                window.open('receipt.php?id=$enroll_id', '_blank');
                window.location.href='admin_dash.php';
              </script>";
    }
}

// 2. STATS DATA
$rev_res = mysqli_query($conn, "SELECT SUM(amount_paid) as total FROM enrollments");
$total_revenue = mysqli_fetch_assoc($rev_res)['total'] ?? 0;

$enrolled_res = mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) as total FROM enrollments WHERE status = 'Approved'");
$total_enrolled = mysqli_fetch_assoc($enrolled_res)['total'] ?? 0;

$pending_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM enrollments WHERE status = 'Pending'");
$total_pending = mysqli_fetch_assoc($pending_res)['total'] ?? 0;
// 3. SEARCH LOGIC
$search_results = null;
if (isset($_GET['search_name']) && !empty($_GET['search_name'])) {
    $name = mysqli_real_escape_string($conn, $_GET['search_name']);
    $search_query = "SELECT enrollments.*, users.fullname
                     FROM enrollments
                     JOIN users ON enrollments.student_id = users.student_id
                     WHERE users.fullname LIKE '%$name%' OR enrollments.student_id LIKE '%$name%'";
    $search_results = mysqli_query($conn, $search_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | CSFJ</title>
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #64748b;
            --success: #22c55e;
            --danger: #ef4444;
            --dark: #1e293b;
            --light: #f8fafc;
        }

        body { font-family: 'Inter', system-ui, sans-serif; background-color: #f1f5f9; margin: 0; color: var(--dark); }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }

        /* Modern Top Nav */
        .navbar {
            background: white; padding: 15px 30px; border-radius: 15px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1); margin-bottom: 30px;
        }
        .nav-brand { font-size: 20px; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; }
        .nav-actions { display: flex; gap: 10px; align-items: center; }
         /* Action Buttons */
        .btn {
            padding: 10px 18px; border-radius: 8px; font-weight: 600; font-size: 13px;
            text-decoration: none; cursor: pointer; transition: 0.2s; border: none;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-blue { background: var(--primary); color: white; }
        .btn-outline { border: 1.5px solid #e2e8f0; color: var(--secondary); background: white; }
        .btn-blue:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-outline:hover { background: #f8fafc; border-color: #cbd5e1; }

        /* Stats Section */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1); }
        .stat-label { color: var(--secondary); font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 8px; display: block; }
        .stat-value { font-size: 28px; font-weight: 700; display: block; }
        .val-revenue { color: var(--success); }

        /* Search & Table Section */
        .main-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1); }
        .search-group { display: flex; gap: 10px; margin: 20px 0; }
        .search-input { flex: 1; padding: 12px 15px; border: 1.5px solid #e2e8f0; border-radius: 10px; font-size: 15px; outline: none; }
        .search-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; padding: 15px; color: var(--secondary); font-size: 12px; text-transform: uppercase; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .name-link { color: var(--primary); font-weight: 600; cursor: pointer; }
        .name-link:hover { text-decoration: underline; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .badge-pending { background: #fef3c7; color: #92400e; }
         /* Modal Design */
        .modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(4px); z-index: 999; }
        .modal-content {
            background: white; width: 100%; max-width: 380px; margin: 100px auto;
            padding: 30px; border-radius: 20px; text-align: center; position: relative;
        }
        .m-pay-input { width: 100%; padding: 15px; font-size: 24px; text-align: center; border-radius: 12px; border: 2px solid #e2e8f0; margin: 20px 0; font-weight: 70>    </style>
</head>
<body>

<div class="container">
    <div class="navbar">
        <div class="nav-brand">CSFJ ADMIN</div>
        <div class="nav-actions">
            <a href="manage_enrollees.php" class="btn btn-outline">📋 Manage Enrollees</a>
            <a href="receipt.php" class="btn btn-outline">📄 All Receipts</a>
            <span style="color: #e2e8f0; margin: 0 10px;">|</span>
            <a href="logout.php" class="btn" style="color: var(--danger);">Logout</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-label">Total Revenue</span>
            <span class="stat-value val-revenue">₱<?php echo number_format($total_revenue, 2); ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Enrolled Students</span>
            <span class="stat-value"><?php echo $total_enrolled; ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Pending Requests</span>
            <span class="stat-value" style="color: #f59e0b;"><?php echo $total_pending; ?></span>
        </div>
    </div>
     <div class="main-card">
        <h3 style="margin:0; font-size: 18px;">Student Payment Search</h3>
        <form method="GET" class="search-group">
            <input type="text" name="search_name" class="search-input" placeholder="Enter student name or ID number..." value="<?php echo $_GET['search_name'] ?? ''; ?>            <button type="submit" class="btn btn-blue">Search Records</button>
        </form>

        <?php if ($search_results): ?>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Subject Enrolled</th>
                        <th>Balance Due</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = mysqli_fetch_assoc($search_results)):
                    $total_bill = ($row['units'] * 250) + 700;
                    $balance = $total_bill - $row['amount_paid'];
                ?>
                    <tr>
                        <td class="name-link" onclick="openPayModal('<?php echo $row['fullname']; ?>', <?php echo $balance; ?>, <?php echo $row['id']; ?>)">
                            <?php echo $row['fullname']; ?>
                        </td>
                        <td><?php echo $row['subject_name']; ?></td>
                        <td style="font-weight: 700; color: var(--danger);">₱<?php echo number_format($balance, 2); ?></td>
                        <td><span class="badge badge-pending"><?php echo strtoupper($row['status']); ?></span></td>
                        <td>
                            <a href="receipt.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn btn-outline" style="padding: 5px 10px; font-size: 11px;">View>                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
        </div>
</div>

<div id="payModal" class="modal">
    <div class="modal-content">
        <h3 id="m_name" style="margin:0; color: var(--dark);"></h3>
        <p style="color: var(--secondary); font-size: 14px; margin-top: 10px;">Outstanding Balance: <span id="m_balance" style="color:var(--danger); font-weight:700;">>
        <form method="POST">
            <input type="hidden" name="enroll_id" id="m_id">
            <input type="number" name="payment_amount" id="m_pay" step="0.01" class="m-pay-input" required>
            <button type="submit" name="pay_btn" class="btn btn-blue" style="width:100%; padding:15px; justify-content:center;">Confirm & Print Receipt</button>
            <button type="button" onclick="closeModal()" style="margin-top:15px; background:none; border:none; color:var(--secondary); cursor:pointer; font-weight:600;>        </form>
    </div>
</div>

<script>
    function openPayModal(name, balance, id) {
        if(balance <= 0) { alert("This student is already fully paid."); return; }
        document.getElementById('m_name').innerText = name;
        document.getElementById('m_balance').innerText = "₱" + balance.toLocaleString();
        document.getElementById('m_pay').value = balance;
        document.getElementById('m_id').value = id;
        document.getElementById('payModal').style.display = 'block';
    }
    function closeModal() { document.getElementById('payModal').style.display = 'none'; }
</script>

</body>
</html>