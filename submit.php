<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "vawc_form";

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert into complaint table
$stmt = $conn->prepare("INSERT INTO complaint (complain_received_by, complain_type, complain_date, complain_time, complain_location) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $_POST['complain_received_by'], $_POST['complain_type'], $_POST['complain_date'], $_POST['complain_time'], $_POST['complain_location']);
$stmt->execute();
$complain_no = $conn->insert_id;
$stmt->close();

// Insert into victim table
$stmt = $conn->prepare("INSERT INTO victim (complain_no, victim_name, victim_age, victim_cnic, victim_contact, victim_address, victim_relation, family_caste, marital_status, husband_name, phone_no, qualification, material_provided, source_of_income, pregnant, life_threat, victim_signature, thumb_impression) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isisssssssssssssss",
    $complain_no,
    $_POST['victim_name'],
    $_POST['victim_age'],
    $_POST['victim_cnic'],
    $_POST['victim_contact'],
    $_POST['victim_address'],
    $_POST['victim_relation'],
    $_POST['family_caste'],
    $_POST['marital_status'],
    $_POST['husband_name'],
    $_POST['phone_no'],
    $_POST['qualification'],
    $_POST['material_provided'],
    $_POST['source_of_income'],
    $_POST['pregnant'],
    $_POST['life_threat'],
    $_POST['victim_signature'],
    $_POST['thumb_impression']
);
$stmt->execute();
$stmt->close();

// Insert into accused table
$stmt = $conn->prepare("INSERT INTO accused (complain_no, accused_name, accused_cnic, accused_address, accused_relation, accused_identified, not_identified_details) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss",
    $complain_no,
    $_POST['accused_name'],
    $_POST['accused_cnic'],
    $_POST['accused_address'],
    $_POST['accused_relation'],
    $_POST['accused_identified'],
    $_POST['not_identified_details']
);
$stmt->execute();
$stmt->close();

// Insert into brought_by table
$stmt = $conn->prepare("INSERT INTO brought_by (complain_no, brought_by_name, brought_by_cnic, brought_by_relation, brought_by_contact) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("issss",
    $complain_no,
    $_POST['brought_by_name'],
    $_POST['brought_by_cnic'],
    $_POST['brought_by_relation'],
    $_POST['brought_by_contact']
);
$stmt->execute();
$stmt->close();

// Insert into referral table
$stmt = $conn->prepare("INSERT INTO referral (complain_no, referred_medical, referred_police, referred_prosecutor, referred_mediation, remarks) VALUES ( ?, ?, ?, ?, ?, ?)");
$referred_medical = isset($_POST['referred_medical']) ? 'yes' : 'no';
$referred_police = isset($_POST['referred_police']) ? 'yes' : 'no';
$referred_prosecutor = isset($_POST['referred_prosecutor']) ? 'yes' : 'no';
$referred_mediation = isset($_POST['referred_mediation']) ? 'yes' : 'no';

$remarks = $_POST['remarks'];

$stmt->bind_param("isssss",
    $complain_no,
    $referred_medical,
    $referred_police,
    $referred_prosecutor,
    $referred_mediation,
    $remarks
);
$stmt->execute();
$stmt->close();

// Close connection
$conn->close();

echo "Complaint submitted successfully!";
?>


