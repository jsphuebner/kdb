<?php
require("config.inc.php");
$sqlDrv->connect();
$kunde = $_GET['kunde'];

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $ids = $sqlDrv->arrayQuery("SELECT id FROM kdb_messgroessen", "id");
    
    switch ($action) {
        case 'new':
            $sqlDrv->query("INSERT kdb_messungen (kunde) VALUES ($kunde)");
            $messid = $sqlDrv->getInsertId();
            $sqlDrv->query("INSERT kdb_messwerte (messung, messgroesse) VALUES ($messid, ".join("), ($messid, ", $ids).")");
            break;
        case 'set':
            $location = $sqlDrv->escape($_GET['location']);
            $value    = $sqlDrv->escape($_GET['value']);
            $sqlDrv->query("UPDATE kdb_messwerte SET ort='$location', wert='$value' WHERE id=".(int)$_GET['messwert']);
            break;
        case 'add':
            $sqlDrv->query("INSERT kdb_messwerte (messung, messgroesse) VALUES ({$_GET['messung']}, {$_GET['id']})");
            break;
    }
    
    header('Location: messungen.php?kunde='.$kunde);
}

$messungen = $sqlDrv->arrayQuery("SELECT id, datum FROM kdb_messungen WHERE kunde=$kunde");
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Messungen – Kundendatenbank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require("navbar.inc.php"); ?>
<div class="container-fluid">
<?php
foreach ($messungen as $messung) { ?>

<div class="mb-4">
<table class="table table-bordered table-sm">
<thead class="table-dark">
<tr><th colspan=4>Messwerte vom <?php echo htmlspecialchars($messung['datum']); ?></th></tr>
<tr><th>Messgröße</th><th width="180px">Ort</th><th>Messwert</th><th>Einheit</th></tr>
</thead>
<tbody>

<?php
    $messid = $messung['id'];

    $messwerte = $sqlDrv->arrayQuery("SELECT mw.id, mg.id mgid, ort, wert, name, einheit FROM kdb_messwerte mw JOIN kdb_messgroessen mg ON mg.id=messgroesse WHERE messung=$messid ORDER BY mg.id");

    foreach ($messwerte as $messwert) {
        echo "<tr><td>" . htmlspecialchars($messwert['name']) . " <a href='?kunde=$kunde&messung=$messid&action=add&id={$messwert['mgid']}'>+</a></td>"; ?>
        
        <td colspan=2>
        <form style='margin-block-end: 0'>
            <input type="hidden" name="kunde" value="<?php echo $kunde; ?>">
            <input type="hidden" name="messwert" value="<?php echo $messwert['id']; ?>">
            <input name="action" type="hidden" value="set">
            <input name="location" type="text" value="<?php echo htmlspecialchars($messwert['ort']); ?>">
            <input name="value" type="text" value="<?php echo htmlspecialchars($messwert['wert']); ?>">
            <input type="submit" class="btn btn-outline-secondary btn-sm" value="Speichern">
        </form>
        </td>
        
        <td><?php echo htmlspecialchars($messwert['einheit']); ?></td>
        </tr>
<?php
    }
}

?>
</tbody>
</table>
</div>
<form method="GET" class="d-inline">
<input name="kunde" type="hidden" value="<?php echo $kunde; ?>">
<input name="action" type="hidden" value="new">
<button type="submit" class="btn btn-primary btn-sm">Neue Messung</button>
</form>
<a href="index.php" class="btn btn-secondary btn-sm">Zurück</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
