<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Calculator</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Our own CSS file -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <!-- Card Container -->
            <div class="card">
                <div class="card-header text-center">
                    <h3 class="mb-0">Electricity Bill Calculator</h3>
                </div>
                <div class="card-body p-4">

                    <!-- THE FORM - user fills this in -->
                    <form method="POST" action="">

                        <div class="form-group">
                            <label>Voltage (V)</label>
                            <input type="number" step="any" name="voltage" class="form-control" placeholder="e.g. 19" required>
                        </div>

                        <div class="form-group">
                            <label>Current (A)</label>
                            <input type="number" step="any" name="current" class="form-control" placeholder="e.g. 3.24" required>
                        </div>

                        <div class="form-group">
                            <label>Current Rate (sen per kWh)</label>
                            <input type="number" step="any" name="rate" class="form-control" placeholder="e.g. 21.80" required>
                            <small class="text-muted">Check TNB rates: <a href="https://www.tnb.com.my/residential/pricing-tariffs" target="_blank">TNB Pricing Tariffs</a></small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Calculate</button>

                    </form>

                    <?php
                    // This PHP block runs ONLY when the form is submitted
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {

                        // Step 1: Get the values the user typed in
                        $voltage = $_POST['voltage'];
                        $current = $_POST['current'];
                        $rate    = $_POST['rate'];

                        // Step 2: Calculate Power in kW
                        // Formula: Power (Wh) = Voltage (V) * Current (A)
                        // Divide by 1000 to convert Wh to kW
                        $power_kw = ($voltage * $current) / 1000;

                        // Step 3: Convert rate from sen to RM
                        $rate_rm = $rate / 100;

                        // Step 4: Display summary FIRST, then the table
                        echo '
                        <hr>
                        <div class="result-box">

                            <!-- Summary shown on top, under the Calculate button -->
                            <div class="summary-footer mb-3">
                                <strong>POWER : </strong>' . number_format($power_kw, 5) . ' kW &nbsp;&nbsp;&nbsp;<br><br>
                                <strong>RATE : </strong>' . number_format($rate_rm, 3) . ' RM
                            </div>

                            <table class="table table-bordered table-striped table-sm text-center">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Hour</th>
                                        <th>Energy (kWh)</th>
                                        <th>TOTAL (RM)</th>
                                    </tr>
                                </thead>
                                <tbody>';

                        // Loop from hour 1 to 24
                        // This is a PHP "for loop" - it repeats the code inside 24 times
                        for ($i = 1; $i <= 24; $i++) {

                            // Energy (kWh) = Power (kW) * Number of Hours
                            $energy = $power_kw * $i;

                            // Total (RM) = Energy (kWh) * Rate (RM per kWh)
                            $total = $energy * $rate_rm;

                            echo '
                                    <tr>
                                        <td>' . $i . '</td>
                                        <td>' . $i . '</td>
                                        <td>' . number_format($energy, 5) . '</td>
                                        <td>' . number_format($total, 2) . '</td>
                                    </tr>';
                        }

                        echo '
                                </tbody>
                            </table>
                        </div>
                        ';
                    }
                    ?>

                </div>
            </div>
            <!-- End Card -->

        </div>
    </div>
</div>

<!-- Bootstrap 4 JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>