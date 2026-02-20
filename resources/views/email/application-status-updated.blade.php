<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Application Status Update</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 10px;
        }
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #ddd;
            margin-bottom: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0;
        }
        .status-applied { background-color: #e3f2fd; color: #1565c0; }
        .status-shortlisted { background-color: #fff3e0; color: #ef6c00; }
        .status-interview { background-color: #e8f5e9; color: #2e7d32; }
        .status-offer { background-color: #f3e5f5; color: #7b1fa2; }
        .status-rejected { background-color: #ffebee; color: #c62828; }
        .status-hired { background-color: #e0f2f1; color: #00695c; }
        .status-open { background-color: #eceff1; color: #546e7a; }
        .details {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .details p {
            margin: 8px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Application Status Update</h1>
        </div>

        <p>Dear <strong>{{ $applicantName }}</strong>,</p>

        <p>We would like to inform you that there has been an update to your job application.</p>

        <div class="details">
            <p><strong>Job Title:</strong> {{ $jobTitle }}</p>
            <p><strong>Previous Status:</strong> {{ ucfirst($oldStatus) }}</p>
            <p><strong>Current Status:</strong> 
                <span class="status-badge status-{{ $newStatus }}">
                    {{ ucfirst($newStatus) }}
                </span>
            </p>
        </div>

        <p>
            @if($newStatus === 'shortlisted')
                Congratulations! You have been shortlisted for the position. We will be in touch with further details about the next steps.
            @elseif($newStatus === 'interview')
                Congratulations! You have been selected for an interview. Please check your email for further instructions.
            @elseif($newStatus === 'offer')
                Congratulations! We are pleased to offer you the position. Please check your email for the offer details.
            @elseif($newStatus === 'rejected')
                Thank you for applying for this position. After careful consideration, we have decided to move forward with other candidates. We wish you the best in your job search.
            @elseif($newStatus === 'hired')
                Congratulations! You have been hired. We look forward to having you on our team.
            @else
                Your application status has been updated. Please log in to your account for more details.
            @endif
        </p>

        <p>If you have any questions, please don't hesitate to contact us.</p>

        <div class="footer">
            <p>This is an automated message. Please do not reply to this email.</p>
            <p>&copy; {{ date('Y') }} Job Portal. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
