<?php
require("config.inc.php");
$sqlDrv->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_action'])) {
    if ($_POST['_action'] === 'add' && isset($_POST['nb'])) {
        $name    = $sqlDrv->escape($_POST['name']);
        $str     = $sqlDrv->escape($_POST['str']);
        $ort     = $sqlDrv->escape($_POST['ort']);
        $email   = $sqlDrv->escape($_POST['email']);
        $telefon = $sqlDrv->escape($_POST['telefon']);
        $nb      = (int)$_POST['nb'];
        $sqlDrv->query("INSERT kdb_kunde (name, strasse_nr, plz_ort, email, telefon, netzbetreiber) VALUES ('$name', '$str', '$ort', '$email', '$telefon', $nb)");
        $id = $sqlDrv->getInsertId();
        mkdir("files/$id");
        chmod("files/$id", 0775);
        symlink("../index.php", "files/$id/index.php");
        symlink("../gen-thumbs", "files/$id/gen-thumbs");
        header('Location: index.php');
        exit;
    }
    if ($_POST['_action'] === 'status' && isset($_POST['id'], $_POST['status'])) {
        $sqlDrv->query("UPDATE kdb_kunde SET status=".(int)$_POST['status']." WHERE id=".(int)$_POST['id']);
        header('Location: index.php?'.http_build_query(array_filter(['q' => $_POST['q'] ?? '', 'page' => $_POST['page'] ?? ''])));
        exit;
    }
    if ($_POST['_action'] === 'edit' && isset($_POST['id'])) {
        $id      = (int)$_POST['id'];
        $name    = $sqlDrv->escape($_POST['name']);
        $str     = $sqlDrv->escape($_POST['str']);
        $ort     = $sqlDrv->escape($_POST['ort']);
        $email   = $sqlDrv->escape($_POST['email']);
        $telefon = $sqlDrv->escape($_POST['telefon']);
        $nb      = (int)$_POST['nb'];
        $sqlDrv->query("UPDATE kdb_kunde SET name='$name', strasse_nr='$str', plz_ort='$ort', email='$email', telefon='$telefon', netzbetreiber=$nb WHERE id=$id");
        header('Location: index.php');
        exit;
    }
}

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset  = ($page - 1) * $perPage;
$search  = isset($_GET['q']) ? $sqlDrv->escape(trim($_GET['q'])) : '';
$where   = $search ? "WHERE k.name LIKE '%$search%' OR k.plz_ort LIKE '%$search%' OR k.strasse_nr LIKE '%$search%'" : '';
$total   = (int)$sqlDrv->scalarQuery("SELECT COUNT(*) FROM kdb_kunde k $where");
$totalPages = max(1, (int)ceil($total / $perPage));

$kunden = $sqlDrv->arrayQuery("SELECT k.id, k.name Name, k.strasse_nr, k.plz_ort, k.email, k.telefon, nb.name Netzbetreiber, nb.uri, k.netzbetreiber nb_id, k.status, s.farbe, s.textfarbe FROM kdb_kunde k JOIN kdb_netzbetreiber nb ON nb.id=k.netzbetreiber JOIN kdb_status s ON s.id=k.status $where ORDER BY k.id DESC LIMIT $perPage OFFSET $offset");
$stati  = $sqlDrv->arrayQuery("SELECT id, name FROM kdb_status ORDER BY id");
$nbs    = $sqlDrv->arrayQuery("SELECT id, name FROM kdb_netzbetreiber ORDER BY name");
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kundendatenbank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require("navbar.inc.php"); ?>
<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Kunden <span class="badge bg-secondary"><?php echo $total; ?></span></h4>
  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">+ Neuer Kunde</button>
</div>

<form method="GET" class="mb-3 d-flex gap-2">
  <input type="text" name="q" class="form-control form-control-sm" style="max-width:300px"
         placeholder="Suche nach Name, Straße, PLZ, Ort…"
         value="<?php echo htmlspecialchars($search); ?>">
  <button type="submit" class="btn btn-outline-secondary btn-sm">Suchen</button>
  <?php if ($search): ?>
  <a href="index.php" class="btn btn-outline-secondary btn-sm">Zurücksetzen</a>
  <?php endif; ?>
</form>

