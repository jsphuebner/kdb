<?php
// Customer file browser: thumbnails, picture viewer and drag&drop upload.
// Soft-link this script as index.php into every files/<id>/ directory.
$dir = dirname($_SERVER['SCRIPT_FILENAME']);
$thumbDir = $dir . '/.thumbs';
const THUMB = 200;
$imgExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

function safeName($n) {
    $n = basename(str_replace('\\', '/', (string)$n));
    $n = preg_replace('/[^\p{L}\p{N}._ ()-]/u', '_', $n);
    $n = ltrim($n, '.');
    return $n;
}
function ext($f) { return strtolower(pathinfo($f, PATHINFO_EXTENSION)); }
function listFiles($dir) {
    $out = [];
    foreach (scandir($dir) as $f) {
        if ($f[0] === '.' || is_dir("$dir/$f") || is_link("$dir/$f") || in_array(ext($f), ['php', 'phtml', 'phar', 'htaccess'])) continue;
        $out[] = $f;
    }
    return $out;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Chunked upload (avoids upload_max_filesize/post_max_size limits).
    // Fields: name, token (empty for first chunk), last (0/1), chunk (file)
    header('Content-Type: application/json');
    $errs = [
        UPLOAD_ERR_INI_SIZE => 'Chunk zu gross (upload_max_filesize)', UPLOAD_ERR_FORM_SIZE => 'Chunk zu gross',
        UPLOAD_ERR_PARTIAL => 'Unvollstaendig', UPLOAD_ERR_NO_FILE => 'Keine Datei',
        UPLOAD_ERR_NO_TMP_DIR => 'Kein tmp-Verzeichnis', UPLOAD_ERR_CANT_WRITE => 'tmp nicht schreibbar',
    ];
    $fail = function ($m) { echo json_encode(['ok' => false, 'error' => $m]); exit; };
    if (empty($_FILES['chunk'])) $fail('Upload zu gross (post_max_size)');
    $c = $_FILES['chunk'];
    if ($c['error'] !== UPLOAD_ERR_OK) $fail($errs[$c['error']] ?? 'Fehler ' . $c['error']);
    $name = safeName($_POST['name'] ?? '');
    $e = ext($name);
    if ($name === '' || in_array($e, ['php', 'phtml', 'phar', 'php3', 'php4', 'php5', 'phps', 'htaccess', 'cgi', 'pl'])) $fail('Dateityp nicht erlaubt');
    $token = $_POST['token'] ?? '';
    if ($token === '') $token = bin2hex(random_bytes(8));
    elseif (!preg_match('/^[0-9a-f]{16}$/', $token)) $fail('Ungueltiges Token');
    $part = "$dir/.part-$token";
    $in = fopen($c['tmp_name'], 'rb');
    $out = @fopen($part, 'ab');
    if (!$out) $fail('Verzeichnis nicht beschreibbar');
    stream_copy_to_stream($in, $out);
    fclose($in);
    fclose($out);
    if (!empty($_POST['last'])) {
        $base = pathinfo($name, PATHINFO_FILENAME);
        $n = 1;
        while (file_exists("$dir/$name")) $name = $base . '-' . $n++ . ($e !== '' ? ".$e" : '');
        if (!rename($part, "$dir/$name")) $fail('Umbenennen fehlgeschlagen');
        @chmod("$dir/$name", 0664);
    }
    echo json_encode(['ok' => true, 'token' => $token, 'name' => $name]);
    exit;
}

