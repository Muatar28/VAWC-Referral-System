<?php
session_start();
include 'db_connect.php';

// Allow only admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

/* ================= ADD USER ================= */
if(isset($_POST['add_user'])){
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);

    mysqli_query($conn,
        "INSERT INTO users (name,email,password_hash,role)
         VALUES ('$name','$email','$password','$role')");
}

/* ================= DELETE USER ================= */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    // prevent self delete
    if($_SESSION['user_id'] != $id){
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    }
}

/* ================= UPDATE USER ================= */
if(isset($_POST['update_user']) && isset($_POST['user_id'])){
    $id    = intval($_POST['user_id']);
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role  = mysqli_real_escape_string($conn, $_POST['role']);

    mysqli_query($conn,
        "UPDATE users SET
         name='$name',
         email='$email',
         role='$role'
         WHERE id=$id");
}

/* ================= FETCH USERS ================= */
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>

    <!-- CoreUI / Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">User Management Panel</h4>
        </div>

        <div class="card-body">

            <!-- ADD USER -->
            <h5 class="mb-3">Add New User</h5>

            <form method="POST" class="row g-3">

                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                </div>

                <div class="col-md-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="col-md-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>

                <div class="col-md-2">
                    <select name="role" class="form-select" required>
                        <option value="frontdesk">Front Desk</option>
                        <option value="police">Police</option>
                        <option value="medical">Medical</option>
                        <option value="prosecutor">Prosecutor</option>
                        <option value="mediation">Mediation</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="col-md-1">
                    <button type="submit" name="add_user" class="btn btn-success w-100">
                        Add
                    </button>
                </div>
            </form>

            <hr class="my-4">

            <!-- USER TABLE -->
            <h5 class="mb-3">All Users</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr class="text-center">
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['name']; ?></td>
                                <td><?= $row['email']; ?></td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-warning"
                                        onclick="editUser(
                                            '<?= $row['id']; ?>',
                                            '<?= $row['name']; ?>',
                                            '<?= $row['email']; ?>',
                                            '<?= $row['role']; ?>'
                                        )">
                                        Edit
                                    </button>

                                    <a href="?delete=<?= $row['id']; ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure?')">
                                       Delete
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" name="user_id" id="edit_id">

                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" id="edit_role" class="form-select">
                                <option value="frontdesk">Front Desk</option>
                                <option value="police">Police</option>
                                <option value="medical">Medical</option>
                                <option value="prosecutor">Prosecutor</option>
                                <option value="mediation">Mediation</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="update_user" class="btn btn-warning">
                            Update User
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function editUser(id, name, email, role){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;

    var editModal = new bootstrap.Modal(document.getElementById('editModal'));
    editModal.show();
}
</script>

</body>
</html>