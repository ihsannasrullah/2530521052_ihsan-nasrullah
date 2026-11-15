<?php
declare(strict_types=1);

foreach (['Kendaraan', 'Motor', 'Mobil', 'TransaksiSewa'] as $file) {
    require_once __DIR__ . '/classes/' . $file . '.php';
}

session_start();

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatRupiah(int $value): string
{
    return 'Rp' . number_format($value, 0, ',', '.');
}

function hasIncompleteObject($value): bool
{
    if (is_object($value) && get_class($value) === '__PHP_Incomplete_Class') {
        return true;
    }

    if (is_array($value)) {
        foreach ($value as $item) {
            if (hasIncompleteObject($item)) {
                return true;
            }
        }
    }

    return false;
}

function resetSessionData(): void
{
    $_SESSION['kend'] = [
        'MTR01' => new Motor('MTR01', 'Honda', 'Vario 160', 2023, 120000, 'F 1234 AB', 160),
        'MBL01' => new Mobil('MBL01', 'Toyota', 'Avanza', 2022, 350000, 'F 5678 CD', 4),
    ];

    $_SESSION['trx'] = [];
    unset($_SESSION['pel']);
}

if (!isset($_SESSION['kend'], $_SESSION['trx']) || isset($_SESSION['pel']) || hasIncompleteObject($_SESSION['kend']) || hasIncompleteObject($_SESSION['trx'])) {
    resetSessionData();
}

$kend = $_SESSION['kend'];
$trx = $_SESSION['trx'];
$msg = '';
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? '';

