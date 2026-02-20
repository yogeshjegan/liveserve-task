<div class="modal fade" id="deleteModal">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content p-3 text-center">

      <p class="mb-3">Eplodde </p>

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