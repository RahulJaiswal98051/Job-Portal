<!doctype html>
<html lang="en">
    <head>
        <title>Job Portal</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        
        <main>
            <div class="container mt-5">
        <div class="row justify-content-center">
              @if ($message = Session::get('error'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <p>{{ $message }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header text-center">
                        <h4 class="mb-0 ">login Form</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('loginSubmit') }}" method="POST">
                            @csrf
                            <x-form-input type="email" name="email" label="Email" required="true" />
                            <x-form-input type="password" name="password" label="Password" required="true" />
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Login
                                </button>
                            </div>
                        </form>
                        <div class="d-grid gap-2 mt-3">
    <a href="{{ route('auth.google') }}" class="btn btn-light border d-flex align-items-center justify-content-center">
        <img src="{{ url('storage/logo/google.png') }}" 
             alt="Google Logo" 
             style="width:20px; height:20px; margin-right:10px;">
        <span>Sign in with Google</span>
    </a>
</div>
<div class="d-grid gap-2 mt-3">
    <a href ='{{ route('forgot-password') }}' class="text-center" >Forgot Password</a>
</div>

                    </div>
                      <div class="card-footer text-center">
                        <small>Don't have an account? <a href="{{ route('register') }}">Register</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </main>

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
                  
                       