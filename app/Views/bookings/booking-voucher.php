<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px; vertical-align: top; }
        h2 { text-align: center; margin-bottom: 5px; text-transform: uppercase; }
        .footer-note { font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>

    <h2>Booking Voucher</h2>

    <?php if (!empty($data['agent_logo'])): ?>
       
        
        <div style="text-align: right; margin-bottom: 10px;">
            <img src="<?= $data['agent_logo'] ?>" style="height: 60px;">
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>Voucher No</th>
            <td><?= $data['voucher_no'] ?></td>
            <th>Booking Date</th>
            <td><?= $data['booking_date'] ?></td>
        </tr>
        <tr>
            <th>Guest Name</th>
            <td><?= $data['guest_name'] ?></td>
            <th>Mobile</th>
            <td><?= $data['mobile'] ?></td>
        </tr>
        <tr>
            <th>Package</th>
            <td colspan="3"><?= $data['package_name'] ?? 'N/A' ?></td>
        </tr>
        <tr>
            <th>No. of Pax</th>
            <td><?= $data['no_of_pax'] ?></td>
            <th>Service Date</th>
            <td><?= date('d-m-Y', strtotime($data['service_date'])) ?></td>
        </tr>
        <tr>
            <th>Pickup From</th>
            <td><?= $data['pickup_from'] ?></td>
            <th>Drop / Attraction</th>
            <td><?= $data['attraction'] ?></td>
        </tr>
        <tr>
            <th>Transport</th>
            <td><?= $data['transport'] ?></td>
            <th>Payment Status</th>
            <td><?= ucfirst($data['payment_status']) ?></td>
        </tr>
    </table>

    <p class="footer-note">
        For any assistance, please contact our support staff at <strong>+66 6 337 01 777</strong> (Call & WhatsApp).<br>
        Thank you for choosing My Thai Trip.
    </p>

</body>
</html>