if (isset($_GET['thumb'])) {
    $f = safeName($_GET['thumb']);
    $src = "$dir/$f";
    if (!is_file($src) || $f !== $_GET['thumb']) { http_response_code(404); exit; }
    $e = ext($f);
    $cache = "$thumbDir/$f.jpg";
    if (!is_file($cache) || filemtime($cache) < filemtime($src)) {
        @mkdir($thumbDir, 0775);
        $im = null;
        if (in_array($e, ['jpg', 'jpeg', 'png', 'gif', 'webp']) && function_exists('imagecreatefromstring')) {
            $im = @imagecreatefromstring(file_get_contents($src));
            if ($im && ($e === "jpg" || $e === "jpeg")) {
                $exif = function_exists('exif_read_data') ? @exif_read_data($src) : null;
                $o = $exif['Orientation'] ?? 1;
                $rot = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
                if ($im && $rot) $im = imagerotate($im, $rot, 0);
            }
        } elseif ($e === 'pdf' && class_exists('Imagick')) {
            try {
                $p = new Imagick();
                $p->setResolution(72, 72);
                $p->readImage($src . '[0]');
                $p->setImageBackgroundColor('white');
                $p = $p->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);
                $p->setImageFormat('png');
                $im = imagecreatefromstring($p->getImageBlob());
            } catch (Exception $ex) { $im = null; }
        }
        if (!$im) { http_response_code(404); exit; }
        $w = imagesx($im); $h = imagesy($im);
        $s = min(THUMB / $w, THUMB / $h, 1);
        $t = imagecreatetruecolor(max(1, (int)($w * $s)), max(1, (int)($h * $s)));
        imagefill($t, 0, 0, imagecolorallocate($t, 255, 255, 255));
        imagecopyresampled($t, $im, 0, 0, 0, 0, imagesx($t), imagesy($t), $w, $h);
        imagejpeg($t, $cache, 80);
    }
    header('Content-Type: image/jpeg');
    header('Cache-Control: max-age=86400');
    readfile($cache);
    exit;
}

