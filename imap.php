<?php
ini_set('memory_limit', '512M');
require "config.inc.php";
require __DIR__ . '/vendor/autoload.php';

use Webklex\PHPIMAP\ClientManager;

$email = trim($_GET['email'] ?? '');
$myAddress = "j@johanneshuebner.com";
$folders = array("Gefiltert/Elektro", "Sent"); // "/" or "." both work, matched independent of server delimiter // folders searched for the conversation

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** Remove quoted reply text and trailing "wrote:" lines */
function stripQuotes($text)
{
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
        if (preg_match('/^\s*>/', $line)) continue;
        if (preg_match('/^\s*(On|Am)\s.+(wrote|schrieb).*:\s*$/iu', $line)) continue;
        $out[] = $line;
    }
    return trim(preg_replace("/\n{3,}/", "\n\n", implode("\n", $out)));
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Emailverkehr anzeigen</title>
<style>
body { font-family: sans-serif; background: #e5ddd5; }
.chat { max-width: 700px; margin: auto; }
.msg { padding: 6px 10px; margin: 6px 0; border-radius: 8px; max-width: 80%; white-space: pre-wrap; clear: both; }
.in { background: #fff; float: left; }
.out { background: #dcf8c6; float: right; }
.meta { font-size: 0.75em; color: #666; }
.day { clear: both; text-align: center; color: #666; font-size: 0.8em; padding: 8px; }
</style></head><body><div class="chat">
<?php
if ($email === '') die("Keine Email-Adresse angegeben");

$cm = new ClientManager();
$client = $cm->make([
    'host' => 'zdw.masterle.net',
    'port' => 993,
    'encryption' => 'tls',
    'validate_cert' => true,
    'username' => $myAddress,
    'password' => $imapPw,
    'protocol' => 'imap',
]);

try {
    $client->connect();
} catch (Exception $ex) {
    die("Kann keine Verbindung aufbauen: " . e($ex->getMessage()));
}

$messages = array();
$seen = array();

$norm = function ($n) { return strtolower(trim(str_replace(array('.', '\\'), '/', $n), '/')); };
$allFolders = $client->getFolders(false); // flat list including subfolders
foreach ($folders as $name) {
    $folder = null;
    foreach ($allFolders as $f) {
        if ($norm($f->full_name) == $norm($name) || $norm($f->path) == $norm($name)) { $folder = $f; break; }
    }
    if (!$folder) { echo '<div class="day">Ordner nicht gefunden: ' . e($name) . '</div>'; continue; }

    foreach (array('from', 'to') as $field) {
        $found = $folder->query()->$field($email)->leaveUnread()->setFetchBody(false)->get(); // headers only, bodies are loaded one by one below
        foreach ($found as $m) {
            $fromAddr = $m->getFrom()->first();
            $from = $fromAddr ? (string)($fromAddr->mail ?? '') : '';
            $date = $m->getDate()->first();
            $ts = $date ? $date->timestamp : 0;
            $id = (string)$m->getMessageId();
            if ($id !== '' && isset($seen["id:$id"])) continue; // skip duplicate before loading its body
            try {
                $m->parseBody();
                $text = (string)$m->getTextBody();
                if ($text === '') $text = trim(html_entity_decode(strip_tags((string)$m->getHTMLBody()), ENT_QUOTES, 'UTF-8'));
            } catch (Throwable $ex) {
                $text = '(Nachricht konnte nicht gelesen werden)';
            }
            $body = stripQuotes($text);
            $subject = (string)$m->getSubject();
            $dec = @iconv_mime_decode($subject, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');
            $subject = ($dec !== false && $dec !== '') ? $dec : mb_decode_mimeheader($subject);
            // duplicates: same Message-ID, or same sender+text
            $keys = array_filter(array($id !== '' ? "id:$id" : '', 'h:' . md5(strtolower($from) . $body)));
            foreach ($keys as $k) if (isset($seen[$k])) continue 2;
            foreach ($keys as $k) $seen[$k] = true;
            $messages[] = array('ts' => $ts, 'out' => $from !== '' && strcasecmp($from, $email) != 0,
                                'subject' => $subject, 'body' => $body);
        }
    }
}

usort($messages, function ($a, $b) { return $a['ts'] <=> $b['ts']; });

$lastDay = '';
$lastSubject = '';
foreach ($messages as $m) {
    $day = date('d.m.Y', $m['ts']);
    if ($day != $lastDay) { echo '<div class="day">' . $day . '</div>'; $lastDay = $day; }
    echo '<div class="msg ' . ($m['out'] ? 'out' : 'in') . '">';
    if ($m['subject'] != $lastSubject) { echo '<b>' . e($m['subject']) . '</b><br>'; $lastSubject = $m['subject']; }
    echo e($m['body']) . '<div class="meta">' . date('H:i', $m['ts']) . '</div></div>';
}
$client->disconnect();
?>
</div></body></html>
