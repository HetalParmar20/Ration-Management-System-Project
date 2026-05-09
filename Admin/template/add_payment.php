

<?php
include("../code/header.php");

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $branch_id = $_POST['branch_id'];
    $amount = $_POST['amount'];
    $payment_method = $_POST['payment_method'];
    $payment_date = $_POST['payment_date'];
    $remarks = $_POST['remarks'];

    $insert = "INSERT INTO payments (user_id, branch_id, amount, payment_method, payment_date, remarks) 
               VALUES ('$user_id', '$branch_id', '$amount', '$payment_method', '$payment_date', '$remarks')";
    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('Payment added successfully');</script>";
    } else {
        echo "<script>alert('Error adding payment');</script>";
    }
}

// Fetch users
$users = mysqli_query($conn, "SELECT id, name FROM tbl_branch_users");

// Fetch branches
$branches = mysqli_query($conn, "SELECT branch_id, branch_title FROM tbl_branch");
?>

<link rel="stylesheet" type="text/css" href="style.css">
<div class="container-fluid mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add Payment</h5>
        </div>
        <form method="post">
            <div class="card-body row g-3">

                <div class="col-md-6">
                    <label for="user_id" class="form-label">Select User</label>
                    <select name="user_id" class="form-select" required>
                        <option value="">-- Select User --</option>
                        <?php while($u = mysqli_fetch_assoc($users)) { ?>
                            <option value="<?= $u['id'] ?>"><?= $u['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="branch_id" class="form-label">Select Branch</label>
                    <select name="branch_id" class="form-select" required>
                        <option value="">-- Select Branch --</option>
                        <?php while($b = mysqli_fetch_assoc($branches)) { ?>
                            <option value="<?= $b['branch_id'] ?>"><?= $b['branch_title'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="amount" class="form-label">Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="payment_method" class="form-label">Payment Method</label>
                    <select name="payment_method" class="form-select" required>
                        <option value="">-- Select Method --</option>
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Card">Card</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

              <div class="col-md-6">
    <label for="payment_date" class="form-label">Payment Date</label>
    <input type="date" name="payment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
</div>

                <div class="col-md-6">
                    <label for="remarks" class="form-label">Remarks (optional)</label>
                    <textarea name="remarks" class="form-control" rows="2"></textarea>
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-success" style="background:#308e87 !important;">Submit Payment</button>
            </div>
        </form>
    </div>
</div>




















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