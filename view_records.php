<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "vawc_form";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$complain_no = isset($_GET['complain_no']) ? $_GET['complain_no'] : null;

$sql = "SELECT 
    c.complain_no, c.complain_received_by, c.complain_type, c.complain_date, c.complain_time, c.complain_location,
    v.victim_name, v.victim_age, v.victim_cnic, v.victim_contact, v.victim_address, v.victim_relation, v.family_caste, v.marital_status,
    v.husband_name, v.phone_no, v.qualification, v.material_provided, v.source_of_income, v.pregnant, v.life_threat,
    v.victim_signature, v.thumb_impression,
    b.brought_by_name, b.brought_by_relation, b.brought_by_contact,
    a.accused_name, a.accused_cnic, a.accused_address, a.accused_relation, a.not_identified_details,
    r.referred_medical, r.referred_police, r.referred_prosecutor, r.referred_mediation, r.immediate_solution, r.victim_feedback
FROM complaint c
LEFT JOIN victim v ON c.complain_no = v.complain_no
LEFT JOIN brought_by b ON c.complain_no = b.complain_no
LEFT JOIN accused a ON c.complain_no = a.complain_no
LEFT JOIN referral r ON c.complain_no = r.complain_no";

if ($complain_no) {
    $sql .= " WHERE c.complain_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $complain_no);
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
    <title>VAWC Complaint Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        h1 {
            background-color: #002147;
            color: white;
            padding: 1rem;
            text-align: center;
        }
        .section-table {
            margin-bottom: 2rem;
        }
        .section-table th {
            background-color: #003060;
            color: white;
        }
        .section-table td, .section-table th {
            padding: 6px 10px;
        }
        .container {
            max-width: 900px;
        }
    </style>
</head>
<body>
<div class="container py-4">
    <h1>VAWC Complaint Records</h1>

    <?php
    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
    ?>
        <h4 class="text-primary">Complaint No: <?= $row['complain_no'] ?></h4>

        <table class="table table-bordered section-table">
            <thead><tr><th colspan="2">Complaint</th></tr></thead>
            <tr><td>Received By</td><td><?= $row['complain_received_by'] ?></td></tr>
            <tr><td>Type</td><td><?= $row['complain_type'] ?></td></tr>
            <tr><td>Date</td><td><?= $row['complain_date'] ?></td></tr>
            <tr><td>Time</td><td><?= $row['complain_time'] ?></td></tr>
            <tr><td>Location</td><td><?= $row['complain_location'] ?></td></tr>
        </table>

        <table class="table table-bordered section-table">
            <thead><tr><th colspan="2">Victim Details</th></tr></thead>
            <?php foreach ([
                'Name' => 'victim_name', 'Age' => 'victim_age', 'CNIC' => 'victim_cnic', 'Contact' => 'victim_contact',
                'Address' => 'victim_address', 'Relation with Accused' => 'victim_relation', 'Family Caste' => 'family_caste',
                'Marital Status' => 'marital_status', 'Husband Name' => 'husband_name', 'Phone' => 'phone_no',
                'Qualification' => 'qualification', 'Material Provided' => 'material_provided', 'Source of Income' => 'source_of_income',
                'Pregnant' => 'pregnant', 'Life Threat' => 'life_threat', 'Signature' => 'victim_signature',
                'Thumb Impression' => 'thumb_impression'
            ] as $label => $field): ?>
                <tr><td><?= $label ?></td><td><?= $row[$field] ?></td></tr>
            <?php endforeach; ?>
        </table>

        <table class="table table-bordered section-table">
            <thead><tr><th colspan="2">Brought By</th></tr></thead>
            <tr><td>Name</td><td><?= $row['brought_by_name'] ?></td></tr>
            <tr><td>Relation</td><td><?= $row['brought_by_relation'] ?></td></tr>
            <tr><td>Contact</td><td><?= $row['brought_by_contact'] ?></td></tr>
        </table>

        <table class="table table-bordered section-table">
            <thead><tr><th colspan="2">Accused Info</th></tr></thead>
            <tr><td>Name</td><td><?= $row['accused_name'] ?></td></tr>
            <tr><td>Relation</td><td><?= $row['accused_relation'] ?></td></tr>
            <tr><td>CNIC</td><td><?= $row['accused_cnic'] ?></td></tr>
            <tr><td>Address</td><td><?= $row['accused_address'] ?></td></tr>
            <tr><td>Unidentified Details</td><td><?= $row['not_identified_details'] ?></td></tr>
        </table>

        <table class="table table-bordered section-table">
            <thead><tr><th colspan="2">Referral</th></tr></thead>
            <tr><td>Medical</td><td><?= $row['referred_medical'] ?></td></tr>
            <tr><td>Police</td><td><?= $row['referred_police'] ?></td></tr>
            <tr><td>Prosecutor</td><td><?= $row['referred_prosecutor'] ?></td></tr>
            <tr><td>Mediation</td><td><?= $row['referred_mediation'] ?></td></tr>
              <tr><td class="row-label">Remarks </td><td class="value"><?= nl2br(htmlspecialchars($data['remarks'] ?? '')) ?></td></tr>
        </table>
        <hr>
    <?php endwhile; else: ?>
        <p>No records found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
