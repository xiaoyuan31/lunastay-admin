<?php 

require_once('../tcpdf/tcpdf.php'); // path to TCPDF main file

    try {


        $booking = [
            'booking_id' => $_POST['booking_id'],
            'guest_name' => $_POST['guest_name'],
            'phone' => $_POST['phone'],
            'email' => $_POST['email'],
            'room_number' => $_POST['room_number'],
            'room_type' => $_POST['room_type'],
            'bed_type' => $_POST['bed_type'],
            'check_in' => $_POST['check_in'],
            'check_out' => $_POST['check_out'],
            'nights' => $_POST['nights'],
            'total_price' => $_POST['total_price']
        ];


        //Sample booking data (replace with DB query)

        //create new PDF document
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Hotel LunaStay');
        $pdf->SetTitle('Booking Voucher');

        // disable default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // add a page
        $pdf->AddPage();

        // Hotel logo (optional)
        $logoFile = '../logo.png'; // replace with your logo file path
        if(file_exists($logoFile)){
            $pdf->Image($logoFile, 85, 10, 30); // X, Y, Width
            $pdf->Ln(30); // line break after logo
        }

    // Voucher HTML content
    $html = '
    <h2 style="text-align:center;">LunaStay Booking Voucher</h2>
    <p><strong>Booking ID:</strong> '. $booking['booking_id'] .'</p>
    <p><strong>Guest Name:</strong> '. $booking['guest_name'] .'</p>
    <p><strong>Phone:</strong> '. $booking['phone'] .' | <strong>Email:</strong> '. $booking['email'] .'</p>
    <hr>
    <p><strong>Room Number:</strong> '. $booking['room_number'] .'</p>
    <p><strong>Room Type:</strong> '. $booking['room_type'] .' | <strong>Bed Type:</strong> '. $booking['bed_type'] .'</p>
    <p><strong>Check-In:</strong> '. $booking['check_in'] .' | <strong>Check-Out:</strong> '. $booking['check_out'] .'</p>
    <p><strong>Nights:</strong> '. $booking['nights'] .' | <strong>Total Price:</strong> $'. number_format($booking['total_price'],2) .'</p>
    <hr>
    <p style="text-align:center;">Thank you for booking with LunaStay!</p>
    ';

    // Add QR code (optional)
    $style = array(
        'border' => 0,
        'vpadding' => 'auto',
        'hpadding' => 'auto',
        'fgcolor' => array(0,0,0),
        'bgcolor' => false,
        'module_width' => 1,
        'module_height' => 1
    );
    $pdf->write2DBarcode($booking['booking_id'], 'QRCODE,H', 80, 50, 40, 40, $style, 'N');

    // Write HTML content
    $pdf->writeHTML($html, true, false, true, false, '');

    // Output PDF to browser
    $pdf->Output('Booking_Voucher_'.$booking['booking_id'].'.pdf', 'I');


    }catch(Exception $e) {
      echo "Error: " . $e->getMessage();
      die();
    }