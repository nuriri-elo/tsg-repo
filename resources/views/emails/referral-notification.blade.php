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
                <h3>New Housing Referral Form Submission</h3>
                <p><strong>First Name:</strong> {{ $data['first_name'] }}</p>
                <p><strong>Last Name:</strong> {{ $data['last_name'] }}</p>
                <p><strong>Organization:</strong> {{ $data['organization'] ?? 'Not provided' }}</p>
                <p><strong>Phone:</strong> {{ $data['phone'] }}</p>
                <p><strong>Email:</strong> {{ $data['email'] }}</p>
                <p><strong>Referral Address:</strong> {{ $data['referral_address'] }}</p>
                <p><strong>Person Requiring Care/Support Name:</strong> {{ $data['person_name'] ?? 'Not provided' }}</p>
                <p><strong>Relationship to Referrer:</strong> {{ $data['relationship_to_referrer'] }}</p>
                <p><strong>Type of Care/Support Needed:</strong> {{ $data['care_type'] }}</p>
                <p><strong>How did you hear about us?</strong> {{ $data['source'] }}</p>
                <p><strong>Opt-in for Newsletter:</strong> {{ isset($data['subscribe_newsletter']) ? 'Yes' : 'No' }}</p>
                <p><strong>Privacy Policy Agreement:</strong> {{ isset($data['agree_to_policy']) ? 'Yes' : 'No' }}</p>

                <p>Note:</p>
                <p>This message was automatically generated and sent by our system. Do not reply.</p>
            </div>
        </div>
    </div>
</body>
</html>
