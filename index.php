<?php

// gram menjadi basis satuan
$satuan = [
    'mg'  => ['label' => 'Miligram',   'faktor' => 0.001],
    'g'   => ['label' => 'Gram',       'faktor' => 1],
    'kg'  => ['label' => 'Kilogram',   'faktor' => 1000],
    'ton' => ['label' => 'Ton',        'faktor' => 1_000_000],
    'lb'  => ['label' => 'Pon (lb)',   'faktor' => 453.592],
    'oz'  => ['label' => 'Ons (oz)',   'faktor' => 28.3495],
    'gr'  => ['label' => 'Grain',      'faktor' => 0.0647989],
    'ct'  => ['label' => 'Karat',      'faktor' => 0.2],
];

$hasil      = null;
$error      = null;
$nilai_input = '';
$dari        = 'kg';
$ke          = 'g';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai_input = trim($_POST['nilai'] ?? '');
    $dari        = $_POST['dari']  ?? 'kg';
    $ke          = $_POST['ke']    ?? 'g';

    if ($nilai_input === '' || !is_numeric($nilai_input)) {
        $error = 'Masukkan angka yang valid.';
    } elseif ($nilai_input < 0) {
        $error = 'Nilai tidak boleh negatif.';
    } elseif (!isset($satuan[$dari]) || !isset($satuan[$ke])) {
        $error = 'Satuan tidak dikenali.';
    } else {
        // nilai → gram → satuan tujuan
        $dalam_gram = (float)$nilai_input * $satuan[$dari]['faktor'];
        $hasil      = $dalam_gram / $satuan[$ke]['faktor'];
    }
}

// format angka
function formatAngka(float $n): string {
    if ($n == 0) return '0';
    if ($n >= 0.001 && $n < 1_000_000_000) {
        return rtrim(rtrim(number_format($n, 8, '.', ','), '0'), '.');
    }
    
    return sprintf('%e', $n);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konversi Satuan Berat</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
  
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:        #0c0f1a;
    --surface:   #141826;
    --border:    #252d45;
    --accent:    #f0c040;
    --accent2:   #40c8f0;
    --text:      #e8eaf2;
    --muted:     #6b7394;
    --success:   #40f0a0;
    --error:     #f05060;
    --radius:    14px;
    --font-head: 'Syne', sans-serif;
    --font-mono: 'JetBrains Mono', monospace;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--font-head);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background-image:
      radial-gradient(ellipse 60% 40% at 15% 10%, rgba(240,192,64,.10) 0%, transparent 60%),
      radial-gradient(ellipse 50% 30% at 85% 90%, rgba(64,200,240,.08) 0%, transparent 60%);
  }

  .card {
    width: 100%;
    max-width: 520px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 40px 36px 36px;
    box-shadow: 0 24px 80px rgba(0,0,0,.5);
    animation: slideUp .5s cubic-bezier(.22,1,.36,1) both;
  }
  @keyframes slideUp {
    from { opacity:0; transform:translateY(28px); }
    to   { opacity:1; transform:translateY(0); }
  }

  .header { margin-bottom: 32px; }
  .badge {
    display: inline-block;
    background: rgba(240,192,64,.12);
    color: var(--accent);
    border: 1px solid rgba(240,192,64,.25);
    border-radius: 100px;
    padding: 4px 14px;
    font-size: .72rem;
    letter-spacing: .12em;
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 14px;
  }
  h1 {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -.02em;
  }
  h1 span { color: var(--accent); }
  .subtitle { color: var(--muted); font-size: .85rem; margin-top: 6px; }

  .form-group { margin-bottom: 18px; }
  label {
    display: block;
    font-size: .78rem;
    font-weight: 600;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 8px;
  }

  input[type="number"],
  select {
    width: 100%;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    color: var(--text);
    font-family: var(--font-mono);
    font-size: 1rem;
    padding: 13px 16px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    appearance: none;
  }
  input[type="number"]:focus,
  select:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(240,192,64,.15);
  }

  .select-wrap { position: relative; }
  .select-wrap::after {
    content: '▾';
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--accent);
    pointer-events: none;
    font-size: .9rem;
  }

  .row-2 { display: grid; grid-template-columns: 1fr auto 1fr; gap: 10px; align-items: end; }
  .swap-btn {
    background: rgba(240,192,64,.10);
    border: 1px solid rgba(240,192,64,.25);
    border-radius: 10px;
    color: var(--accent);
    width: 44px;
    height: 50px;
    cursor: pointer;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s, transform .2s;
    flex-shrink: 0;
    margin-bottom: 0;
  }
  .swap-btn:hover { background: rgba(240,192,64,.2); transform: rotate(180deg); }

  /* tombol konversi */
  .btn {
    width: 100%;
    background: var(--accent);
    color: #0c0f1a;
    border: none;
    border-radius: var(--radius);
    padding: 15px;
    font-family: var(--font-head);
    font-size: 1rem;
    font-weight: 700;
    letter-spacing: .04em;
    cursor: pointer;
    margin-top: 8px;
    transition: filter .2s, transform .15s;
  }
  .btn:hover   { filter: brightness(1.1); }
  .btn:active  { transform: scale(.98); }

  /* ── hasil ── */
  .result-box {
    margin-top: 24px;
    border-radius: var(--radius);
    padding: 22px 20px;
    animation: popIn .35s cubic-bezier(.34,1.56,.64,1) both;
  }
  @keyframes popIn {
    from { opacity:0; transform: scale(.94); }
    to   { opacity:1; transform: scale(1); }
  }
  .result-box.ok {
    background: rgba(64,240,160,.06);
    border: 1px solid rgba(64,240,160,.25);
  }
  .result-box.err {
    background: rgba(240,80,96,.07);
    border: 1px solid rgba(240,80,96,.25);
  }

  .result-label {
    font-size: .72rem;
    letter-spacing: .1em;
    text-transform: uppercase;
    font-weight: 600;
    color: var(--muted);
    margin-bottom: 8px;
  }
  .result-value {
    font-family: var(--font-mono);
    font-size: 1.9rem;
    font-weight: 600;
    color: var(--success);
    word-break: break-all;
  }
  .result-unit  { font-size: 1rem; color: var(--accent2); margin-left: 6px; }
  .result-formula {
    margin-top: 10px;
    font-size: .78rem;
    color: var(--muted);
    font-family: var(--font-mono);
  }
  .err-msg { color: var(--error); font-size: .95rem; }

  /* ── tabel referensi ── */
  details { margin-top: 28px; }
  summary {
    cursor: pointer;
    font-size: .8rem;
    color: var(--muted);
    letter-spacing: .06em;
    text-transform: uppercase;
    font-weight: 600;
    list-style: none;
    display: flex;
    align-items: center;
    gap: 8px;
  }
  summary::before { content: '▸'; color: var(--accent); transition: transform .2s; }
  details[open] summary::before { transform: rotate(90deg); }

  .ref-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 14px;
    font-family: var(--font-mono);
    font-size: .78rem;
  }
  .ref-table th {
    text-align: left;
    padding: 8px 10px;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
    font-weight: 600;
    letter-spacing: .05em;
  }
  .ref-table td { padding: 7px 10px; border-bottom: 1px solid rgba(37,45,69,.5); }
  .ref-table tr:last-child td { border-bottom: none; }
  .ref-table tr:hover td { background: rgba(255,255,255,.02); }
  .mono { color: var(--accent2); }
