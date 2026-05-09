<?php
$conn = new mysqli("localhost", "root", "", "vawc_form");

$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$sql = "SELECT 
            c.complain_no,
            c.complain_date,
            c.complain_type,
            v.victim_name,
            a.accused_name
        FROM complaint c
        LEFT JOIN victim v ON c.complain_no = v.complain_no
        LEFT JOIN accused a ON c.complain_no = a.complain_no";

if (!empty($search)) {
    $sql .= " WHERE c.complain_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint Summary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        h2.page-title {
            background-color: #002147;
            color: white;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .card {
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .btn-primary {
            background-color: #002147;
            border-color: #002147;
        }
        .btn-primary:hover {
            background-color: #003060;
            border-color: #003060;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="page-title text-center">Complaint Summary</h2>

    <div class="card p-3 mb-4">
        <form method="GET" class="row g-2 justify-content-center">
            <div class="col-auto">
                <input type="text" class="form-control" name="search" placeholder="Enter Complain No" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Complain No</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Victim Name</th>
                        <th>Accused Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['complain_no'] ?></td>
                        <td><?= $row['complain_date'] ?></td>
                        <td><?= $row['complain_type'] ?></td>
                        <td><?= $row['victim_name'] ?></td>
                        <td><?= $row['accused_name'] ?></td>
                        <td>
                            <a href="view_records.php?complain_no=<?= $row['complain_no'] ?>" class="btn btn-sm btn-primary">View Details</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

