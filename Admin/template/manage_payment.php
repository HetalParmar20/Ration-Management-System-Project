<?php
include("../code/header.php");

// Handle Delete
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM payments WHERE payment_id = $delete_id");
    echo "<script>alert('Payment deleted successfully'); window.location.href='manage_payment.php';</script>";
}

// Query with JOINs
$query = "
SELECT 
    p.payment_id, p.amount, p.payment_method, p.payment_date, p.remarks, p.created_at,
    u.name AS user_name, u.ration_number,
    b.branch_title, b.branch_city
FROM payments p
JOIN tbl_branch_users u ON p.user_id = u.id
JOIN tbl_branch b ON p.branch_id = b.branch_id
ORDER BY p.payment_date DESC";

$result = mysqli_query($conn, $query);




// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['payment_id'])) {
    $payment_id = intval($_POST['payment_id']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $payment_date = mysqli_real_escape_string($conn, $_POST['payment_date']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);
    $update_sql = "
        UPDATE payments 
        SET amount = '$amount',
            payment_method = '$payment_method',
            payment_date = '$payment_date',
            remarks = '$remarks'
        WHERE payment_id = 2
    ";

    if (mysqli_query($con, $update_sql)) {
        echo "<script>alert('Payment updated successfully'); window.location.href='manage_payment.php';</script>";
        exit;
    } else {
        echo "<script>alert('Failed to update payment');</script>";
    }
}

?>





<style>
    
    .table th, .table td {
  vertical-align: middle !important;
}

.table td .badge {
  font-size: 0.85rem;
  padding: 0.4em 0.6em;
}

.table-hover tbody tr:hover {
  background-color: #f5f5f5;
  transition: 0.3s ease-in-out;
}

.shadow-sm {
  box-shadow: 0 0 8px rgba(0,0,0,0.05) !important;
}

.rounded {
  border-radius: 0.5rem !important;
}

</style>
<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header  ">
            <h5 class="mb-0">Manage Payments</h5>
        </div>
<div class="card-body">
  <div class="table-responsive">
    <table class="table table-hover table-striped table-bordered align-middle shadow-sm ">
      <thead class="bg-dark text-white">
        <tr>
          <th>#</th>
          <th>User</th>
          <th>Ration No</th>
          <th>Branch</th>
          <th>City</th>
          <th>Amount</th>
          <th>Method</th>
          <th>Date</th>
          <th>Remarks</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        foreach ($result as $row):
        ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><i class="fa fa-user-circle me-1 text-primary"></i><?= htmlspecialchars($row['user_name']) ?></td>
          <td><span class="badge bg-info"><?= $row['ration_number'] ?></span></td>
          <td><?= $row['branch_title'] ?></td>
          <td><?= $row['branch_city'] ?></td>
          <td><span class="fw-bold text-success">₹<?= number_format($row['amount'], 2) ?></span></td>
          <td>
            <span class="badge bg-<?= $row['payment_method'] === 'Cash' ? 'secondary' : ($row['payment_method'] === 'UPI' ? 'success' : 'warning') ?>">
              <?= $row['payment_method'] ?>
            </span>
          </td>
          <td><?= date('d M Y', strtotime($row['payment_date'])) ?></td>
          <td><?= $row['remarks'] ?: '-' ?></td>
          <td>

            <button class="btn btn-sm btn-outline-warning me-1" 
        data-bs-toggle="modal" 
        data-bs-target="#editModal" 
        onclick='fillEditForm(<?= json_encode($row) ?>)'>
  <i class="fa fa-edit"></i>
</button>





            <a href="?delete_id=<?= $row['payment_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this payment?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

    </div>
</div>



<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content shadow-lg rounded">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editModalLabel">Edit Payment</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="" method="post">
        <div class="modal-body row g-3">

          <input type="hidden" name="payment_id" id="edit_payment_id">
          <div class="col-md-6">
            <label class="form-label">Amount (₹)</label>
            <input type="number" class="form-control" name="amount" id="edit_amount" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Payment Method</label>
            <select class="form-select" name="payment_method" id="edit_payment_method" required>
              <option value="Cash">Cash</option>
              <option value="UPI">UPI</option>
              <option value="Bank">Bank</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Payment Date</label>
            <input type="date" class="form-control" name="payment_date" id="edit_payment_date" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" id="edit_remarks" rows="2"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update Payment</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
function fillEditForm(data) {
  console.log("Editing Payment:", data); // <-- Add this
  document.getElementById('edit_payment_id').value = data.payment_id;
  document.getElementById('edit_amount').value = data.amount;
  document.getElementById('edit_payment_method').value = data.payment_method;
  document.getElementById('edit_payment_date').value = data.payment_date;
  document.getElementById('edit_remarks').value = data.remarks || '';
}
</script>




        <footer class="footer"> 
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-md-6 footer-copyright">
                <p class="mb-0">Copyright 2024 © Admiro theme by pixelstrap.</p>
              </div>
              <div class="col-md-6">
                <p class="float-end mb-0">Hand crafted &amp; made with
                  <svg class="svg-color footer-icon">
                    <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#heart"></use>
                  </svg>
                </p>
              </div>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!-- jquery-->
    <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
    <!-- bootstrap js-->
    <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js" defer=""></script>
    <script src="../assets/js/vendors/bootstrap/dist/js/popper.min.js" defer=""></script>
    <!--fontawesome-->
    <script src="../assets/js/vendors/font-awesome/fontawesome-min.js"></script>
    <!-- feather-->
    <script src="../assets/js/vendors/feather-icon/feather.min.js"></script>
    <script src="../assets/js/vendors/feather-icon/custom-script.js"></script>
    <!-- sidebar -->
    <script src="../assets/js/sidebar.js"></script>
    <!-- scrollbar-->
    <script src="../assets/js/scrollbar/simplebar.js"></script>
    <script src="../assets/js/scrollbar/custom.js"></script>
    <!-- slick-->
    <script src="../assets/js/slick/slick.min.js"></script>
    <script src="../assets/js/slick/slick.js"></script>
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/edit-profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:00 GMT -->
</html>