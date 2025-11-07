<?php
// Include TCPDF library
require('adminConx.php');
require_once('tcpdf/tcpdf.php');

// Check if the user is logged in and is an admin
if (!isset($_SESSION['userID']) || $_SESSION['userLevel'] != 1) {
    header("Location: loginForm.php");
    exit();
}

    // Query to retrieve data from the "sam" table
    $sql = "SELECT b.bookID,    
                u.userFName, u.userLName,
                GROUP_CONCAT(s.servName SEPARATOR '<br>') AS serv_names,
                b.bookConfirm,
                b.bookDateTime,
                t.slotSched
            FROM booking b 
            INNER JOIN users u ON b.userID = u.userID
            INNER JOIN services s ON b.servID = s.servID
            INNER JOIN timeslot t ON b.slotID = t.slotID
            GROUP BY b.groupID
            ORDER BY b.bookDateTime ASC";

    $stmt = $conn->query($sql);

    // Initialize TCPDF
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

    // Set document information
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('Your Name');
    $pdf->SetTitle('Booking Report');
    $pdf->SetSubject('Booking Report');
    $pdf->SetKeywords('TCPDF, PDF, report');

    // Remove default header/footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);

    // Add a page
    $pdf->AddPage();

    // Set font
    $pdf->SetFont('helvetica', '', 10);

    // Include Bootstrap CSS
    $html = '<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">';

    // Header
    $html .= '<h1 class="text-center mb-4">Booking Report</h1>';
    $html .= '<p class="text-center">Report generated on ' . date('Y-m-d') . '</p>';

    // Initialize variable to track current month
    $currentMonth = '';

    // Table
    $html .= '<table class="table table-bordered">';
    $html .= '<thead class="thead-dark">';
    $html .= '<tr><th>Book ID</th><th>User Name</th><th>Services</th><th>Status</th><th>Date Booked</th></tr>';
    $html .= '</thead>';
    $html .= '<tbody>';

    // Loop through the results
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Extract month and year from the registration date
        $month = date('F Y', strtotime($row['slotSched']));

        // Check if a new month is encountered
        if ($currentMonth != $month) {
            // Add a new row for the month label
            $html .= '<tr><td colspan="4"><strong>' . $month . '</strong></td></tr>';
            $currentMonth = $month;
        }

        // Add data for each record
        $html .= '<tr>';
        $html .= '<td>' . $row["bookID"] . '</td>';
        $html .= '<td>' . $row["userFName"] . " " . $row["userLName"] .'</td>';
        $html .= '<td>' . $row["serv_names"] . '</td>';
        $html .= '<td>' . $row["bookConfirm"] . '</td>';
        $bookDateTime = date("Y-m-d H:i:s", strtotime($row["bookDateTime"]));
        $html .= '<td>' . $bookDateTime . '</td>';
        $html .= '</tr>';
    }

    $html .= '</tbody>';
    $html .= '</table>';

    // Output the HTML content
    $pdf->writeHTML($html, true, false, true, false, '');

    // Close and output PDF document
    $pdf->Output('bookingreport.pdf', 'D');

?>
