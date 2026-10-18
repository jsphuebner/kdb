<?php
require("config.inc.php");
$sqlDrv->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    if ($_POST['_action'] === 'add') {
        $name    = $sqlDrv->escape($_POST['name']);
        $uri     = $sqlDrv->escape($_POST['uri']);
        $telefon = $sqlDrv->escape($_POST['telefon']);
        $sqlDrv->query("INSERT kdb_netzbetreiber (name, uri, telefon) VALUES ('$name', '$uri', '$telefon')");
        header('Location: netzbetreiber.php');
        exit;
    }
    if ($_POST['_action'] === 'edit' && isset($_POST['id'])) {
        $id      = (int)$_POST['id'];
        $name    = $sqlDrv->escape($_POST['name']);
        $uri     = $sqlDrv->escape($_POST['uri']);
        $telefon = $sqlDrv->escape($_POST['telefon']);
        $sqlDrv->query("UPDATE kdb_netzbetreiber SET name='$name', uri='$uri', telefon='$telefon' WHERE id=$id");
        header('Location: netzbetreiber.php');
        exit;
    }
}

$nbs = $sqlDrv->arrayQuery("SELECT id, name, uri, telefon FROM kdb_netzbetreiber ORDER BY name");
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Netzbetreiber – Kundendatenbank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require("navbar.inc.php"); ?>
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Netzbetreiber</h4>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">+ Neuer Netzbetreiber</button>
</div>

<div class="table-responsive">
<table class="table table-bordered table-striped table-sm table-hover">
<thead class="table-dark">
<tr><th>Id</th><th>Name</th><th>Portal-URL</th><th>Telefon</th><th>Aktionen</th></tr>
</thead>
<tbody>
<?php foreach ($nbs as $nb): ?>
<tr>
  <td><?php echo $nb['id']; ?></td>
  <td><?php echo htmlspecialchars($nb['name']); ?></td>
  <td><a href="<?php echo htmlspecialchars($nb['uri']); ?>" target="_blank"><?php echo htmlspecialchars($nb['uri']); ?></a></td>
  <td><?php echo htmlspecialchars($nb['telefon']); ?></td>
  <td>
    <button class="btn btn-outline-primary btn-sm edit-btn"
        data-id="<?php echo $nb['id']; ?>"
        data-name="<?php echo htmlspecialchars($nb['name'], ENT_QUOTES); ?>"
        data-uri="<?php echo htmlspecialchars($nb['uri'], ENT_QUOTES); ?>"
        data-telefon="<?php echo htmlspecialchars($nb['telefon'], ENT_QUOTES); ?>"
        data-bs-toggle="modal" data-bs-target="#editModal">Bearbeiten</button>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
      <input type="hidden" name="_action" value="add">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Neuer Netzbetreiber</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input name="name" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Portal-URL</label><input name="uri" type="url" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Telefon</label><input name="telefon" type="text" class="form-control"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
        <button type="submit" class="btn btn-primary">Speichern</button>
      </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id" id="editId">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Netzbetreiber bearbeiten</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input name="name" id="editName" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Portal-URL</label><input name="uri" id="editUri" type="url" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Telefon</label><input name="telefon" id="editTelefon" type="text" class="form-control"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
        <button type="submit" class="btn btn-primary">Speichern</button>
      </div>
      </form>
    </div>
  </div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.edit-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.getElementById('editId').value      = btn.dataset.id;
        document.getElementById('editName').value    = btn.dataset.name;
        document.getElementById('editUri').value     = btn.dataset.uri;
        document.getElementById('editTelefon').value = btn.dataset.telefon;
    });
});
</script>
</body>
</html>
