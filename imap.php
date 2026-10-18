<title>Emailverkehr anzeigen</title>
<pre>
<?php
$email = $_GET['email'];

$str = "{zdw.masterle.net:587/imap/tls/readonly}Gefiltert.Elektro";

$mbox = imap_open($str, "j@johanneshuebner.com", "")
    or die("Kann keine Verbindung aufbauen: " . imap_last_error());
    
$some = array_reverse(imap_search($mbox, "FROM \"$email\""));

foreach ($some as $num)
{
    echo quoted_printable_decode(imap_fetchbody($mbox, $num, "1"));
    //print_r(imap_fetchstructure($mbox, $num));
}

imap_close($mbox);
