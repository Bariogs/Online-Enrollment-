<?php
session_start();
include 'db_connect.php';

// Sigurohon nga Admin lang ang maka-view sa tibuok package
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized Access.");
}

// Kuhaon ang tanang records nga naay bayad (Approved/Paid)
$query = "SELECT enrollments.*, users.fullname, users.student_id
          FROM enrollments
          JOIN users ON enrollments.student_id = users.student_id
          WHERE enrollments.amount_paid > 0
          ORDER BY enrollments.date_paid DESC";

$result = mysqli_query($conn, $query);

// Kuhaon ang Grand Total Revenue para sa summary sa ubos
$total_query = mysqli_query($conn, "SELECT SUM(amount_paid) as grand_total FROM enrollments");
$grand_total = mysqli_fetch_assoc($total_query)['grand_total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Collection Report Package - CSFJ</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 30px; color: #1e293b; }
        .package-container { max-width: 1000px; margin: auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }

        .report-header { text-align: center; margin-bottom: 40px; border-bottom: 3px solid #2563eb; padding-bottom: 20px; }
        .report-header h1 { margin: 0; color: #2563eb; text-transform: uppercase; letter-spacing: 1px; }
        .report-header p { margin: 5px 0; color: #64748b; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8fafc; color: #475569; padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; border-bottom: 2px solid #e2e8f0; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }

        .receipt-id { font-family: 'Courier New', monospace; font-weight: bold; color: #2563eb; }
        .amount { font-weight: 700; color: #059669; }

        .summary-box { margin-top: 30px; padding: 20px; background: #eff6ff; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; }
        .summary-box h2 { margin: 0; font-size: 18px; color: #1e40af; }
        .grand-total { font-size: 24px; font-weight: 800; color: #1e40af; }

        .no-print-zone { margin-bottom: 20px; display: flex; justify-content: space-between; }
        .btn-print { background: #2563eb; color: white; padding: 12px 25px; border-radius: 8px; border: none; font-weight: bold; cursor: pointer; }

        @media print {
            body { background: white; padding: 0; }
            .package-container { box-shadow: none; max-width: 100%; padding: 0; }
            .no-print-zone { display: none; }
            th { background: #eee !important; color: black; }
        }
    </style>
</head>
<body
 <div class="container">
        <div class="no-print-zone">
            <a href="admin_dash.php" style="text-decoration:none; color:#64748b; font-weight:bold;">← Back to Dashboard</a>
            <button onclick="window.print()" class="btn-print">🖨️ PRINT FULL REPORT</button>
        </div>

        <div class="package-container">
            <div class="report-header">
                <h1>Colegio de San Francisco Javier</h1>
                <p>Official Collection & Enrollment Report</p>
                <small>As of <?php echo date("F d, Y h:i A"); ?></small>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>OR #</th>
                        <th>Date & Time</th>
                        <th>Student Name</th>
                        <th>Subject / Units</th>
                        <th>Amount Paid</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="receipt-id">#<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo date("M d, Y | h:i A", strtotime($row['date_paid'])); ?></td>
                        <td><strong><?php echo strtoupper($row['fullname']); ?></strong><br><small><?php echo $row['student_id']; ?></small></td>
                        <td><?php echo $row['subject_name']; ?> (<?php echo $row['units']; ?>u)</td>
                        <td class="amount">₱<?php echo number_format($row['amount_paid'], 2); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="summary-box">
                <h2>Total Collections (Grand Total)</h2>
                <span class="grand-total">₱<?php echo number_format($grand_total, 2); ?></span>
            </div>

            <div style="margin-top: 50px; text-align: right; font-size: 13px;">
                <p>__________________________</p>
                <p><strong>Admin Signature</strong></p>
                <p>Generated by: <?php echo $_SESSION['fullname']; ?></p>
            </div>
        </div>
    </div>

</body>
</html>