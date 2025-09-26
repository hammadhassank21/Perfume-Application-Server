<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>New Contact Submission</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f7;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .email-header {
            background-color: #3CB371;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .email-body {
            padding: 20px;
        }

        .email-body h2 {
            color: #3CB371;
            margin-bottom: 20px;
        }

        .email-body p {
            margin-bottom: 10px;
            font-size: 16px;
            line-height: 1.5;
        }

        .email-body .highlight {
            color: #3CB371;
            font-weight: bold;
        }

        .email-footer {
            background-color: #f4f4f7;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #999;
        }

        .email-footer a {
            color: #3CB371;
            text-decoration: none;
        }

        .email-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="email-container">
        <!-- Email Header -->
        <div class="email-header">
            <h1>New Contact Submission</h1>
        </div>

        <!-- Email Body -->
        <div class="email-body">
            <h2>Hello Admin,</h2>
            <p>You have received a new contact submission from the website. Here are the details:</p>

            <!-- Name -->
            <p><span class="highlight">Name:</span> {{ $mailData['firstname'] }} {{ $mailData['lastname'] }}</p>

            <!-- Email -->
            <p><span class="highlight">Email:</span> <a
                    href="mailto:{{ $mailData['email'] }}">{{ $mailData['email'] }}</a></p>

            <!-- Description -->
            <p><span class="highlight">Message:</span> {{ $mailData['message'] }}</p>

            <p>Please follow up with the user at your earliest convenience.</p>

            <p>Regards,</p>
            <p><strong>Your Website Team</strong></p>
        </div>

        <!-- Email Footer -->
        <div class="email-footer">
            <p>&copy; {{ date('Y') }} Motoredition. All rights reserved.</p>
        </div>
    </div>
</body>

</html>