if ($requestMethod === 'POST') {
    try {
        $aksi = $_POST['aksi'] ?? '';

        switch ($aksi) {
            case 'kend':
                $kode = trim((string) ($_POST['kode'] ?? ''));
                if ($kode === '') {
                    throw new InvalidArgumentException('Kode kendaraan wajib diisi');
                }

                if (isset($kend[$kode])) {
                    throw new Exception('Kode sudah ada');
                }

                $jenis = $_POST['jenis'] ?? 'Motor';
                $merk = trim((string) ($_POST['merk'] ?? ''));
                $model = trim((string) ($_POST['model'] ?? ''));
                $tahun = (int) ($_POST['tahun'] ?? 2024);
                $tarif = (int) ($_POST['tarif'] ?? 0);
                $plat = trim((string) ($_POST['plat'] ?? ''));
                $detail = (int) ($_POST['detail'] ?? 0);
                $transmisiMotor = (string) ($_POST['transmisi'] ?? 'Matic');
                $transmisiMobil = (string) ($_POST['transmisiMobil'] ?? 'Matic');
                $bahanBakar = (string) ($_POST['bahanBakar'] ?? 'Bensin');

                if ($jenis === 'Mobil') {
                    $kend[$kode] = new Mobil($kode, $merk, $model, $tahun, $tarif, $plat, $detail, $bahanBakar, $transmisiMobil);
                } else {
                    $kend[$kode] = new Motor($kode, $merk, $model, $tahun, $tarif, $plat, $detail, $transmisiMotor);
                }
                break;

            case 'sewa':
                $kodeKendaraan = (string) ($_POST['kendaraan'] ?? '');
                $hari = max(1, (int) ($_POST['hari'] ?? 1));
                $namaPenyewa = trim((string) ($_POST['nama'] ?? ''));
                $telepon = trim((string) ($_POST['tel'] ?? ''));
                $alamat = trim((string) ($_POST['alamat'] ?? ''));
                $identitas = trim((string) ($_POST['identitas'] ?? ''));

                if ($namaPenyewa === '') {
                    throw new InvalidArgumentException('Nama penyewa wajib diisi');
                }

                if (!isset($kend[$kodeKendaraan])) {
                    throw new Exception('Kendaraan tidak ditemukan');
                }

                $kendaraan = $kend[$kodeKendaraan];
                if ($kendaraan->getStatus() !== 'Tersedia') {
                    throw new Exception('Kendaraan sedang disewa');
                }

                $idTransaksi = 'TRX' . date('His') . rand(10, 99);
                $trx[$idTransaksi] = new TransaksiSewa(
                    $idTransaksi,
                    $namaPenyewa,
                    $kendaraan->getKode(),
                    $hari,
                    $kendaraan->getTarif(),
                    $telepon,
                    $alamat,
                    $identitas
                );
                $kendaraan->setStatus('Disewa');
                break;

            case 'kembali':
                $kodeTransaksi = trim((string) ($_POST['trx'] ?? ''));
                if (!isset($trx[$kodeTransaksi])) {
                    throw new Exception('Transaksi tidak ditemukan');
                }

                $transaksi = $trx[$kodeTransaksi];
                $transaksi->selesai();

                if (isset($kend[$transaksi->getKendaraan()])) {
                    $kend[$transaksi->getKendaraan()]->setStatus('Tersedia');
                }
                break;

            case 'hapusT':
                $kodeTransaksi = trim((string) ($_POST['trx'] ?? ''));
                if (!isset($trx[$kodeTransaksi])) {
                    throw new Exception('Transaksi tidak ditemukan');
                }

                $transaksi = $trx[$kodeTransaksi];
                if (isset($kend[$transaksi->getKendaraan()]) && $transaksi->getStatus() === 'Disewa') {
                    $kend[$transaksi->getKendaraan()]->setStatus('Tersedia');
                }

                unset($trx[$kodeTransaksi]);
                break;

            case 'hapusK':
                $kode = trim((string) ($_POST['kode'] ?? ''));
                unset($kend[$kode]);
                break;

            default:
                throw new InvalidArgumentException('Aksi tidak valid');
        }

        $_SESSION['kend'] = $kend;
        $_SESSION['trx'] = $trx;
        $msg = 'Data berhasil diproses.';
    } catch (Throwable $e) {
        $msg = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GearRent</title>
    <style>
        :root {
            --bg: #f4f7fb;
            --panel: #ffffff;
            --soft: #f8fafc;
            --line: #e2e8f0;
            --text: #1f2937;
            --muted: #64748b;
            --dark: #111827;
            --yellow: #f59e0b;
            --shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .head {
            background: var(--dark);
            color: #fff;
            padding: 22px 0;
            box-shadow: 0 6px 18px rgba(17, 24, 39, 0.18);
        }

        .head-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 0.04em;
        }

        .brand span {
            color: var(--yellow);
        }

        .tag {
            font-size: 12px;
            letter-spacing: 0.08em;
            opacity: 0.8;
            text-transform: uppercase;
        }

        .wrap {
            max-width: 1200px;
            margin: 28px auto;
            padding: 0 20px 40px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .stat {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: var(--shadow);
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .stat-value {
            margin-top: 10px;
            font-size: 34px;
            font-weight: 700;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 20px;
            align-items: start;
        }

        .left-col,
        .right-col {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .box {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow);
        }

        .box h2 {
            margin: 0 0 18px;
            font-size: 22px;
        }

        .cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            margin-bottom: 0;
            border: 1px solid #d1d9e6;
            border-radius: 10px;
            background: var(--soft);
            font-size: 14px;
            color: var(--text);
        }

        .cols > div:not(.full) input,
        .cols > div:not(.full) select {
            margin-bottom: 18px;
        }

        form > button {
            margin-top: 8px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #93c5fd;
            background: #fff;
        }

        button {
            background: var(--dark);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-weight: 700;
            cursor: pointer;
        }

        button.secondary {
            background: #e2e8f0;
            color: var(--text);
        }

        .action-btn {
            padding: 8px 12px;
            font-size: 12px;
        }

        .vehicle-code {
            display: block;
            margin-top: 4px;
            color: var(--muted);
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 11px 10px;
            border-bottom: 1px solid var(--line);
            text-align: left;
        }

        th {
            background: var(--soft);
            color: var(--muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .specification ul {
            margin: 0;
            padding-left: 16px;
            line-height: 1.5;
        }

        .scroll {
            overflow-x: auto;
        }

        .msg {
            background: #fff7e8;
            border: 1px solid #f7d59d;
            color: #8a5b00;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .stats,
            .content-grid,
            .cols {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="head">
        <div class="head-inner">
            <div class="brand">GEAR<span>RENT</span></div>
            <div class="tag">UTS PBO Kelompok 6</div>
        </div>
    </div>

    <main class="wrap">
        <?php if ($msg): ?>
            <div class="msg"><?= h($msg) ?></div>
        <?php endif; ?>

        <?php
        $tersediaCount = 0;
        $disewaCount = 0;
        foreach ($kend as $k) {
            if (is_object($k) && method_exists($k, 'getStatus') && $k->getStatus() === 'Tersedia') {
                $tersediaCount++;
            } elseif (is_object($k) && method_exists($k, 'getStatus') && $k->getStatus() === 'Disewa') {
                $disewaCount++;
            }
        }
        ?>

        <div class="stats">
            <div class="stat">
                <div class="stat-label">Kendaraan</div>
                <div class="stat-value"><?= count($kend) ?></div>
            </div>
            <div class="stat">
                <div class="stat-label">Tersedia</div>
                <div class="stat-value"><?= $tersediaCount ?></div>
            </div>
            <div class="stat">
                <div class="stat-label">Sedang disewa</div>
                <div class="stat-value"><?= $disewaCount ?></div>
            </div>
            <div class="stat">
                <div class="stat-label">Transaksi</div>
                <div class="stat-value"><?= count($trx) ?></div>
            </div>
        </div>

        <div class="content-grid">
            <div class="left-col">
                <div class="box">
                    <h2>Tambah Kendaraan</h2>
                    <form method="post">
                        <input type="hidden" name="aksi" value="kend">
                        <div class="cols">
                            <div>
                                <label>Jenis</label>
                                <select name="jenis" id="jenis-kendaraan">
                                    <option value="Motor">Motor</option>
                                    <option value="Mobil">Mobil</option>
                                </select>

                                <label>Kode</label>
                                <input name="kode" placeholder="Contoh: MTR02" required>

                                <label>Merk</label>
                                <input name="merk" placeholder="Contoh: Honda" required>

                                <label>Model</label>
                                <input name="model" placeholder="Contoh: Beat" required>
                            </div>
                            <div>
                                <label>Tahun</label>
                                <input name="tahun" type="number" placeholder="Contoh: 2024">

                                <label>Tarif per hari</label>
                                <input name="tarif" type="number" placeholder="Contoh: 120000">

                                <label>Nomor polisi</label>
                                <input name="plat" placeholder="Contoh: F 1234 ABC" required>

                                <label id="detail-label">Kapasitas mesin (CC)</label>
                                <input name="detail" id="detail-kendaraan" type="number" min="1" placeholder="Contoh: 150">

                                <div id="opsi-motor">
                                    <label>Transmisi</label>
                                    <select name="transmisi">
                                        <option value="Matic">Matic</option>
                                        <option value="Kopling">Kopling</option>
                                    </select>
                                </div>

                                <div id="opsi-mobil" hidden>
                                    <label>Bahan bakar</label>
                                    <select name="bahanBakar">
                                        <option value="Bensin">Bensin</option>
                                        <option value="Diesel">Diesel</option>
                                    </select>

                                    <label>Transmisi</label>
                                    <select name="transmisiMobil">
                                        <option value="Matic">Matic</option>
                                        <option value="Manual">Manual</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <button type="submit">Tambah Kendaraan</button>
                    </form>
                </div>

                <div class="box">
                    <h2>Daftar Kendaraan</h2>
                    <div class="scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kendaraan</th>
                                    <th>Spesifikasi</th>
                                    <th>Tarif/hari</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kend as $k): ?>
                                    <tr>
                                        <td>
                                            <?= h($k->label()) ?>
                                            <span class="vehicle-code"><?= h($k->getKode()) ?></span>
                                        </td>
                                        <td class="specification">
                                            <ul>
                                                <?php foreach (explode("\n", $k->infoKhusus()) as $detail): ?>
                                                    <li><?= h($detail) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </td>
                                        <td><?= formatRupiah($k->getTarif()) ?></td>
                                        <td><?= h($k->getStatus()) ?></td>
                                        <td>
                                            <form method="post">
                                                <input type="hidden" name="aksi" value="hapusK">
                                                <input type="hidden" name="kode" value="<?= h($k->getKode()) ?>">
                                                <button type="submit" class="secondary action-btn">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="right-col">
                <div class="box">
                    <h2>Penyewaan</h2>
                    <form method="post">
                        <input type="hidden" name="aksi" value="sewa">
                        <div class="cols">
                            <div class="full">
                                <label>Nama penyewa</label>
                                <input name="nama" placeholder="Nama lengkap" required>
                            </div>

                            <div class="full">
                                <label>Telepon</label>
                                <input name="tel" placeholder="0812...">
                            </div>

                            <div class="full">
                                <label>Alamat</label>
                                <input name="alamat" placeholder="Alamat">
                            </div>

                            <div class="full">
                                <label>Nomor Identitas</label>
                                <input name="identitas" placeholder="Nomor KTP / SIM">
                            </div>

                            <div class="full">
                                <label>Kendaraan tersedia</label>
                                <select name="kendaraan">
                                    <?php foreach ($kend as $k): ?>
                                        <?php if ($k->getStatus() === 'Tersedia'): ?>
                                            <option value="<?= h($k->getKode()) ?>"><?= h($k->label()) ?> - <?= formatRupiah($k->getTarif()) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="full">
                                <label>Lama sewa (hari)</label>
                                <input name="hari" type="number" min="1" value="1">
                            </div>
                        </div>
                        <button type="submit">Proses Penyewaan</button>
                    </form>
                </div>

                <div class="box">
                    <h2>Riwayat dan Pengembalian</h2>
                    <div class="scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Penyewa</th>
                                    <th>Kendaraan</th>
                                    <th>Hari</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($trx as $t): ?>
                                    <tr>
                                        <td><?= h($t->getKode()) ?></td>
                                        <td><?= h($t->getNamaPenyewa()) ?></td>
                                        <td><?= h($kend[$t->getKendaraan()]->label() ?? '-') ?></td>
                                        <td><?= $t->getHari() ?></td>
                                        <td><?= formatRupiah($t->getTotal()) ?></td>
                                        <td><?= h($t->getStatus()) ?></td>
                                        <td>
                                            <?php if ($t->getStatus() === 'Disewa'): ?>
                                                <form method="post">
                                                    <input type="hidden" name="aksi" value="kembali">
                                                    <input type="hidden" name="trx" value="<?= h($t->getKode()) ?>">
                                                    <button type="submit" class="secondary action-btn">Kembalikan</button>
                                                </form>
                                            <?php endif; ?>

                                            <form method="post" style="margin-top: 6px;">
                                                <input type="hidden" name="aksi" value="hapusT">
                                                <input type="hidden" name="trx" value="<?= h($t->getKode()) ?>">
                                                <button type="submit" class="secondary action-btn">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        const jenisKendaraan = document.getElementById('jenis-kendaraan');
        const detailLabel = document.getElementById('detail-label');
        const detailKendaraan = document.getElementById('detail-kendaraan');
        const opsiMotor = document.getElementById('opsi-motor');
        const opsiMobil = document.getElementById('opsi-mobil');

        function sesuaikanFormKendaraan() {
            const pilihMotor = jenisKendaraan.value === 'Motor';
            opsiMotor.hidden = !pilihMotor;
            opsiMobil.hidden = pilihMotor;
            detailLabel.textContent = pilihMotor ? 'Kapasitas mesin (CC)' : 'Jumlah kursi';
            detailKendaraan.placeholder = pilihMotor ? 'Contoh: 150' : 'Contoh: 4';
        }

        jenisKendaraan.addEventListener('change', sesuaikanFormKendaraan);
        sesuaikanFormKendaraan();
    </script>
</body>
</html>

