<?php 
include ('config.inc.php');
$rechnung = $_GET['rechnung'];
$sqlDrv->connect();

if (isset($_GET['anzahl'])) {
    $sqlDrv->query("INSERT kdb_leistung (rechnung, anzahl, beschreibung, einzelpreis) VALUES ($rechnung, '{$_GET['anzahl']}', '{$_GET['beschreibung']}', '{$_GET['einzelpreis']}')");
    header('Location: rechnung.php?rechnung='.$rechnung);
}

$stammdaten = $sqlDrv->arrayQuery("SELECT k.id kunde, k.name, k.strasse_nr, k.plz_ort, r.datum, r.id, r.ust, r.verschickt FROM kdb_kunde k JOIN kdb_rechnung r ON r.kunde=k.id WHERE r.id=$rechnung")[0];
$leistungen = $sqlDrv->arrayQuery("SELECT id, anzahl, beschreibung, einzelpreis FROM kdb_leistung WHERE rechnung=$rechnung");

?>
<html>
<head>
<title>Rechnung</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@media print {
    .pagebreak { page-break-before: always; } /* page-break-after works, as well */
    .footer { position: fixed; bottom: 0; }
    .no-print { display: none !important; }
}
table[border] td, table[border] th {
    border: 1px solid black;
}
table[border] {
    border-collapse: collapse;
}
</style>
</head>
<body>
<div class="no-print">
<?php require("navbar.inc.php"); ?>
</div>
<table width="700px" cellspacing="0" cellpadding="4"><colgroup><col width="121*" /> <col width="44*" /> <col width="90*" /> </colgroup>
<tbody>
<tr>
<td style="border: none; padding: 0cm;" colspan="3" valign="top" width="100%">
<p lang="en-GB" style="margin-bottom: 0cm; letter-spacing: 1.0pt; font-weight: normal; text-decoration: none;" align="left"><span style="color: #4700b8;"><span style="font-family: Arial, sans-serif;"><span style="font-size: x-large;">JOHANNES HÜBNER ELEKTROTECHNIK</span></span></span></p>
<p lang="en-GB" style="letter-spacing: normal; font-weight: normal; text-decoration: none;" align="left"><span style="font-family: Arial, sans-serif;"><span style="font-size: small;">Elektrofachbetrieb für regenerative Energiesysteme</span></span></p>
<br>
</td>
</tr>
<tr>
<td style="border: none; padding: 0cm;" colspan="3" valign="top" width="100%">
<p lang="en-GB" align="left"> </p>
</td>
</tr>
<tr valign="top">
<td colspan="3" style="border-top: none; border-bottom: 1px solid #000000; border-left: none; border-right: none; padding: 0cm 0cm 0.1cm 0cm;" width="47%" height="6">
<p lang="en-GB" align="left"><span style="font-family: Arial, sans-serif;"><span style="font-size: xx-small;">Johannes Hübner <span style="font-family: Times New Roman, serif;">▪</span> Wellesweilerstr. 123 <span style="font-family: Times New Roman, serif;">▪</span> 66538 Neunkirchen <span style="font-family: Times New Roman, serif;">▪</span> Germany</span></span></p>
</td>
<td style="border: none; padding: 0cm;" width="17%">
<p lang="en-GB" align="left"></p>
</td>
<td style="border: none; padding: 0cm;" width="35%">
<p > </p>
</td>
</tr>
<tr valign="top">
<td style="border: none; padding: 0cm;" colspan="2" width="65%">
<br>
<?php
echo $stammdaten['name'] . "<br>";
echo $stammdaten['strasse_nr'] . "<br>";
echo $stammdaten['plz_ort'] . "<br>";

