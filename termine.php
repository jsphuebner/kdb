<?php
require("config.inc.php");
$sqlDrv->connect();

function parseDt($s) {
    $t = strtotime($s);
    return $t === false ? null : date('Y-m-d H:i:s', $t);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    $dt = parseDt($_POST['termin'] ?? '');
    $kommentar = $sqlDrv->escape(substr(str_replace(array("\r", "\n"), ' ', $_POST['kommentar'] ?? ''), 0, 255));
    if ($dt !== null) {
        if ($_POST['_action'] === 'add') {
            $kunde = (int)$_POST['kunde'];
            $sqlDrv->query("INSERT kdb_termin (kunde, termin, kommentar) VALUES ($kunde, '$dt', '$kommentar')");
        } elseif ($_POST['_action'] === 'edit' && isset($_POST['id'])) {
            $id = (int)$_POST['id'];
            $sqlDrv->query("UPDATE kdb_termin SET termin='$dt', kommentar='$kommentar' WHERE id=$id");
        }
    }
    header('Location: termine.php');
    exit;
}

$sel = "SELECT t.id, t.termin, t.kommentar, k.name, k.strasse_nr, k.plz_ort FROM kdb_termin t JOIN kdb_kunde k ON k.id=t.kunde";
$upcoming = $sqlDrv->arrayQuery("$sel WHERE t.termin >= NOW() ORDER BY t.termin");
$past = $sqlDrv->arrayQuery("$sel WHERE t.termin < NOW() ORDER BY t.termin DESC");
$kunden = $sqlDrv->arrayQuery("SELECT id, name FROM kdb_kunde ORDER BY name");

function renderTable($rows) {
    echo '<div class="table-responsive"><table class="table table-bordered table-striped table-sm table-hover">';
    echo '<thead class="table-dark"><tr><th>Datum / Uhrzeit</th><th>Kunde</th><th>PLZ Ort</th><th>Straße</th><th>Kommentar</th><th>Aktionen</th></tr></thead><tbody>';
    foreach ($rows as $r) {
        $ts = strtotime($r['termin']);
        echo '<tr>';
        echo '<td>' . date('d.m.Y H:i', $ts) . '</td>';
        echo '<td>' . htmlspecialchars($r['name']) . '</td>';
        echo '<td>' . htmlspecialchars($r['plz_ort']) . '</td>';
        echo '<td>' . htmlspecialchars($r['strasse_nr']) . '</td>';
        echo '<td>' . htmlspecialchars($r['kommentar']) . '</td>';
        echo '<td><button class="btn btn-outline-primary btn-sm edit-btn" data-id="' . (int)$r['id'] . '"'
            . ' data-termin="' . date('Y-m-d\TH:i', $ts) . '"'
            . ' data-kommentar="' . htmlspecialchars($r['kommentar'], ENT_QUOTES) . '"'
            . ' data-bs-toggle="modal" data-bs-target="#editModal">Bearbeiten</button></td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Termine – Kundendatenbank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require("navbar.inc.php"); ?>
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Termine</h4>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">+ Neuer Termin</button>
</div>

<?php renderTable($upcoming); ?>

<h5 class="mt-4">
  <a class="text-decoration-none" data-bs-toggle="collapse" href="#pastTermine" role="button" aria-expanded="false" aria-controls="pastTermine">
    Vergangene Termine (<?php echo count($past); ?>) ▾
  </a>
</h5>
<div class="collapse" id="pastTermine">
<?php renderTable($past); ?>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <form method="POST">
    <input type="hidden" name="_action" value="add">
    <div class="modal-header">
      <h5 class="modal-title">Neuer Termin</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
    </div>
    <div class="modal-body">
      <div class="mb-2"><label class="form-label">Kunde</label>
        <select name="kunde" class="form-select" required>
          <option value="">–</option>
<?php foreach ($kunden as $k): ?>
          <option value="<?php echo (int)$k['id']; ?>"><?php echo htmlspecialchars($k['name']); ?></option>
<?php endforeach; ?>
        </select></div>
      <div class="mb-2"><label class="form-label">Datum / Uhrzeit</label><input name="termin" type="datetime-local" class="form-control" required></div>
      <div class="mb-2"><label class="form-label">Kommentar</label><input name="kommentar" type="text" maxlength="255" class="form-control"></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
      <button type="submit" class="btn btn-primary">Speichern</button>
    </div>
    </form>
  </div></div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><div class="modal-content">
    <form method="POST">
    <input type="hidden" name="_action" value="edit">
    <input type="hidden" name="id" id="editId">
    <div class="modal-header">
      <h5 class="modal-title">Termin bearbeiten</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
    </div>
    <div class="modal-body">
      <div class="mb-2"><label class="form-label">Datum / Uhrzeit</label><input name="termin" id="editTermin" type="datetime-local" class="form-control" required></div>
      <div class="mb-2"><label class="form-label">Kommentar</label><input name="kommentar" id="editKommentar" type="text" maxlength="255" class="form-control"></div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
      <button type="submit" class="btn btn-primary">Speichern</button>
    </div>
    </form>
  </div></div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.edit-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('editId').value        = btn.dataset.id;
        document.getElementById('editTermin').value    = btn.dataset.termin;
        document.getElementById('editKommentar').value = btn.dataset.kommentar;
    });
});
</script>
</body>
</html>
