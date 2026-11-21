<?php
require("config.inc.php");
$sqlDrv->connect();

function validDate($d, $default) {
    return (is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) ? $d : $default;
}
$von = validDate($_GET['von'] ?? null, date('Y') . '-01-01');
$bis = validDate($_GET['bis'] ?? null, date('Y') . '-12-31');
$filterQuery = http_build_query(['von' => $von, 'bis' => $bis]);

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $ids = $sqlDrv->arrayQuery("SELECT id FROM kdb_messgroessen", "id");
    
    switch ($action) {
        case 'new':
            $kunde = $_GET['kunde'];
            @$lastDist = $sqlDrv->scalarQuery("SELECT distanz FROM kdb_fahrtenbuch WHERE kunde=$kunde LIMIT 1");
            if ($lastDist)
                $sqlDrv->query("INSERT kdb_fahrtenbuch (kunde, distanz) VALUES ($kunde, $lastDist)");
            else
                $sqlDrv->query("INSERT kdb_fahrtenbuch (kunde) VALUES ($kunde)");
            //$messid = $sqlDrv->getInsertId();
            //$sqlDrv->query("INSERT kdb_messwerte (messung, messgroesse) VALUES ($messid, ".join("), ($messid, ", $ids).")");
            break;
        case 'set':
            $sqlDrv->query("UPDATE kdb_fahrtenbuch SET datum='{$_GET['date']}', distanz='{$_GET['dist']}' WHERE id={$_GET['id']}");
            break;
    }
    
    header('Location: fahrtenbuch.php?' . $filterQuery);
}

?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Fahrtenbuch – Kundendatenbank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require("navbar.inc.php"); ?>
<div class="container-fluid">
<h4 class="mb-3">Fahrtenbuch</h4>
<form method="GET" class="row g-2 align-items-end mb-3">
    <div class="col-auto"><label class="form-label mb-0">Von</label>
    <input type="date" name="von" class="form-control form-control-sm" value="<?php echo $von; ?>"></div>
    <div class="col-auto"><label class="form-label mb-0">Bis</label>
    <input type="date" name="bis" class="form-control form-control-sm" value="<?php echo $bis; ?>"></div>
    <div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Anzeigen</button></div>
</form>
<div class="table-responsive">
<table class="table table-bordered table-striped table-sm table-hover">
<thead class="table-dark">
<tr><th>Datum</th><th>Distanz (km)</th><th>Kunde/Ort</th></tr>
</thead>
<tbody>

<?php
$kunden = $sqlDrv->arrayQuery("SELECT k.id, k.name, k.plz_ort FROM kdb_kunde k");
$fahrten = $sqlDrv->arrayQuery("SELECT f.id, f.datum, distanz, k.name, k.plz_ort FROM kdb_fahrtenbuch f JOIN kdb_kunde k ON f.kunde=k.id WHERE f.datum BETWEEN '$von' AND '$bis' ORDER BY f.datum DESC");
$summe = 0;

foreach ($fahrten as $fahrt) { 
    $summe += $fahrt['distanz'];
?>
<tr>
<td colspan=2>
    <form style='margin-block-end: 0'>
        <input type="hidden" name="id" value="<?php echo $fahrt['id']; ?>">
        <input name="action" type="hidden" value="set">
        <input type="hidden" name="von" value="<?php echo $von; ?>">
        <input type="hidden" name="bis" value="<?php echo $bis; ?>">
        <input name="date" type="text" value="<?php echo $fahrt['datum']; ?>">
        <input name="dist" type="text" value="<?php echo $fahrt['distanz']; ?>">
        <input type="submit" hidden />
    </form>
    </td>
    
    <td><?php echo "{$fahrt['name']} ({$fahrt['plz_ort']})"; ?></td>
    </tr>
<?php
}

?>
<tr>
<td><b>Summe</b></td><td><?php echo $summe; ?></td>
<td><form method="GET">
<input name="action" type="hidden" value="new">
<input type="hidden" name="von" value="<?php echo $von; ?>">
<input type="hidden" name="bis" value="<?php echo $bis; ?>">
<select name="kunde" onchange="this.form.submit()">
<option>Auswählen zum Hinzufügen</option>
<?php
foreach ($kunden as $kunde) {
    echo "<option value=\"{$kunde['id']}\">{$kunde['name']} ({$kunde['plz_ort']})</option>";
}
?>
</select></form></td>
</tr>
</tbody>
</table>
</div>
<a href="index.php" class="btn btn-secondary btn-sm mt-2">Zurück</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
