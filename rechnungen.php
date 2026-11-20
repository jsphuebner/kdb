<?php
require("config.inc.php");
$sqlDrv->connect();
$kunde = isset($_GET['kunde']) ? (int)$_GET['kunde'] : -1;

if (isset($_GET['ust'])) {
    $sqlDrv->query("UPDATE kdb_rechnung SET ust=".(int)$_GET['ust']." WHERE id=".(int)$_GET['rechnung']);
    header('Location: rechnung.php?rechnung='.$_GET['rechnung']);
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    switch ($action) {
        case 'new':
            $sqlDrv->query("INSERT kdb_rechnung (kunde) VALUES ($kunde)");
            break;
        case 'sent':
            $sqlDrv->query("UPDATE kdb_rechnung SET verschickt=NOW() WHERE id={$_GET['rechnung']}");
            $sqlDrv->query("UPDATE kdb_kunde SET status=8 WHERE status=7 AND id=(SELECT kunde FROM kdb_rechnung WHERE id=".(int)$_GET['rechnung'].")");
            break;
        case 'payed':
            $sqlDrv->query("UPDATE kdb_rechnung SET bezahlt=NOW() WHERE id={$_GET['rechnung']}");
            $sqlDrv->query("UPDATE kdb_kunde SET status=9 WHERE status=8 AND id=(SELECT kunde FROM kdb_rechnung WHERE id=".(int)$_GET['rechnung'].")");
            break;
    }
    header('Location: rechnungen.php?kunde='.$kunde);

}
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rechnungen – Kundendatenbank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php require("navbar.inc.php"); ?>
<div class="container-fluid">
<?php if ($kunde < 0): ?>
<form method="GET" class="row g-2 align-items-end my-2">
<div class="col-auto"><label class="form-label mb-0" for="start">Von</label>
<input type="date" class="form-control form-control-sm" id="start" name="start" value="<?php echo htmlspecialchars($_GET['start'] ?? ''); ?>"></div>
<div class="col-auto"><label class="form-label mb-0" for="end">Bis</label>
<input type="date" class="form-control form-control-sm" id="end" name="end" value="<?php echo htmlspecialchars($_GET['end'] ?? ''); ?>"></div>
<div class="col-auto"><button type="submit" class="btn btn-primary btn-sm">Filtern</button>
<a href="rechnungen.php" class="btn btn-secondary btn-sm">Zurücksetzen</a></div>
</form>
<?php endif; ?>
<div class="table-responsive">
<table class="table table-bordered table-striped table-sm table-hover">
<thead class="table-dark">
<tr><th>Nummer</th><th>Name</th><th>Datum</th><th>Netto</th><th>USt</th><th>Summe</th><th>Verschickt</th><th>Bezahlt</th></tr>
</thead>
<tbody>

<?php
if ($kunde < 0)
{
    $valid = function ($d) { return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) ? $d : ''; };
    $start = isset($_GET['start']) ? $valid($_GET['start']) : '';
    $end = isset($_GET['end']) ? $valid($_GET['end']) : '';
    $where = "";

    if ($start && $end)
        $where = "WHERE datum BETWEEN '$start' AND '$end'";
    else if ($start)
        $where = "WHERE datum >= '$start'";
    else if ($end)
        $where = "WHERE datum <= '$end'";

    $rechnungen = $sqlDrv->arrayQuery("SELECT r.id, k.id kid, name, datum, ust, netto, summe, verschickt, bezahlt FROM kdb_rechnung r JOIN kdb_kunde k ON r.kunde=k.id $where ORDER BY datum DESC");
    $summeN = 0;
    $summeB = 0;

    foreach ($rechnungen as $rechnung) {
        echo "<tr><td><a href=\"rechnung.php?rechnung={$rechnung['id']}\">{$rechnung['id']}</a></td>
        <td><a href=\"rechnungen.php?kunde={$rechnung['kid']}\">{$rechnung['name']}</a></td>
        <td>{$rechnung['datum']}</td><td>{$rechnung['netto']} €</td><td>{$rechnung['ust']} %</td><td>{$rechnung['summe']} €</td>
        <td>{$rechnung['verschickt']}</td><td>{$rechnung['bezahlt']}</td>";
        
        $summeN += $rechnung['netto'];
        $summeB += $rechnung['summe'];
    }
    echo "<tr><td><b>Summe</b></td><td colspan=2></td><td>$summeN €</td><td></td><td>$summeB €</td></tr>";
}
else
{
    $rechnungen = $sqlDrv->arrayQuery("SELECT id, datum, ust, netto, summe, verschickt, bezahlt FROM kdb_rechnung WHERE kunde=$kunde");

    foreach ($rechnungen as $rechnung) {
        echo "<tr><td><a href=\"rechnung.php?rechnung={$rechnung['id']}\">{$rechnung['id']}</a></td><td></td><td>{$rechnung['datum']}</td><td>{$rechnung['netto']}</td>"; ?>
        <td><form>
            <input type="hidden" name="kunde" value="<?php echo $kunde; ?>">
            <input type="hidden" name="rechnung" value="<?php echo $rechnung['id']; ?>">
            <input type=numeric size=3 name=ust value="<?php echo $rechnung['ust']; ?>"> %
        </form></td>
    <?php
        echo ("<td>{$rechnung['summe']}</td>");
        
        if ($rechnung['verschickt'] != "0000-00-00")
            echo "<td>{$rechnung['verschickt']}</td>";
        else { ?>
            <td><form>
                <input type="hidden" name="kunde" value="<?php echo $kunde; ?>">
                <input type="hidden" name="rechnung" value="<?php echo $rechnung['id']; ?>">
                <input name="action" type="hidden" value="sent">
                <input type="submit" value="Verschickt">
            </form></td>
    <?php }
        if ($rechnung['bezahlt'] != "0000-00-00")
            echo "<td>{$rechnung['bezahlt']}</td>";
        else { ?>
            <td><form>
                <input type="hidden" name="kunde" value="<?php echo $kunde; ?>">
                <input type="hidden" name="rechnung" value="<?php echo $rechnung['id']; ?>">
                <input name="action" type="hidden" value="payed">
                <input type="submit" value="Bezahlt">
            </form>
            </td>
            </tr>
    <?php }
    }
}

?>
</tbody>
</table>
</div>
<br>
<form method="GET">
<input name="kunde" type="hidden" value="<?php echo $kunde; ?>">
<input name="action" type="hidden" value="new">
<button type="submit" class="btn btn-primary btn-sm">Neue Rechnung</button>
</form>
<br>
<a href="index.php" class="btn btn-secondary btn-sm">Zurück</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
