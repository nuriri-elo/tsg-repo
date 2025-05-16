<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Code | TSG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <div class="container" style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <div class="row text-center" style="width:100%;text-align:center">
                    <div class="col-md-4 m-auto text-center">
                        <img src="{{asset('assets/img/tsg-logo.png')}}" class="img-fluid m-auto" style="height: 70px" alt="logo">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <p>Hello {{ $user->name }},</p>

                <p>Someone has requested to reset their password on our system. If the request was made by you, proceed with the OTP code below, otherwise ignore this email.</p>

                <p><b>OTP:</b> {{ $token }}</p>

                <p>The {{ config('app.name') }} Team</p>
            </div>
        </div>
    </div>
</body>
</html>
