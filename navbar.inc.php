<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">Kundendatenbank</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Navigation umschalten">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Kunden</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'termine.php' ? 'active' : '' ?>" href="termine.php">Termine</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'rechnungen.php' ? 'active' : '' ?>" href="rechnungen.php">Rechnungen</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'fahrtenbuch.php' ? 'active' : '' ?>" href="fahrtenbuch.php">Fahrtenbuch</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $currentPage === 'netzbetreiber.php' ? 'active' : '' ?>" href="netzbetreiber.php">Netzbetreiber</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
