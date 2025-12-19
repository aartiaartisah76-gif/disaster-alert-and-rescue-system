<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Disaster Alert and Rescue System</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

  <!-- 🔴 Alert Banner -->
  <div class="bg-danger text-white text-center py-2">
    🚨 URGENT: Flood Alert in Province 2 - Stay indoors and contact rescue if needed!
  </div>

  <!-- 🔍 Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">RescueSystem</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

          <li class="nav-item">
            <a class="nav-link active" href="index.html">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="alerts_p2.html">Alerts</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="rescue.html">Rescue Teams</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="modal" data-bs-target="#helpModal" href="#">Request Help</a>
          </li>
        </ul>

        <div class="d-flex ms-3">
          <a href="http://localhost/daars/login.php" class="btn btn-primary me-2">Login</a>
          <a href="register.php" class="btn btn-success">Register</a>
        </div>

      </div>
    </div>
  </nav>

  <!-- 🎞 Carousel -->
  <div id="disasterCarousel" class="carousel slide mt-3" data-bs-ride="carousel" data-bs-interval="2500">
    <div class="carousel-inner">

      <div class="carousel-item active">
        <img src="https://www.aljazeera.com/wp-content/uploads/2024/12/2024-12-17T100012Z_546888255_RC229AAN06O6_RTRMADP_3_YEAR-END-2024-PHOTOS-STORIES-1734879155.jpg"
             class="d-block w-100" style="height:400px; object-fit:cover;">
      </div>

      <div class="carousel-item">
        <img src="https://cdn.mos.cms.futurecdn.net/kdNW9mfuKWuTRr35YZjEp5.jpg"
             class="d-block w-100" style="height:400px; object-fit:cover;">
      </div>

      <div class="carousel-item">
        <img src="https://cdn.pixabay.com/photo/2017/08/06/08/44/flood-2594226_1280.jpg"
             class="d-block w-100" style="height:400px; object-fit:cover;">
      </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#disasterCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#disasterCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- 📞 Rescue Contacts -->
  <div class="container mt-5">
    <h2 class="text-center mb-4">Rescue Team Contacts</h2>

    <div class="row">
      <div class="col-md-4">
        <div class="card text-white bg-primary shadow mb-3">
          <div class="card-body text-center">
            <h5>Nepal Army</h5>
            <p>📞 1001</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card text-white bg-success shadow mb-3">
          <div class="card-body text-center">
            <h5>Police</h5>
            <p>📞 100</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card text-white bg-warning shadow mb-3">
          <div class="card-body text-center">
            <h5>Red Cross</h5>
            <p>📞 1234</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  

  <!-- 🧭 Disaster Cards -->
  <div class="container mt-5">
    <h2 class="text-center mb-4">Disaster Information</h2>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="https://cdn.pixabay.com/photo/2017/08/06/08/44/flood-2594226_1280.jpg"
               class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Flood Alert</h5>
            <p class="card-text">
              High risk of flooding due to continuous rainfall. Move to safer places.
            </p>
            <a href="alerts_p2.html" class="btn btn-danger">View Alerts</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="https://cdn.pixabay.com/photo/2016/11/29/05/08/earthquake-1866626_1280.jpg"
               class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Earthquake Safety</h5>
            <p class="card-text">
              Learn safety measures to protect yourself during earthquakes.
            </p>
            <a href="#" class="btn btn-warning">Safety Tips</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow">
          <img src="https://cdn.pixabay.com/photo/2017/01/31/13/14/rescue-2029730_1280.png"
               class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title">Emergency Rescue</h5>
            <p class="card-text">
              Rescue teams are available 24/7 for emergency situations.
            </p>
            <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#helpModal">
              Request Help
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- 🆘 Help Modal -->
  <div class="modal fade" id="helpModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Request Help</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <form>
            <input type="text" class="form-control mb-2" placeholder="Your Name">
            <input type="text" class="form-control mb-2" placeholder="Your Location">
            <textarea class="form-control mb-3" placeholder="Emergency Details"></textarea>
            <button class="btn btn-danger w-100">Send Request</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔻 FOOTER -->
  <footer class="bg-dark text-white mt-5">
    <div class="container py-4">
      <div class="row">

        <div class="col-md-4">
          <h5>Disaster Alert System</h5>
          <p>
            A platform to provide real-time disaster alerts and rescue support.
          </p>
        </div>

        <div class="col-md-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="index.html" class="text-white text-decoration-none">Home</a></li>
            <li><a href="alerts_p2.html" class="text-white text-decoration-none">Alerts</a></li>
            <li><a href="rescue.html" class="text-white text-decoration-none">Rescue Teams</a></li>
          </ul>
        </div>

        <div class="col-md-4">
          <h5>Emergency Contacts</h5>
          <p>Police: 100</p>
          <p>Army: 1001</p>
          <p>Ambulance: 102</p>
        </div>

      </div>

      <hr class="border-light">

      <div class="text-center">
        &copy; 2025 Disaster Alert and Rescue System | All Rights Reserved
      </div>
    </div>
  </footer>

</body>
</html>
