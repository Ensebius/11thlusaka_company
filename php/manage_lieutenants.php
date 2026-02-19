<?php
require_once("db_connection.php");


// Session check
if (!isset($_SESSION['user_type'])) {
    header("location: logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Flights</title>
    
    <!-- jQuery and Bootstrap -->
    <script src="../css/jquery-3.6.4.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Styles -->
    <link rel="stylesheet" type="text/css" href="../css_dash/manage_style.css">
   
</head>
<body>
    <header>
        <?php include '../incs/header.php'; ?>
    </header>
    
    <?php include '../incs/nav.php'; ?>

    <div id="container">
        <main id="main-content" style="padding-top: 60px;">
            <h2 class="mb-4">Manage Flights</h2>

            <!-- Form for updating flights -->
            <form action="update_flights.php" method="post">
                <div class="sticky-buttons">
                    <button type="submit" class="btn btn-primary" name="action" value="update">Update Flights</button>
                    <a href="add_flight_form.php" class="btn btn-success ml-3">Add Flight</a>
                </div>

                <div class="table-container">
                    <?php
                    $sql = "SELECT * FROM lieutenants";
                    $result = $conn->query($sql);
                    
                    if ($result && $result->num_rows > 0) {
                        echo '<table class="table table-bordered">';
                        echo '<thead>
                                <tr>
                                    <th>Select</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Arrival City</th>
                                    <th>Date of joinig</th>
                                    <th>Address</th>
                                    <th>Section</th>
                                    <th>Enrolled</th>
                                    <th>created at</th>
                                    <th>Action</th>
                                </tr>
                              </thead>';
                        echo '<tbody>';
                        
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td><input type="checkbox" name="flight_ids[]" value="' . htmlspecialchars($row['flight_id']) . '"></td>';
                            echo '<td><input type="text" class="form-control" name="flight_number[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars($row['flight_number']) . '"></td>';
                            echo '<td><input type="text" class="form-control" name="departure_city[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars($row['departure_city']) . '"></td>';
                            echo '<td><input type="text" class="form-control" name="arrival_city[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars($row['arrival_city']) . '"></td>';
                            echo '<td><input type="datetime-local" class="form-control" name="departure_time[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars(date('Y-m-d\TH:i', strtotime($row['departure_time']))) . '"></td>';
                            echo '<td><input type="datetime-local" class="form-control" name="arrival_time[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars(date('Y-m-d\TH:i', strtotime($row['arrival_time']))) . '"></td>';
                            echo '<td><input type="number" class="form-control" name="total_seats[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars($row['total_seats']) . '"></td>';
                            echo '<td><input type="number" class="form-control" name="available_seats[' . htmlspecialchars($row['flight_id']) . ']" value="' . htmlspecialchars($row['available_seats']) . '"></td>';
                            echo '<td>
                                    <select class="form-control" name="status[' . htmlspecialchars($row['flight_id']) . ']">
                                        <option value="scheduled" ' . ($row['status'] == 'scheduled' ? 'selected' : '') . '>Scheduled</option>
                                        <option value="delayed" ' . ($row['status'] == 'delayed' ? 'selected' : '') . '>Delayed</option>
                                        <option value="cancelled" ' . ($row['status'] == 'cancelled' ? 'selected' : '') . '>Cancelled</option>
                                        <option value="completed" ' . ($row['status'] == 'completed' ? 'selected' : '') . '>Completed</option>
                                    </select>
                                  </td>';
                            echo '<td><button type="submit" class="btn btn-danger" name="delete_flight_id" value="' . htmlspecialchars($row['flight_id']) . '">Delete</button></td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<p>No flights found.</p>';
                    }
                    ?>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