$files = listFiles($dir);
natcasesort($files);
$items = [];
foreach ($files as $f) {
    $e = ext($f);
    $items[] = ['name' => $f, 'ext' => $e, 'img' => in_array($e, $imgExt), 'pdf' => $e === 'pdf', 'size' => filesize("$dir/$f")];
}
$h = fn($s) => htmlspecialchars($s, ENT_QUOTES);
?><!DOCTYPE html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dateien</title>
<style>
body{font-family:sans-serif;margin:0;padding:1em;background:#f4f4f4}
#drop{border:3px dashed #aaa;border-radius:8px;padding:1.2em;text-align:center;color:#666;margin-bottom:1em;cursor:pointer}
#drop.over{border-color:#2a7;background:#e8f8ef}
#grid{display:flex;flex-wrap:wrap;gap:12px}
.item{width:210px;background:#fff;border:1px solid #ddd;border-radius:6px;padding:6px;text-align:center;overflow:hidden}
.item a{color:#222;text-decoration:none;display:block}
.thumb{height:200px;display:flex;align-items:center;justify-content:center;background:#fafafa}
.thumb img{max-width:100%;max-height:100%}
.icon{font-size:2em;font-weight:bold;color:#fff;background:#789;border-radius:6px;padding:.8em .6em}
.name{font-size:.8em;word-break:break-all;margin-top:4px}
#status{margin:.5em 0;font-size:.9em}
#lb{display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:10;align-items:center;justify-content:center}
#lb.on{display:flex}
#lb img{max-width:92vw;max-height:88vh}
#lb button{position:absolute;background:none;border:0;color:#fff;font-size:3em;cursor:pointer;padding:.3em}
#prev{left:0}#next{right:0}#close{top:0;right:0}
#cap{position:absolute;bottom:.5em;width:100%;text-align:center;color:#fff}
</style></head><body>
<div id="drop">Dateien hierher ziehen oder klicken zum Hochladen<input type="file" id="fi" multiple hidden></div>
<div id="status"></div>
<div id="grid">
<?php foreach ($items as $i => $it): $u = rawurlencode($it['name']); ?>
<div class="item"><a href="<?= $u ?>" <?= $it['img'] ? 'data-img="' . $i . '"' : 'target="_blank"' ?>>
<div class="thumb"><?php if ($it['img'] || $it['pdf']): ?><img loading="lazy" src="?thumb=<?= $u ?>" alt="" onerror="this.outerHTML='<span class=icon><?= strtoupper($h($it['ext'])) ?></span>'"><?php else: ?><span class="icon"><?= strtoupper($h($it['ext'] ?: 'FILE')) ?></span><?php endif ?></div>
<div class="name"><?= $h($it['name']) ?> (<?= round($it['size'] / 1024) ?> kB)</div></a></div>
<?php endforeach ?>
<?php if (!$items) echo '<p>Keine Dateien vorhanden.</p>'; ?>
</div>
<div id="lb"><button id="prev">&#8249;</button><img id="lbi" alt=""><button id="next">&#8250;</button><button id="close">&times;</button><div id="cap"></div></div>
<script>
const items = <?= json_encode($items) ?>;
const imgs = items.map((x, i) => x.img ? i : -1).filter(i => i >= 0);
let cur = -1;
const lb = document.getElementById('lb'), lbi = document.getElementById('lbi');
function show(k) {
  cur = (k + imgs.length) % imgs.length;
  const it = items[imgs[cur]];
  lbi.src = encodeURIComponent(it.name);
  document.getElementById('cap').textContent = it.name + ' (' + (cur + 1) + '/' + imgs.length + ')';
  lb.classList.add('on');
}
document.querySelectorAll('[data-img]').forEach(a => a.onclick = e => { e.preventDefault(); show(imgs.indexOf(+a.dataset.img)); });
document.getElementById('prev').onclick = () => show(cur - 1);
document.getElementById('next').onclick = () => show(cur + 1);
document.getElementById('close').onclick = () => { lb.classList.remove('on'); cur = -1; };
lb.onclick = e => { if (e.target === lb) document.getElementById('close').onclick(); };
document.addEventListener('keydown', e => {
  if (cur < 0) return;
  if (e.key === 'ArrowLeft') show(cur - 1);
  else if (e.key === 'ArrowRight') show(cur + 1);
  else if (e.key === 'Escape') document.getElementById('close').onclick();
});
let tx = null;
lb.addEventListener('touchstart', e => tx = e.touches[0].clientX);
lb.addEventListener('touchend', e => { if (tx === null) return; const d = e.changedTouches[0].clientX - tx; if (Math.abs(d) > 50) show(cur + (d < 0 ? 1 : -1)); tx = null; });

const drop = document.getElementById('drop'), st = document.getElementById('status'), fi = document.getElementById('fi');
const CHUNK = 1024 * 1024;
async function upload(files) {
  const errors = [];
  files = Array.from(files);
  for (let n = 0; n < files.length; n++) {
    const f = files[n];
    let token = '';
    for (let off = 0; off < f.size || off === 0; off += CHUNK) {
      st.textContent = 'Hochladen ' + (n + 1) + '/' + files.length + ': ' + f.name + ' ' + Math.round(100 * off / Math.max(f.size, 1)) + '%';
      const fd = new FormData();
      fd.append('name', f.name);
      fd.append('token', token);
      fd.append('last', off + CHUNK >= f.size ? '1' : '0');
      fd.append('chunk', f.slice(off, off + CHUNK), 'chunk');
      try {
        const r = await (await fetch(location.pathname, { method: 'POST', body: fd })).json();
        if (!r.ok) { errors.push(f.name + ': ' + r.error); break; }
        token = r.token;
      } catch (e) { errors.push(f.name + ': Netzwerkfehler/Serverfehler'); break; }
    }
  }
  if (errors.length) st.textContent = 'Fehler: ' + errors.join('; ');
  else location.reload();
}
drop.onclick = () => fi.click();
fi.onchange = () => upload(fi.files);
['dragenter', 'dragover'].forEach(n => document.addEventListener(n, e => { e.preventDefault(); drop.classList.add('over'); }));
['dragleave', 'drop'].forEach(n => document.addEventListener(n, e => { e.preventDefault(); drop.classList.remove('over'); }));
document.addEventListener('drop', e => upload(e.dataTransfer.files));
</script></body></html>