</style>
</head>
<body>

<div class="card">

  <div class="header">
    <div class="badge">⚖ Konverter</div>
    <h1>Satuan <span>Berat</span></h1>
    <p class="subtitle">Konversi cepat antar satuan berat internasional &amp; imperial</p>
  </div>

  <form method="POST" action="">

    <div class="form-group">
      <label for="nilai">Nilai yang dikonversi</label>
      <input
        type="number"
        id="nilai"
        name="nilai"
        step="any"
        min="0"
        placeholder="Contoh: 5.25"
        value="<?= htmlspecialchars($nilai_input) ?>"
        required
      >
    </div>

    <!-- Dari / Swap / Ke -->
    <div class="row-2">
      <div class="form-group" style="margin-bottom:0">
        <label for="dari">Dari</label>
        <div class="select-wrap">
          <select id="dari" name="dari">
            <?php foreach ($satuan as $kode => $info): ?>
              <option value="<?= $kode ?>" <?= $dari === $kode ? 'selected' : '' ?>>
                <?= $info['label'] ?> (<?= $kode ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- tombol tukar -->
      <button type="button" class="swap-btn" title="Tukar satuan" onclick="tukarSatuan()">⇄</button>

      <div class="form-group" style="margin-bottom:0">
        <label for="ke">Ke</label>
        <div class="select-wrap">
          <select id="ke" name="ke">
            <?php foreach ($satuan as $kode => $info): ?>
              <option value="<?= $kode ?>" <?= $ke === $kode ? 'selected' : '' ?>>
                <?= $info['label'] ?> (<?= $kode ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </div>

    <button type="submit" class="btn">Konversi →</button>
  </form>

  <!-- hasil -->
  <?php if ($error): ?>
    <div class="result-box err">
      <div class="result-label">⚠ Kesalahan</div>
      <div class="err-msg"><?= htmlspecialchars($error) ?></div>
    </div>

  <?php elseif ($hasil !== null): ?>
    <div class="result-box ok">
      <div class="result-label">✓ Hasil konversi</div>
      <div class="result-value">
        <?= formatAngka($hasil) ?>
        <span class="result-unit"><?= htmlspecialchars($satuan[$ke]['label']) ?></span>
      </div>
      <div class="result-formula">
        <?= htmlspecialchars($nilai_input) ?> <?= $dari ?>
        &nbsp;=&nbsp;
        <?= formatAngka($hasil) ?> <?= $ke ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Tabel referensi (tersembunyi) -->
  <details>
    <summary>Tabel referensi satuan</summary>
    <table class="ref-table">
      <thead>
        <tr><th>Satuan</th><th>Simbol</th><th>Setara (gram)</th></tr>
      </thead>
      <tbody>
        <?php foreach ($satuan as $kode => $info): ?>
        <tr>
          <td><?= $info['label'] ?></td>
          <td class="mono"><?= $kode ?></td>
          <td class="mono"><?= number_format($info['faktor'], 7, '.', ',') ?> g</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </details>

</div><!-- /card -->

<script>
function tukarSatuan() {
  const dari = document.getElementById('dari');
  const ke   = document.getElementById('ke');
  const tmp  = dari.value;
  dari.value = ke.value;
  ke.value   = tmp;
}
</script>
</body>
</html>