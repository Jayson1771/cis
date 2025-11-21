<?php
include "connect.php";
session_start();
if(!isset($_SESSION['email'])){
    die("<script>alert('You must be logged in.'); window.location.href='nurse_login.php';</script>");
}
$feedingQuery = "
    SELECT s.id, s.firstname, s.lastname, s.grade, s.section, mr.weight, mr.height
    FROM students s
    INNER JOIN (
        SELECT student_id, weight, height, date_recorded
        FROM medical_records
        WHERE (student_id, date_recorded) IN (
            SELECT student_id, MAX(date_recorded)
            FROM medical_records
            GROUP BY student_id
        )
    ) mr ON s.id = mr.student_id
";
$feedingResult = $con->query($feedingQuery);

$feedingStudents = [];

while ($row = $feedingResult->fetch_assoc()) {

    $weight = floatval($row['weight']);
    $height_m = floatval($row['height']) / 100;

    if ($height_m > 0) {
        $bmi = $weight / ($height_m * $height_m);

        if ($bmi < 18.5) {  
            // Underweight → Feeding Program
            $row['bmi'] = round($bmi, 2);
            $feedingStudents[] = $row;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Feeding Program</title>
</head>
<body>
    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-danger sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-text mx-3">CIS Dashboard</div>
            </a>
            <hr class="sidebar-divider my-0">
            <li class="nav-item active">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="c.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Create Account for Student</span></a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="R_nurse.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Create Student Record</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="about.php">
                    <i class="fas fa-fw fa-question"></i>
                    <span>About</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="feeding_program.php">
                    <i class="fas fa-fw fa-question"></i>
                    <span>Feeding Program</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-fw fa-sign-out-alt"></i>
                    <span>Logout</span></a>
            </li>
        </ul>
    <div class="col-xl-12 col-lg-12">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Feeding Program (Underweight Students)</h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="table-danger">
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Grade</th>
                            <th>Section</th>
                            <th>BMI</th>
                            <th>Weight (kg)</th>
                            <th>Height (cm)</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (count($feedingStudents) > 0): ?>
                            <?php foreach ($feedingStudents as $stu): ?>
                                <tr>
                                    <td><?= $stu['id']; ?></td>
                                    <td><?= $stu['lastname'] . ", " . $stu['firstname']; ?></td>
                                    <td><?= $stu['grade']; ?></td>
                                    <td><?= $stu['section']; ?></td>
                                    <td><strong><?= $stu['bmi']; ?></strong></td>
                                    <td><?= $stu['weight']; ?></td>
                                    <td><?= $stu['height']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No students currently qualify for the feeding program.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
    </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>