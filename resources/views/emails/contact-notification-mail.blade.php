<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Notification from {{ config('app.name') }}</title>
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
                <h3>New Contact Message</h3>
                <p><strong>Email:</strong> {{ $data['email'] }}</p>
                <p><strong>Full Name:</strong> {{ $data['name'] }}</p>
                <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
                <p><strong>Message:</strong> {{ $data['message'] }}</p>

                <p>Note:</p>
                <p>This message was automatically generated and sent by our system. Do not reply. You can only reply by sending a mail to the messenger's email address.</p>
            </div>
        </div>
    </div>
</body>
</html>
