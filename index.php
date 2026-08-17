<?php
/* ============================================
   Electricity Bill Calculator - Main Page
   Author: Jasleen Kaur Multani (12410014)
   
   Technologies: PHP, Bootstrap 5, jQuery
   ============================================ */

// Include calculation logic
require_once 'includes/calculate.php';

// Initialize variables
$units = '';
$bill_amount = 0.0;
$error = '';
$success = false;
$breakdown = array();

// Handle form submission (Server-side processing with PHP)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Server-side validation
    if (empty($_POST["units"]) && $_POST["units"] !== '0') {
        $error = "Please enter the number of units consumed.";
    } else {
        $units_input = $_POST["units"];

        if (!is_numeric($units_input) || $units_input < 0) {
            $error = "Invalid input! Please enter a valid positive number for units.";
        } else {
            $units = (float) $units_input;
            $success = true;

            // Use the calculation function from includes/calculate.php
            $bill_amount = calculateBill($units);
            $breakdown = getSlabBreakdown($units);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill Calculator</title>

    <!-- Bootstrap 5 CSS (Responsive Framework) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- Main Card -->
            <div class="card">
                <div class="card-header text-center py-3">
                    <h2 class="mb-0">⚡ Electricity Bill Calculator</h2>
                </div>
                <div class="card-body p-4">

                    <!-- Server-side Error Alert (PHP) -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Tariff Information Table -->
                    <h5 class="fw-bold mb-3">Tariff Slabs</h5>
                    <table class="table table-bordered table-striped tariff-table mb-4">
                        <thead>
                            <tr>
                                <th>Slab</th>
                                <th>Rate (₹/unit)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>First 50 units</td><td>₹3.50</td></tr>
                            <tr><td>Next 100 units (51-150)</td><td>₹4.00</td></tr>
                            <tr><td>Next 100 units (151-250)</td><td>₹5.20</td></tr>
                            <tr><td>Above 250 units</td><td>₹6.50</td></tr>
                        </tbody>
                    </table>

                    <!-- Input Form -->
                    <h5 class="fw-bold mb-3">Enter Consumption</h5>
                    <form id="billForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                        <div class="mb-3">
                            <label for="units" class="form-label fw-semibold">Units Consumed (kWh)</label>
                            <input type="number" step="any" class="form-control form-control-lg" id="units" name="units"
                                   value="<?php echo htmlspecialchars($units !== '' ? $units : ''); ?>"
                                   placeholder="e.g. 320" required min="0">
                            <div class="error-message" id="unitsError"></div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Calculate Bill</button>
                        </div>
                    </form>

                    <!-- Result Section (PHP output) -->
                    <?php if ($success): ?>
                        <div class="result-box mt-4">
                            <h4 class="text-center mb-3">📋 Bill Details</h4>

                            <!-- Slab-wise Breakdown Table -->
                            <table class="table table-bordered mb-3">
                                <thead class="table-light">
                                    <tr>
                                        <th>Slab</th>
                                        <th>Rate (₹)</th>
                                        <th>Units</th>
                                        <th>Amount (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($breakdown as $slab): ?>
                                        <tr>
                                            <td><?php echo $slab['slab']; ?></td>
                                            <td><?php echo number_format($slab['rate'], 2); ?></td>
                                            <td><?php echo number_format($slab['units'], 2); ?></td>
                                            <td><?php echo number_format($slab['amount'], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-semibold">Total Units Consumed:</span>
                                    <strong><?php echo number_format($units, 2); ?> kWh</strong>
                                </div>
                                <div>
                                    <span class="fs-4 fw-bold text-success">Total Bill: ₹<?php echo number_format($bill_amount, 2); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <!-- Footer -->
            <footer class="text-center mt-4 mb-3">
                <small class="text-muted">
                    <strong>Jasleen Kaur Multani</strong> | Roll No: <strong>12410014</strong>
                </small>
            </footer>

        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom Validation Script -->
<script src="js/validation.js"></script>

</body>
</html>
