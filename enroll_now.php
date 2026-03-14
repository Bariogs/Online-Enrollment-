<?php
session_start();
include 'db_connect.php';

// Siguraduhon nga naka-login ang student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$fullname = $_SESSION['fullname'];

if (isset($_POST['submit_enrollment'])) {
    // 1. Kuhaon ang Profile Sheet Data
    $degree     = mysqli_real_escape_string($conn, $_POST['degree']);
    $year_level = mysqli_real_escape_string($conn, $_POST['year_level']);
    $semester   = mysqli_real_escape_string($conn, $_POST['semester']);
    $age        = (int)$_POST['age'];
    $sex        = mysqli_real_escape_string($conn, $_POST['sex']);
    $religion   = mysqli_real_escape_string($conn, $_POST['religion']);
    $birth_date = mysqli_real_escape_string($conn, $_POST['birth_date']);
    $address    = mysqli_real_escape_string($conn, $_POST['address']);

    // 2. Kuhaon ang Array sa mga Subjects
    $subject_names = $_POST['course_description'];
    $units_array   = $_POST['units'];

    // 3. I-loop ang matag subject aron ma-save sa 'enrollments' table
    foreach ($subject_names as $key => $subject) {
        if (!empty($subject)) {
            $unit = (int)$units_array[$key];

            $sql = "INSERT INTO enrollments (student_id, subject_name, units, degree, year_level, semester, age, sex, religion, birth_date, address, status)
                    VALUES ('$student_id', '$subject', '$unit', '$degree', '$year_level', '$semester', '$age', '$sex', '$religion', '$birth_date', '$address', 'Pending>
            mysqli_query($conn, $sql);
        }
    }
    echo "<script>alert('Enrollment Form Submitted Successfully!'); window.location='student_dash.php';</script>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>College Enrollment Form</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #fdfdfd; padding: 20px; font-size: 13px; color: #333; }
        .form-container { background: white; max-width: 850px; margin: auto; padding: 30px; border: 2px solid #333; position: relative; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .header h3 { margin: 2px 0; letter-spacing: 1px; }
        .section-title { background: #333; color: white; padding: 5px; font-weight: bold; margin-top: 25px; text-align: center; text-transform: uppercase; }
        .row { display: flex; gap: 15px; margin-bottom: 12px; }
        .col { flex: 1; display: flex; flex-direction: column; }
        label { font-weight: bold; margin-bottom: 4px; font-size: 11px; }
        input, select { padding: 6px; border: 1px solid #000; border-radius: 0; outline: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid black; padding: 6px; text-align: left; }
        th { background: #f2f2f2; text-align: center; }
        .btn-submit { background: #000; color: #fff; padding: 15px; border: none; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; margin-top: 25px; t>        .btn-submit:hover { background: #444; }
    </style>
</head>
<body>

<div class="form-container">
    <div class="header">
        <h3>COLEGIO DE SAN FRANCISCO JAVIER</h3>
        <p>National Highway, East Poblacion, Rizal, Zamboanga del Norte</p>
        <h2 style="text-decoration: underline;">COLLEGE ENROLLMENT FORM</h2>
    </div>
 <form method="POST">
        <div class="row">
            <div class="col" style="flex: 0.5;">
                <label>Student ID No.:</label>
                <input type="text" value="<?php echo $student_id; ?>" readonly style="background: #eee;">
            </div>
            <div class="col">
                <label>Name (Last Name, First Name, MI):</label>
                <input type="text" value="<?php echo $fullname; ?>" readonly style="background: #eee;">
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Degree (e.g. BSIT, BSED):</label>
                <input type="text" name="degree" required placeholder="Enter Degree">
            </div>
            <div class="col" style="flex: 0.5;">
                <label>Year Level:</label>
                <select name="year_level" required>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>
            <div class="col" style="flex: 0.5;">
                <label>Semester:</label>
                <select name="semester" required>
                    <option value="1st Sem">1st Semester</option>
                    <option value="2nd Sem">2nd Semester</option>
                </select>
            </div>
        </div>
         <table>
            <thead>
                <tr>
                    <th width="15%">Course No.</th>
                    <th width="45%">Course Description (Subject)</th>
                    <th width="15%">Time</th>
                    <th width="10%">Day</th>
                    <th width="15%">Units</th>
                </tr>
            </thead>
            <tbody>
                <?php for($i=1; $i<=6; $i++): ?>
                <tr>
                    <td><input type="text" name="course_no[]" style="width: 90%; border:none;"></td>
                    <td><input type="text" name="course_description[]" style="width: 95%; border:none;"></td>
                    <td><input type="text" name="time[]" style="width: 90%; border:none;"></td>
                    <td><input type="text" name="day[]" style="width: 90%; border:none;"></td>
                    <td><input type="number" name="units[]" min="1" max="5" style="width: 85%; border:none;"></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <div class="section-title">Student Profile Sheet</div>

        <div class="row" style="margin-top:15px;">
            <div class="col" style="flex: 0.3;">
                <label>Age:</label>
                <input type="number" name="age" required>
            </div>
            <div class="col" style="flex: 0.3;">
                <label>Sex:</label>
                <select name="sex" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
                  </div>
            <div class="col">
                <label>Religion:</label>
                <input type="text" name="religion" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Birth Date:</label>
                <input type="text" name="birth_date" placeholder="MM/DD/YYYY" required>
            </div>
            <div class="col">
                <label>Birth Place:</label>
                <input type="text" name="birth_place" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label>Present Address (City/Municipal/Province):</label>
                <input type="text" name="address" required>
            </div>
        </div>

        <button type="submit" name="submit_enrollment" class="btn-submit">SUBMIT ENROLLMENT FORM</button>
        <p style="text-align: center;"><a href="student_dash.php" style="color: #666; text-decoration: none;">← Back to Dashboard</a></p>
    </form>
</div>

</body>
</html>