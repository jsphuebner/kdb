<?php
// Cron-Skript: legt eine Mail mit allen heutigen Terminen per IMAP APPEND in die INBOX.
// Beispiel: 0 6 * * * php /pfad/zu/termine_mail.php
if (PHP_SAPI !== 'cli') die("Nur per Kommandozeile aufrufen");
require "config.inc.php";
require __DIR__ . '/vendor/autoload.php';

use Webklex\PHPIMAP\ClientManager;

$myAddress = "j@johanneshuebner.com";
$sqlDrv->connect();

$rows = $sqlDrv->arrayQuery("SELECT t.termin, t.kommentar, k.name, k.strasse_nr, k.plz_ort, k.telefon
    FROM kdb_termin t JOIN kdb_kunde k ON k.id=t.kunde
    WHERE DATE(t.termin) = CURDATE() + INTERVAL 1 DAY ORDER BY t.termin");
if (!$rows) exit(0);

$lines = array();
foreach ($rows as $r) {
    $line = date('H:i', strtotime($r['termin'])) . '  ' . $r['name'] . ', ' . $r['strasse_nr'] . ', ' . $r['plz_ort'];
    if ($r['telefon'] !== '') $line .= ', Tel. ' . $r['telefon'];
    if ($r['kommentar'] !== '') $line .= "\n       " . $r['kommentar'];
    $lines[] = $line;
}
$tomorrow = strtotime('+1 day');
$subject = 'Termine morgen, ' . date('d.m.Y', $tomorrow) . ' (' . count($rows) . ')';
$body = implode("\n", $lines) . "\n";

$msg = "From: Kundendatenbank <$myAddress>\r\n"
     . "To: $myAddress\r\n"
     . "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n"
     . "Date: " . date('r') . "\r\n"
     . "Message-ID: <termine-" . date('Ymd', $tomorrow) . "@kdb.local>\r\n"
     . "MIME-Version: 1.0\r\n"
     . "Content-Type: text/plain; charset=UTF-8\r\n"
     . "Content-Transfer-Encoding: base64\r\n\r\n"
     . chunk_split(base64_encode(str_replace("\n", "\r\n", $body)));

$client = (new ClientManager())->make([
    'host' => 'zdw.masterle.net',
    'port' => 993,
    'encryption' => 'tls',
    'validate_cert' => true,
    'username' => $myAddress,
    'password' => $imapPw,
    'protocol' => 'imap',
]);
$client->connect();
$inbox = $client->getFolderByPath('INBOX');
$inbox->appendMessage($msg);
$client->disconnect();
