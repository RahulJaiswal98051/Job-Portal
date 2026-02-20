@include('dashboard.includes.header')

<body>
  <!--[if lte IE 9]>
      <p class="browserupgrade">
        You are using an <strong>outdated</strong> browser. Please
        <a href="https://browsehappy.com/">upgrade your browser</a> to improve
        your experience and security.
      </p>
    <![endif]-->

  <!-- <div id="loading-area"></div> -->
   

  <!-- Start Error Area -->
  <div class="error-area">
    <div class="d-table">
      <div class="d-table-cell">
        <div class="container">
          <div class="error-content">
            <h1>Unauthorized</h1>
            <h2>You are not allowed to access this page</h2>
            <p></p>
            
            <!-- <div class="button">
              <a href="route('home')" class="btn">Go To Home</a>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- End Error Area -->

  <!-- ========================= JS here ========================= -->
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/wow.min.js"></script>
  <script src="assets/js/tiny-slider.js"></script>
  <script src="assets/js/glightbox.min.js"></script>
  <script>
   window.onload = function () {
        window.setTimeout(fadeout, 500);
    }

    function fadeout() {
        document.querySelector('#loading-area').style.opacity = '0';
        document.querySelector('#loading-area').style.display = 'none';
    }
  </script>
</body>

</html>