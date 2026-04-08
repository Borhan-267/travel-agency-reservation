<?php
session_start();
include('admin/vendor/inc/config.php');

?>
<!DOCTYPE html>
<html lang="en">

<?php include("vendor/inc/head.php"); ?>

<body>

  <?php include("vendor/inc/nav.php"); ?>


  <header>
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">

      <div class="carousel-inner" role="listbox">

        <div class="carousel-item active" style="background-image: url('vendor/img/bus.jpg')">
        </div>

        <div class="carousel-item" style="background-image: url('vendor/img/bike1.jpg')">
        </div>

        <div class="carousel-item" style="background-image: url('vendor/img/car1.png')">
        </div>

      </div>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
    </div>
  </header>

  <!-- Page Content -->
  <div class="container">

    <h1 class="my-4">Welcome to JABEN NAKI?</h1>

    <!-- Marketing Icons Section -->
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="card h-100">
          <h4 class="card-header">Why Us</h4>
          <div class="card-body">
            <p class="card-text">
            Luxury buses, Spacious seating, Wi-Fi and entertainment systems, and professional staff ensure a luxurious travel experience. With five years of experience in the bus service, we bring a wealth of knowledge and expertise to ensure a reliable and exceptional travel experience for our passengers. Professional Drivers. A team of highly skilled and professional drivers ensures safe and expertly conducted journeys for our passengers.
            </p>
          </div>

        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="card h-100">
          <h4 class="card-header">Core Values</h4>
          <div class="card-body">
            <p class="card-text">
              Excellence, Trust and Openness, Integrity, Take Responsibility, Customer Orientation
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- /.row -->
    <hr>
    <!-- Portfolio Section -->
    <h2 class="center">Most Hired Vehicles</h2>
    <!--Portfolio Section -->
    <hr>
    <div class="row">
      <div class="col-lg-4 col-sm-6 portfolio-item">
        <div class="card h-100">
          <a href="#"><img class="card-img-top" src="vendor/img/pur1.jpg" alt=""></a>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6 portfolio-item">
        <div class="card h-100">
          <a href="#"><img class="card-img-top" src="vendor/img/pur2.webp" alt=""></a>
        </div>
      </div>
      <div class="col-lg-4 col-sm-6 portfolio-item">
        <div class="card h-100">
          <a href="#"><img class="card-img-top" src="vendor/img/pur3.webp" alt=""></a>
        </div>
      </div>

    </div>
    <!-- /.row -->


    <hr>


    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>