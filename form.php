
<div class="modal fade" id="employeeModal" tabindex="-1">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Employee Form</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form method="POST" action="save.php">

<div class="modal-body">

<input type="hidden" name="id" id="emp_id">

<div class="mb-3">
<label class="form-label">First Name</label>
<input type="text" name="firstname" id="firstname" 
class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Last Name</label>
<input type="text" name="lastname" id="lastname" 
class="form-control" required>
</div>



<div class="mb-3">
<label class="form-label">Phone</label>
<input type="text" 
name="phone" 
id="phone" 
class="form-control" 
pattern="[0-9]{10}" 
maxlength="10"
title="Mobile number must be 10 digits"
required>
</div>


<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" id="email" 
class="form-control" required>
</div>


<div class="mb-3">
<label class="form-label">Designation</label>
<select name="designation" id="designation" 
class="form-select" required>
<option value="">Select</option>
<option value="Manager">Manager</option>
<option value="Developer">Developer</option>
<option value="HR">HR</option>
</select>
</div>

</div>

<div class="modal-footer">
<button type="submit" name="save" id="saveBtn" class="btn btn-success">
Save
</button>

<button type="button" 
class="btn btn-secondary" 
data-bs-dismiss="modal">Close</button>
</div>

</form>

</div>
</div>
</div>


<script>
function editEmployee(id, firstname, lastname, phone, email, designation) {
    document.getElementById("emp_id").value = id;
    document.getElementById("firstname").value = firstname;
    document.getElementById("lastname").value = lastname;
    document.getElementById("phone").value = phone;
    document.getElementById("email").value = email;
    document.getElementById("designation").value = designation;

    document.getElementById("saveBtn").innerText = "Update";
    document.getElementById("saveBtn").classList.remove("btn-success");
    document.getElementById("saveBtn").classList.add("btn-primary");
}

function clearForm() {
    document.getElementById("emp_id").value = "";
    document.getElementById("firstname").value = "";
    document.getElementById("lastname").value = "";
    document.getElementById("phone").value = "";
    document.getElementById("email").value = "";
    document.getElementById("designation").value = "";

 
    document.getElementById("saveBtn").innerText = "Save";
    document.getElementById("saveBtn").classList.remove("btn-primary");
    document.getElementById("saveBtn").classList.add("btn-success");
}
</script>