?>
</td>
<td style="border: none; padding: 0cm;" rowspan="2" width="35%">
<span style="font-family: Arial, sans-serif;font-size: small;">Johannes Hübner Elektrotechnik</span><br>
<span style="font-family: Arial, sans-serif;font-size: small;">Wellesweilerstr. 123</span><br>
<span style="font-family: Arial, sans-serif;font-size: small;">66538 Neunkirchen</span><br>
<span style="font-family: Arial, sans-serif;font-size: small;">Tel.: +49 (0)175/7395639</span><br>
<p><span style="font-family: Arial, sans-serif;"><span style="font-size: small;"><span lang="en-GB">E-mail: </span><a href="mailto:elektro@johanneshuebner.com">elektro@johanneshuebner.com</a></span></span></p>
<p><span style="font-family: Arial, sans-serif;"><span style="font-size: small;"><span lang="en-GB">Web: </span><a href="https://www.johanneshuebner.com/">www.johanneshuebner.com</a></span></span></p>
</td>
</tr>
<tr valign="top">
<td style="border: none; padding: 0cm;" colspan="2" width="65%">
<p > </p>
<p > </p>
</td>
</tr>
<tr valign="top">
<td style="border: none; padding: 0cm;" colspan="2" width="65%" height="6">
<p > </p>
</td>
<td style="border: none; padding: 0cm;" width="35%">
<p > </p>
</td>
</tr>
<tr valign="top">
<td style="border: none; padding: 0cm;" colspan="2" width="65%" height="6">
<p > </p>
</td>
<td style="border: none; padding: 0cm;" width="35%">
<span style="font-family: Arial, sans-serif;font-size: small;">Rechnungsdatum: <?php echo $stammdaten['datum'] ?></span></p>
</td>
</tr>
<tr valign="top">
<td style="border: none; padding: 0cm;" colspan="2" width="65%" height="6">
<p > </p>
</td>
<td style="border: none; padding: 0cm;" width="35%">
<p ><span style="font-family: Arial, sans-serif;"><span style="font-size: small;">Rechnungsnummer: <?php echo $stammdaten['id'] ?></span></span></p>
</td>
</tr>
<tr>
<td style="border: none; padding: 0cm;" colspan="3" valign="top" width="100%" height="6">
<p > </p>
</td>
</tr>
<tr>
<td style="border: none; padding-top: 0cm;" colspan="3" valign="top" width="100%" height="6">
<p ><span style="font-family: Arial, sans-serif;"><span style="font-size: large;"><strong>Rechnung</strong></span></span></p>
<p > </p>

<table width="650" cellspacing="0.2cm" cellpadding="1" border=1><colgroup><col width="71" /> <col width="104" /> <col width="301" /> <col width="90" /> </colgroup>
<tbody>
<tr valign="top">
<td>
<p  align="right"><span style="font-family: Arial, sans-serif; font-weight: bold">#</span></p>
</td>
<td>
<p  align="right"><span style="font-family: Arial, sans-serif; font-weight: bold">Einzelpreis</span></p>
</td>
<td>
<p  align="left"><span style="font-family: Arial, sans-serif; font-weight: bold">Beschreibung</span></p>
</td>
<td>
<p  align="right"><span style="font-family: Arial, sans-serif; font-weight: bold">Gesamt</span></p>
</td>
</tr>
<?php
$sum = 0;
foreach ($leistungen as $leistung) {
$gesamt = $leistung['anzahl'] * $leistung['einzelpreis'];
$sum += $gesamt;

?>
<tr valign="top">
<td align="right">
<?php echo $leistung['anzahl']; ?>
</td>
<td align="right">
<span style="font-family: Arial, sans-serif;"><?php echo number_format($leistung['einzelpreis'],2,',','.'); ?> €</span>
</td>
<td>
<span style="font-family: Arial, sans-serif;"><?php echo $leistung['beschreibung']; ?></span>
</td>
<td align="right">
<?php echo number_format($gesamt,2,',','.'); ?> €
</td>
</tr>
<?php
}
$taxRate = $stammdaten['ust'];
$tax = $sum * $taxRate / 100;
$total = $sum + $tax;
?>
<tr valign="top">
<td align="right">
</td>
<td>
</td>
<td>
<span style="font-family: Arial, sans-serif;">Zwischensumme</span>
</td>
<td align="right">
<?php echo number_format($sum, 2,',','.'); ?> €
</td>
</tr>
<tr valign="top">
<td align="right">
<?php echo number_format($taxRate, 0); ?> %
</td>
<td align="right">
</td>
<td>
<span style="font-family: Arial, sans-serif;">Umsatzsteuer</span>
</td>
<td align="right">
<?php echo number_format($tax, 2,',','.'); ?> €
</td>
</tr>
<tr valign="top">
<td>
</td>
<td>
</td>
<td>
<span style="font-family: Arial, sans-serif;"><strong>Summe</strong></span>
</td>
<td align="right">
<strong><?php echo number_format($total, 2,',','.'); ?> €</strong>
</td>
</tr>
</tbody>
</table>
<p> </p>
<!--<p style="margin-bottom: 0cm;">Amount has been payed.</p>-->
<p> </p>
<p style="margin-bottom: 0cm;"> </p>
<p> </p>
<?php if ($tax == 0)
    echo ("Umsatzsteuerbefreit gemäß § 12 Abs. 3 UStG");
