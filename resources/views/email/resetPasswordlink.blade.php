<!doctype html>
<html lang="en">
    <head>
        <title>Job Portal - Password Reset</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

        <!-- Bootstrap CSS -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>
    <body class="bg-light d-flex align-items-center justify-content-center py-4">
        <div class="card shadow" style="max-width: 500px;">
            <!-- Header -->
            <div class="card-header bg-primary text-center py-4">
                <h3 class="mb-0 text-white">Job Portal</h3>
                <p class="mb-0 text-white-50">Password Reset Request</p>
            </div>
            
            <!-- Body -->
            <div class="card-body p-4 bg-white">
                <h5 class="mb-3">Hello,</h5>
                
                <p class="text-muted">
                    We received a request to reset your password for your Job Portal account.
                </p>
                
                <p class="text-muted">
                    <strong>Email:</strong> {{ $email }}
                </p>
                
                <p class="text-muted mb-4">
                    Click the button below to reset your password:
                </p>
                <div class="text-center mb-4">
                    <a href="{{ $resetUrl }}" class="btn btn-primary btn-lg px-5">
                        Reset Password
                    </a>
                </div>
                <p class="text-muted small mb-0">
                    This password reset link will expire in 10 minutes.
                </p>
                
                <p class="text-muted small">
                    If you didn't request a password reset, please ignore this email or contact support if you have concerns.
                </p>
            </div>
        </div>

        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
