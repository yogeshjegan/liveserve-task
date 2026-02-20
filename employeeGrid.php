<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>S.no</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Designation</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$result = $conn->query("SELECT * FROM employees ORDER BY id ");
$sn = 1;
while($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $sn++; ?></td>
<td><?= $row['firstname']." ".$row['lastname']; ?></td>
<td><?= $row['phone']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['designation']; ?></td>
<td>

<button class="btn btn-warning btn-sm"
onclick="editEmployee(
'<?= $row['id']; ?>',
'<?= $row['firstname']; ?>',
'<?= $row['lastname']; ?>',
'<?= $row['phone']; ?>',
'<?= $row['email']; ?>',
'<?= $row['designation']; ?>'
)"
data-bs-toggle="modal"
data-bs-target="#employeeModal">
<i class="fa-regular fa-pen-to-square"></i>
</button>

<button class="btn btn-danger btn-sm"
data-bs-toggle="modal"
data-bs-target="#deleteModal"
onclick="document.getElementById('delete_id').value='<?= $row['id']; ?>'">
<i class="fa-solid fa-trash-can"></i>
</button>

</td>
</tr>
<?php endwhile; ?>
<div class="modal fade" id="deleteModal">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content p-3 text-center">

      <p class="mb-3">Are you sure you want to delete this employee?</p>

      <form method="GET" action="delete.php">
        <input type="hidden" name="id" id="delete_id">

        <button type="submit" class="btn btn-danger btn-sm mb-2">
          Yes
        </button>

        <button type="button" 
        class="btn btn-secondary btn-sm"
        data-bs-dismiss="modal">
          No
        </button>
      </form>

    </div>
  </div>
</div>
</tbody>
</table>