?>
<p> </p>
<p style="margin-bottom: 5cm;">Zahlung umgehend an unten genanntes Konto. Vielen Dank für den Auftrag!</p>
<p> </p>
<p></p>
<p> </p>

<?php
    $sqlDrv->query("UPDATE kdb_rechnung SET netto=$sum, summe=$total WHERE id=$rechnung");
?>

<dialog>
  <p>Neuer Posten</p>
  <form method="GET">
    <input type="hidden" name="rechnung" value="<?php echo $rechnung; ?>">
    <label for="anzahl">Anzahl</label>
    <input type="numeric" name="anzahl" id="anzahl"><br>
    <label for="einzelpreis">Einzelpreis</label>
    <input type="numeric" name="einzelpreis" id="einzelpreis"><br>
    <label for="beschreibung">Beschreibung</label>
    <input type="text" name="beschreibung" id="beschreibung"><br>
    <input type="submit">
  </form>
</dialog>

<script type="text/javascript">
function handleShortcut(event) {
    if (event.key === "n") {
    <?php if ($stammdaten['verschickt'] == "0000-00-00") { ?>
        event.preventDefault();
        const dialog = document.querySelector("dialog");
        document.removeEventListener("keydown", handleShortcut);
        dialog.showModal();
    <?php }
    else { ?>
        alert("Rechnung bereits verschickt, kann nicht mehr geändert werden!");
    <?php } ?>
    }
    if (event.key === "b") {
        document.location = "rechnungen.php?kunde=<?php echo $stammdaten['kunde']; ?>";
    }
}
document.addEventListener("keydown", handleShortcut);
</script>

<table width="800px" cellspacing="0" cellpadding="0" class="footer"><colgroup><col width="85*" /> <col width="85*" /> <col width="85*" /> </colgroup>
<tbody>
<tr valign="top">
<td style="border: none; padding: 0cm;" width="33%">
<span style="font-size: small;">Johannes Hübner Elektrotechnik</span><br>
<span style="font-size: small;">Wellesweilerstr. 123</span><br>
<span style="font-size: small;">66538 Neunkirchen</span>
</td>
<td style="border: none; padding: 0cm;" width="33%">
<span style="font-size: small;">ING Diba</span><br>
<span style="font-size: small;">IBAN: DE58 5001 0517 5552 9178 96</span><br>
<span style="font-size: small;">BIC: INGDDEFFXXX</span><br>
</td>
<td style="border: none; padding: 0cm;" width="33%">
<span style="font-size: small;">Ust.-IdNr: DE276251849</span><br>
</td>
</tr>
</tbody>
</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
