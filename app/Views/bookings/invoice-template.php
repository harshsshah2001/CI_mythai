<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Invoice</title>
    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            font-size: 14px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
            border-collapse: collapse;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.total td {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        .invoice-box img {
            max-width: 150px;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr>
                <td colspan="2" style="text-align: right;">
                    <?php if (!empty($data['agent_logo'])): ?>
                        <img src="<?= $data['agent_logo'] ?>" alt="Agent Logo">
                    <?php endif; ?>
                </td>
            </tr>
            <tr class="heading">
                <td>Invoice No:</td>
                <td><?= $data['invoice_no'] ?? 'N/A' ?></td>
            </tr>
            <tr class="details">
                <td>Booking Date:</td>
                <td><?= $data['booking_date'] ?></td>
            </tr>
            <tr class="details">
                <td>Guest Name:</td>
                <td><?= $data['guest_name'] ?></td>
            </tr>
            <tr class="details">
                <td>Mobile:</td>
                <td><?= $data['mobile'] ?></td>
            </tr>
            <tr class="details">
                <td>Package:</td>
                <td><?= $data['package_name'] ?? 'N/A' ?></td>
            </tr>
            <tr class="details">
                <td>No. of Pax:</td>
                <td><?= $data['no_of_pax'] ?></td>
            </tr>
            <tr class="details">
                <td>Service Date:</td>
                <td><?= date('d-m-Y', strtotime($data['service_date'])) ?></td>
            </tr>
            <tr class="details">
                <td>Transport:</td>
                <td><?= $data['transport'] ?></td>
            </tr>
            <tr class="details">
                <td>Payment Status:</td>
                <td><?= ucfirst($data['payment_status']) ?></td>
            </tr>
            <tr class="total">
                <td colspan="2" style="text-align: center;">Thank you for booking with My Thai Trip.</td>
            </tr>
        </table>
    </div>
</body>
</html>


