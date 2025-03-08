<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification from {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="row text-center" style="width:100%;text-align:center">
                    <div class="col-md-4 m-auto text-center">
                        <img src="https://havencresthousing.co.uk/assets/img/logo.png" alt="Logo" style="max-width: 150px; margin-bottom: 15px;">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <p>Dear Admin,</p>
                <h3>New Housing Application Form Submission</h3>
                <p><strong>Full Name:</strong> {{ $data['name'] }}</p>
                <p><strong>Date of Birth:</strong> {{ $data['dob'] }}</p>
                <p><strong>Gender:</strong> {{ $data['gender'] }}</p>
                <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
                <p><strong>Email:</strong> {{ $data['email'] }}</p>
                <p><strong>Address:</strong> {{ $data['address'] }}</p>
                <p><strong>Reason:</strong> {{ $data['reason'] }}</p>
                <p><strong>Type of Care Needed:</strong> {{ $data['care'] }}</p>
                <p><strong>Doctor/Healthcare Provider:</strong> {{ $data['doc'] }}</p>
                <p><strong>Doctor's Phone:</strong> {{ $data['doc_phone'] }}</p>
                <p><strong>Preferred Move-in Date:</strong> {{ $data['move_in_date'] }}</p>
                <p><strong>Specific Accommodation Needs:</strong> {{ $data['san'] }}</p>
                <p><strong>Additional Comments:</strong> {{ $data['comment'] }}</p>

                <p>Note:</p>
                <p>This message was automatically generated and sent by our system. Do not reply.</p>
            </div>
        </div>
    </div>
</body>
</html>
