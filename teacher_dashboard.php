<?php
session_start();
include "connect.php";


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    die("<script>alert('Access denied.'); window.location.href='login.php';</script>");
}

$teacher_id = $_SESSION['user_id'];


$query = "SELECT department, section FROM teachers WHERE user_id = ? LIMIT 1";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("<script>alert('Teacher profile not found.'); window.location.href='login.php';</script>");
}

$teacher = $result->fetch_assoc();
$grade = $teacher['department'];
$section = $teacher['section'];


$studentsQuery = "
    SELECT s.id AS student_pk, s.student_id, s.FirstName, s.MiddleName, s.LastName
    FROM students s
    WHERE s.grade = ? AND s.section = ?
";
$stmt2 = $con->prepare($studentsQuery);
$stmt2->bind_param("ss", $grade, $section);
$stmt2->execute();
$students = $stmt2->get_result();


function bmiCategory($bmi)
{
    if ($bmi < 18.5) return "Underweight";
    if ($bmi < 25) return "Normal";
    if ($bmi < 30) return "Overweight";
    return "Obese";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #9c031d;
        }
        body { background: #f7f7f7; font-family: 'Segoe UI'; }
        .header { background: var(--primary); color: white; padding: 1rem; }
        .section-title { font-size: 20px; font-weight: bold; color: var(--primary); }
        .table-container { background: white; padding: 1rem; border-radius: 8px; margin-bottom: 30px; }
    </style>
</head>

<body>

<div class="header">
    <h2>Teacher Dashboard</h2>
    <p>Grade <?= $grade ?> - Section <?= $section ?></p>
    <a class="nav-link" href="logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
    <a class="nav-link" href="teacher_create_medical.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>medical record</span></a>
</div>

<div class="container mt-4">

    <div class="table-container">
        <h3 class="section-title">All Students in Your Class</h3>
        <table class="table table-bordered mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Latest BMI</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

            <?php while ($stu = $students->fetch_assoc()): ?>

                <?php
                $medQuery = "
                    SELECT height, weight, age, sex, allergies, medical_history, date_recorded
                    FROM medical_records
                    WHERE student_id = ?
                    ORDER BY date_recorded DESC
                    LIMIT 1
                ";
                $stmt3 = $con->prepare($medQuery);
                $stmt3->bind_param("i", $stu['student_pk']);
                $stmt3->execute();
                $med = $stmt3->get_result()->fetch_assoc();

                if ($med) {
                    $height_m = $med['height'] / 100;
                    $bmi = $med['weight'] / ($height_m * $height_m);
                    $category = bmiCategory($bmi);
                } else {
                    $bmi = "No Record";
                    $category = "No Data";
                }
                ?>

                <tr>
                    <td><?= $stu['student_id'] ?></td>
                    <td><?= $stu['LastName'] . ", " . $stu['FirstName'] . " " . $stu['MiddleName'] ?></td>
                    <td><?= is_numeric($bmi) ? number_format($bmi, 2) : $bmi ?></td>
                    <td><?= $category ?></td>
                </tr>

            <?php endwhile; ?>

            </tbody>
        </table>
    </div>

    <div class="table-container">
        <h3 class="section-title">Feeding Program (Underweight Students)</h3>
        <table class="table table-bordered mt-3">
            <thead class="table-danger">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>BMI</th>
                    <th>Classification</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $stmt2->execute();
            $students2 = $stmt2->get_result();

            while ($stu = $students2->fetch_assoc()):
                $stmt3->bind_param("i", $stu['student_pk']);
                $stmt3->execute();
                $med = $stmt3->get_result()->fetch_assoc();

                if ($med) {
                    $height_m = $med['height'] / 100;
                    $bmi = $med['weight'] / ($height_m * $height_m);
                    $category = bmiCategory($bmi);

                    if ($category === "Underweight"):
            ?>

                <tr>
                    <td><?= $stu['student_id'] ?></td>
                    <td><?= $stu['LastName'] . ", " . $stu['FirstName'] . " " . $stu['MiddleName'] ?></td>
                    <td><?= number_format($bmi, 2) ?></td>
                    <td style="color:red; font-weight:bold;">Underweight</td>
                </tr>

            <?php
                    endif;
                }
            endwhile;
            ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
