<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hospital Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        }
        .title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
        }
        .hospital-info, .patient-info {
            margin-bottom: 20px;
        }
        .hospital-info h2 {
            margin: 0;
            color: #2c3e50;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #e74c3c;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="title">KrishnaG Hospital</div>
        <p style="text-align:center;">123 Main Street, Vapi, Gujarat, India | Phone: +91-9876543210</p>

        <div class="hospital-info">
            <h2>Invoice</h2>
            <p><strong>Invoice No:</strong> #INV{{ $bill->id }}</p>
            <p><strong>Date:</strong> {{ date('d-m-Y') }}</p>
        </div>

        <div class="patient-info">
            <p><strong>Patient Name:</strong> {{ $bill->patient->name }}</p>
            <p><strong>Patient ID:</strong> {{ $bill->patient->id }}</p>
            <p><strong>Admit Date:</strong> {{ $bill->patient->admit_date }}</p>
            <p><strong>Discharge Date:</strong> {{ $bill->patient->discharge_date ?? 'N/A' }}</p>
            <p><strong>Doctor:</strong> {{ $bill->patient->doctor->name ?? 'Not Assigned' }}</p>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Charge (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Ward Type ({{ $bill->ward_type }})</td>
                    <td>{{ number_format($bill->ward_charge, 2) }}</td>
                </tr>
                <tr>
                    <td>Doctor Fee</td>
                    <td>{{ number_format($bill->doctor_fee, 2) }}</td>
                </tr>
                <tr>
                    <td>Medicine Charges</td>
                    <td>{{ number_format($bill->medicine_charge, 2) }}</td>
                </tr>
                <tr>
                    <td>Test Charges</td>
                    <td>{{ number_format($bill->test_charge, 2) }}</td>
                </tr>
                <tr>
                    <td>Other Charges</td>
                    <td>{{ number_format($bill->other_charge, 2) }}</td>
                </tr>
                <tr>
                    <td class="total">Total</td>
                    <td class="total">₹ {{ number_format($bill->total_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Status</td>
                    <td>{{ ucfirst($bill->status) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p>Thank you for choosing KrishnaG Hospital. Get well soon!</p>
        </div>
    </div>
</body>
</html>
