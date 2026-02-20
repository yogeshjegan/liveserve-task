<?php 

include_once "db.php"; 

?>
<!DOCTYPE html>
<html>
<head>
<title>Employee Management</title>
<link rel="icon" type="image/png" href="images/favicon.ico">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">
<h3>Employee Details <i class="fas fa-users"></i></h3>
<button class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#employeeModal"
onclick="clearForm()">
Add Employee <i class="fa-solid fa-user-plus"></i>
</button>
</div>


<?php include_once "employeeGrid.php"; ?>

</div>

<?php include_once "form.php"; ?>

<script src="script.js"></script>
</body>
</html>