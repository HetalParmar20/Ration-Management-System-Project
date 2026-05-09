<?php
include("../code/header.php");

$branch_id = 1; // Static or from session

// Insert or update schedule
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['schedule'] as $day => $data) {
        $open = isset($data['is_open']) ? 1 : 0;
        $opening_time = $data['opening_time'];
        $closing_time = $data['closing_time'];

        $check = mysqli_query($conn, "SELECT * FROM branch_schedule WHERE branch_id = $branch_id AND day_of_week = '$day'");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE branch_schedule SET opening_time='$opening_time', closing_time='$closing_time', is_open=$open WHERE branch_id=$branch_id AND day_of_week='$day'");
        } else {
            mysqli_query($conn, "INSERT INTO branch_schedule (branch_id, day_of_week, opening_time, closing_time, is_open) VALUES ($branch_id, '$day', '$opening_time', '$closing_time', $open)");
        }
    }
    echo "<script>alert('Schedule updated successfully');</script>";
}

// Fetch existing schedule
$schedules = [];
$res = mysqli_query($conn, "SELECT * FROM branch_schedule WHERE branch_id = $branch_id");
while ($row = mysqli_fetch_assoc($res)) {
    $schedules[$row['day_of_week']] = $row;
}

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5>Manage Branch Schedule</h5>
        </div>
        <form method="post">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Day</th>
                                <th>Open</th>
                                <th>Opening Time</th>
                                <th>Closing Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($days as $day): 
                                $row = $schedules[$day] ?? ['opening_time' => '09:00:00', 'closing_time' => '17:00:00', 'is_open' => 1];
                            ?>
                                <tr>
                                    <td><strong><?= $day ?></strong></td>
                                    <td>
                                        <input type="checkbox" name="schedule[<?= $day ?>][is_open]" <?= $row['is_open'] ? 'checked' : '' ?>>
                                    </td>
                                    <td>
                                        <input type="time" name="schedule[<?= $day ?>][opening_time]" value="<?= $row['opening_time'] ?>" class="form-control">
                                    </td>
                                    <td>
                                        <input type="time" name="schedule[<?= $day ?>][closing_time]" value="<?= $row['closing_time'] ?>" class="form-control">
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-success" style="background: #308e87;">Save Schedule</button>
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