<div class="table-responsive">
<table class="table table-bordered table-striped table-sm table-hover">
<thead class="table-dark">
<tr><th>Id</th><th>Name</th><th>Straße</th><th>PLZ Ort</th><th>Email</th><th>Telefon</th><th>Netzbetreiber</th><th>Aktionen</th></tr>
</thead>
<tbody>
<?php foreach ($kunden as $kunde): ?>
<tr>
  <td<?php if ($kunde['farbe']) echo ' style="background-color:'.htmlspecialchars($kunde['farbe']).';color:'.htmlspecialchars($kunde['textfarbe']).'"'; ?>><?php echo $kunde['id']; ?></td>
  <td><?php echo htmlspecialchars($kunde['Name']); ?></td>
  <td><?php echo htmlspecialchars($kunde['strasse_nr']); ?></td>
  <td><?php echo htmlspecialchars($kunde['plz_ort']); ?></td>
  <td><a href="imap.php?email=<?php echo urlencode($kunde['email']); ?>"><?php echo htmlspecialchars($kunde['email']); ?></a></td>
  <td><a href="tel:<?php echo htmlspecialchars($kunde['telefon']); ?>"><?php echo htmlspecialchars($kunde['telefon']); ?></a></td>
  <td><a href="<?php echo htmlspecialchars($kunde['uri']); ?>" target="_blank"><?php echo htmlspecialchars($kunde['Netzbetreiber']); ?></a></td>
  <td class="text-nowrap">
    <form method="POST" class="d-inline">
      <input type="hidden" name="_action" value="status">
      <input type="hidden" name="id" value="<?php echo $kunde['id']; ?>">
      <input type="hidden" name="q" value="<?php echo htmlspecialchars($search, ENT_QUOTES); ?>">
      <input type="hidden" name="page" value="<?php echo $page; ?>">
      <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
        <?php foreach ($stati as $st): ?>
        <option value="<?php echo $st['id']; ?>"<?php if ($st['id'] == $kunde['status']) echo ' selected'; ?>><?php echo htmlspecialchars($st['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </form>
    <a href="files/<?php echo $kunde['id']; ?>" class="btn btn-outline-secondary btn-sm">Dateien</a>
    <a href="rechnungen.php?kunde=<?php echo $kunde['id']; ?>" class="btn btn-outline-secondary btn-sm">Rechnungen</a>
    <a href="messungen.php?kunde=<?php echo $kunde['id']; ?>" class="btn btn-outline-secondary btn-sm">Messungen</a>
    <button class="btn btn-outline-primary btn-sm edit-btn"
        data-id="<?php echo $kunde['id']; ?>"
        data-name="<?php echo htmlspecialchars($kunde['Name'], ENT_QUOTES); ?>"
        data-str="<?php echo htmlspecialchars($kunde['strasse_nr'], ENT_QUOTES); ?>"
        data-ort="<?php echo htmlspecialchars($kunde['plz_ort'], ENT_QUOTES); ?>"
        data-email="<?php echo htmlspecialchars($kunde['email'], ENT_QUOTES); ?>"
        data-telefon="<?php echo htmlspecialchars($kunde['telefon'], ENT_QUOTES); ?>"
        data-nb="<?php echo $kunde['nb_id']; ?>"
        data-bs-toggle="modal" data-bs-target="#editModal">Bearbeiten</button>
  </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<?php if ($totalPages > 1): ?>
<nav aria-label="Seitennavigation">
  <ul class="pagination pagination-sm">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
      <a class="page-link" href="?<?php echo http_build_query(['q' => $search, 'page' => $i]); ?>"><?php echo $i; ?></a>
    </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
      <input type="hidden" name="_action" value="add">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Neuer Kunde</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input name="name" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Straße</label><input name="str" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">PLZ Ort</label><input name="ort" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Email</label><input name="email" type="email" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Telefon</label><input name="telefon" type="text" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Netzbetreiber</label>
          <select name="nb" class="form-select">
            <?php foreach ($nbs as $nb): ?>
            <option value="<?php echo $nb['id']; ?>"><?php echo htmlspecialchars($nb['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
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
        <h5 class="modal-title" id="editModalLabel">Kunde bearbeiten</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Schließen"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2"><label class="form-label">Name</label><input name="name" id="editName" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Straße</label><input name="str" id="editStr" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">PLZ Ort</label><input name="ort" id="editOrt" type="text" class="form-control" required></div>
        <div class="mb-2"><label class="form-label">Email</label><input name="email" id="editEmail" type="email" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Telefon</label><input name="telefon" id="editTelefon" type="text" class="form-control"></div>
        <div class="mb-2"><label class="form-label">Netzbetreiber</label>
          <select name="nb" id="editNb" class="form-select">
            <?php foreach ($nbs as $nb): ?>
            <option value="<?php echo $nb['id']; ?>"><?php echo htmlspecialchars($nb['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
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
        document.getElementById('editStr').value     = btn.dataset.str;
        document.getElementById('editOrt').value     = btn.dataset.ort;
        document.getElementById('editEmail').value   = btn.dataset.email;
        document.getElementById('editTelefon').value = btn.dataset.telefon;
        document.getElementById('editNb').value      = btn.dataset.nb;
    });
});
</script>
</body>
</html>
