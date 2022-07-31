<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>Badgers Bank</title>
  </head>
  <body>
    <main>
      <div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px;">
        <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
          <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"/></svg>
          <span class="fs-4">Menu</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
          <li class="nav-item">
            <a href="#" class="nav-link active" aria-current="page">
              <svg class="bi me-2" width="16" height="16"><use xlink:href="dashboard.php"/></svg>
              Dashboard
            </a>
          </li>
          <li>
            <a href="#" class="nav-link text-white">
              <svg class="bi me-2" width="16" height="16"><use xlink:href="#move"/></svg>
              Move Money
            </a>
          </li>
          <li>
            <a href="#" class="nav-link text-white">
              <svg class="bi me-2" width="16" height="16"><use xlink:href="#reports"/></svg>
              Reports
            </a>
          </li>
          <li>
            <a href="#" class="nav-link text-white">
              <svg class="bi me-2" width="16" height="16"><use xlink:href="#settings"/></svg>
              Settings
            </a>
          </li>
        </ul>
        <hr>
        <div class="dropdown">
          <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong><?php echo ucfirst($_SESSION['username']); ?></strong>
          </a>
          <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
          </ul>
        </div>
      </div>
      <div class="mx-2 w-100">
      <h1 class="text-center my-5">Dashboard</h1>
      <?php
      if ($_SESSION['username'] === 'admin') {
          echo "<div class='w-50 mx-auto text-center'>";
          echo "<h1 class='text-center'>Admin Options</h1>";
          echo "<strong>ucsec{1_CaN7_83L31V3_Y0Uv3_d0N3_7h12}</strong>";
          echo "<form method='post' action='dashboard.php'>";
          echo "<select name='c' class='form-select' aria-label='Default select'>";
          echo "<option value='ls -al' selected>Get Current Files</option>";
          echo "<option value='cat /var/log/apache2/error.log'>Get Error Logs</option>";
          echo "<option value='bash /opt/cleancache.sh'>Clean Cache</option>";
          echo "<option value='cat /opt/license.txt'>Get License</option>";
          echo "</select>";
          echo "<input type='submit' class='btn btn-warning mt-4 mx-auto' style='width: 100px;' value='Run'>";
          echo "</form>";
          echo "<br>";
          echo "<h2 class='text-center'>Output</h2>";
          echo "<pre class='card bg-light rounded-3 p-2'>";
          if (isset($_POST['c'])) {
              system($_POST['c']);
          }
          echo "</pre>";
          echo "</div>";
      }
      ?>
      <table class="table w-50 mx-auto">
        <thead>
          <th scope="col">ID</th>
          <th scope="col">Date</th>
          <th scope="col">From</th>
          <th scope="col">To</th>
          <th scope="col">Amount</th>
        </thead>
        <tbody>
          <tr><th scope="row">10301</td><td>24/09/2021</td><td>CHEQUING</td><td>asdf@gmail.com</td><td>24.00</td></tr>
          <tr><th scope="row">10729</td><td>25/09/2021</td><td>CHEQUING</td><td>AM_MSFT_2110234</td><td>196.00</td></tr>
          <tr><th scope="row">10798</td><td>25/09/2021</td><td>CHEQUING</td><td>STARBUCKS_CAD</td><td>12.00</td></tr>
          <tr><th scope="row">11102</td><td>02/10/2021</td><td>SAVINGS</td><td>VISA</td><td>250.00</td></tr>
          <tr><th scope="row">11688</td><td>04/10/2021</td><td>CHEQUING</td><td>Skip_CAD</td><td>25.00</td></tr>
          <tr><th scope="row">12275</td><td>09/10/2021</td><td>CHEQUING</td><td>timthehankpym@outlook.com</td><td>13.50</td></tr>
        </tbody>
    </table>
    </div>
    </main>
    <style>
    body {
      min-height: 100vh;
      min-height: -webkit-fill-available;
    }

    html {
      height: -webkit-fill-available;
    }

    main {
      display: flex;
      flex-wrap: nowrap;
      height: 100vh;
      max-height: 100vh;
      overflow-x: auto;
      overflow-y: hidden;
    }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  </body>
</html>
