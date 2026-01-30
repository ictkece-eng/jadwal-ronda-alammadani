<?php

$appName = isset($appName) ? $appName : 'Ronda Almadani';
$schedules = isset($schedules) ? $schedules : array();
$coordinators = isset($coordinators) ? $coordinators : array();
$backupUsers = isset($backupUsers) ? $backupUsers : array();
$approvedReplacements = isset($approvedReplacements) ? $approvedReplacements : array();
$todaySchedule = isset($todaySchedule) ? $todaySchedule : null;
$dbError = isset($dbError) ? $dbError : null;
$user = isset($user) ? $user : null;
$isAdmin = isset($isAdmin) ? $isAdmin : false;
$isCoordinator = isset($isCoordinator) ? $isCoordinator : false;
$month = isset($month) ? $month : date('Y-m');

$userName = 'User';
if ($user && isset($user['name']) && $user['name'] !== '') {
    $userName = $user['name'];
} elseif ($user && isset($user['username'])) {
    $userName = $user['username'];
}
$userId = ($user && isset($user['id'])) ? (int)$user['id'] : 0;
$userRole = ($user && isset($user['role'])) ? $user['role'] : '';

// Check if user is regular warga (can request replacement)
$isRegularUser = $isLoggedIn && !$isAdmin && !$isCoordinator && ($userRole === 'user' || $userRole === '');

// Month navigation
$prevMonth = date('Y-m', strtotime($month . '-01 -1 month'));
$nextMonth = date('Y-m', strtotime($month . '-01 +1 month'));

// Indonesian month names
$bulan = array(
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
);
$monthNum = (int)date('n', strtotime($month . '-01'));
$year = date('Y', strtotime($month . '-01'));
$monthNameId = $bulan[$monthNum] . ' ' . $year;

// Day names
$hariNames = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');

// todaySchedule is now array of schedules (multiple users per day)
$todaySchedules = array();
if ($todaySchedule && is_array($todaySchedule)) {
    if (isset($todaySchedule['id'])) {
        $todaySchedules = array($todaySchedule);
    } elseif (count($todaySchedule) > 0 && isset($todaySchedule[0]) && is_array($todaySchedule[0])) {
        $todaySchedules = $todaySchedule;
    }
}

// Check if today is user's turn
$isMyTurnToday = false;
if ($user && !$isAdmin && count($todaySchedules) > 0) {
    foreach ($todaySchedules as $ts) {
        if (is_array($ts) && isset($ts['user_id']) && (int)$ts['user_id'] === $userId) {
            $isMyTurnToday = true;
            break;
        }
    }
}

// Check if user is logged in
$isLoggedIn = ($user !== null);

// Build replacement lookup by schedule_date
$replacementByDate = array();
foreach ($approvedReplacements as $r) {
    $date = isset($r['schedule_date']) ? $r['schedule_date'] : '';
    if ($date) {
        $replacementByDate[$date] = $r;
    }
}

// Group schedules by date
$groupedSchedules = array();
foreach ($schedules as $s) {
    $date = $s['schedule_date'];
    if (!isset($groupedSchedules[$date])) {
        $groupedSchedules[$date] = array();
    }
    $groupedSchedules[$date][] = $s;
}

$showAllNames = (!$isLoggedIn || $isAdmin || $isCoordinator);
?>

<style>
/* Custom styles for Jadwal Ronda like the image */
.header-gold {
    background: linear-gradient(135deg, #c9a227 0%, #daa520 50%, #b8860b 100%);
    color: #000;
    font-weight: bold;
    text-align: center;
    padding: 15px;
    border-radius: 8px 8px 0 0;
}
.periode-badge {
    display: inline-block;
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%);
    color: #000;
    font-weight: bold;
    padding: 5px 15px;
    border-radius: 4px;
    border: 2px solid #8b6914;
    margin-bottom: 10px;
}
.table-jadwal {
    font-size: 0.8rem;
}
.table-jadwal thead th {
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%) !important;
    color: #000 !important;
    font-weight: bold;
    border: 1px solid #8b6914 !important;
    padding: 5px 8px;
    white-space: nowrap;
    font-size: 0.8rem;
}
.table-jadwal tbody td {
    border: 1px solid #ddd !important;
    padding: 4px 8px;
    vertical-align: middle;
}
.table-jadwal .badge {
    font-size: 0.65rem;
    padding: 2px 5px;
}
.table-jadwal tbody tr:nth-child(odd) {
    background-color: #f8f9fa;
}
.table-jadwal tbody tr:nth-child(even) {
    background-color: #e9ecef;
}
.table-jadwal tbody tr.row-today {
    background-color: #fff3cd !important;
}
.table-jadwal tbody tr.row-sunday td {
    background-color: #ffebee !important;
    color: #c62828;
}
.table-jadwal tbody tr.row-sunday td.date-cell {
    background-color: #ffcdd2 !important;
    font-weight: bold;
}
.table-jadwal tbody tr.row-saturday td {
    background-color: #e3f2fd !important;
    color: #1565c0;
}
.table-jadwal tbody tr.row-saturday td.date-cell {
    background-color: #bbdefb !important;
    font-weight: bold;
}
.table-jadwal tbody tr.row-today td {
    background-color: #fff3cd !important;
    color: #856404;
}
.table-jadwal tbody tr.row-today td.date-cell {
    background-color: #ffe69c !important;
    font-weight: bold;
}
.sidebar-box {
    border: 2px solid #c9a227;
    border-radius: 8px;
    margin-bottom: 15px;
    overflow: hidden;
}
.sidebar-header {
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%);
    color: #000;
    font-weight: bold;
    padding: 8px 12px;
    text-align: center;
    font-size: 0.9rem;
}
.sidebar-table {
    width: 100%;
    margin: 0;
    font-size: 0.85rem;
}
.sidebar-table th {
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%);
    color: #000;
    padding: 6px 8px;
    border: 1px solid #8b6914;
    font-weight: bold;
}
.sidebar-table td {
    padding: 5px 8px;
    border: 1px solid #ddd;
    background: #fff;
}
.info-box {
    border: 2px solid #c9a227;
    border-radius: 8px;
    overflow: hidden;
}
.info-header {
    background: linear-gradient(135deg, #c9a227 0%, #daa520 100%);
    color: #000;
    font-weight: bold;
    padding: 8px 12px;
    text-align: center;
}
.info-content {
    background: #fff;
    padding: 12px;
    font-size: 0.85rem;
}
.info-content ol {
    margin: 0;
    padding-left: 20px;
}
.info-content li {
    margin-bottom: 8px;
}
.info-content li:last-child {
    margin-bottom: 0;
}
.text-danger-custom { color: #dc3545; }
.text-highlight { background-color: #ffeb3b; padding: 0 3px; }
</style>


<?php if ($dbError && $dbError !== ''): ?>
    <div class="alert alert-danger mb-3">
        <div class="fw-semibold"><i class="bi bi-exclamation-triangle"></i> Catatan Database</div>
        <div class="small mb-2">
            <?php echo nl2br(htmlspecialchars($dbError)); ?>
        </div>
        <div class="small text-danger-custom mb-1">
            <b>Solusi cepat:</b>
            <ol class="mb-1">
                <li>Periksa <b>DATABASE_URL</b> atau <b>DB_HOST/DB_USER/DB_PASS</b> di file <code>.env</code>.<br>Contoh untuk TiDB Cloud:<br>
                <code>DATABASE_URL=mysql://user:password@host:port/dbname</code></li>
                <li>Jika pakai TiDB Cloud, pastikan <b>DB_SSL_CA_PATH</b> atau <b>DB_SSL_CA_PEM</b> sudah diisi dan file CA sudah ada.</li>
                <li>Untuk development lokal (tanpa SSL), tambahkan <code>DB_SSL_REQUIRED=false</code> di <code>.env</code>.</li>
                <li>Jika error file tidak ditemukan, pastikan file <code>config/certs/tidb-ca.pem</code> sudah ada dan path-nya benar.</li>
            </ol>
            <b>Contoh .env untuk TiDB Cloud:</b><br>
            <code>DATABASE_URL=mysql://user:password@host:port/dbname</code><br>
            <code>DB_SSL_CA_PATH=config/certs/tidb-ca.pem</code><br>
            <code>DB_SSL_REQUIRED=true</code><br>
            <b>Contoh .env untuk lokal:</b><br>
            <code>DB_HOST=localhost</code><br>
            <code>DB_USER=root</code><br>
            <code>DB_PASS=</code><br>
            <code>DB_NAME=ronda</code><br>
            <code>DB_SSL_REQUIRED=false</code>
        </div>
        <div class="small text-muted">Silakan cek konfigurasi database & file CA. Jika error detail di atas menyebutkan file tidak ditemukan, pastikan file <code>config/certs/tidb-ca.pem</code> sudah ter-deploy di Vercel.</div>
    </div>
<?php endif; ?>

<!-- Header -->
<div class="header-gold mb-3">
    <h4 class="mb-1">JADWAL RONDA PERUM. ALAM MADANI</h4>
    <div>RT 08 / RW 20</div>
</div>

<!-- User Welcome (if logged in) -->
<?php if ($isLoggedIn): ?>
<div class="alert alert-success py-2 mb-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <i class="bi bi-person-check-fill"></i> Halo, <strong><?php echo htmlspecialchars($userName); ?></strong>!
            <?php if ($isAdmin): ?>
                <span class="badge bg-danger">Admin</span>
            <?php elseif ($isCoordinator): ?>
                <span class="badge bg-primary">Koordinator</span>
            <?php elseif ($userRole === 'backup'): ?>
                <span class="badge bg-warning text-dark">Backup</span>
            <?php else: ?>
                <span class="badge bg-secondary">Warga</span>
            <?php endif; ?>
        </div>
        <?php if ($isMyTurnToday): ?>
            <span class="badge bg-danger"><i class="bi bi-bell-fill"></i> Giliran Anda Ronda Malam Ini!</span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="row">
    <!-- Main Schedule Table -->
    <div class="col-12 col-lg-8 mb-3">
        <!-- Periode Badge & Navigation -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div class="periode-badge">
                <i class="bi bi-calendar3"></i> Periode : <?php echo htmlspecialchars($monthNameId); ?>
            </div>
            <div>
                <a class="btn btn-sm btn-outline-secondary" href="?month=<?php echo $prevMonth; ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <a class="btn btn-sm btn-outline-secondary" href="?month=<?php echo $nextMonth; ?>">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Schedule Table -->
        <div class="table-responsive">
            <table class="table table-jadwal table-bordered mb-0">
                <thead>
                    <tr>
                        <th style="width: 180px">Hari, Tanggal</th>
                        <th>Nama</th>
                        <th style="width: 60px">Blok</th>
                        <th style="width: 120px" class="hide-mobile">No HP</th>
                        <th style="width: 130px">Pengganti Ronda</th>
                        <?php if ($isRegularUser): ?>
                        <th style="width: 70px">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($groupedSchedules) === 0): ?>
                    <tr>
                        <td colspan="<?php echo $isRegularUser ? 6 : 5; ?>" class="text-center text-muted py-4">
                            <i class="bi bi-calendar-x" style="font-size: 2rem;"></i><br>
                            Belum ada jadwal bulan ini.
                            <?php if ($isAdmin): ?>
                            <br><a href="<?php echo htmlspecialchars($baseUrl); ?>/admin/schedules?month=<?php echo $month; ?>" class="btn btn-primary btn-sm mt-2">Generate Jadwal</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($groupedSchedules as $date => $daySchedules): 
                            $dayNum = (int)date('w', strtotime($date));
                            $dayDate = (int)date('d', strtotime($date));
                            $dayMonth = (int)date('n', strtotime($date));
                            $dayYear = date('Y', strtotime($date));
                            $isToday = ($date === date('Y-m-d'));
                            $isPast = ($date < date('Y-m-d'));
                            $isSunday = ($dayNum === 0);
                            $isSaturday = ($dayNum === 6);
                            
                            // Row class priority: today > sunday > saturday
                            $rowClass = '';
                            if ($isToday) {
                                $rowClass = 'row-today';
                            } elseif ($isSunday) {
                                $rowClass = 'row-sunday';
                            } elseif ($isSaturday) {
                                $rowClass = 'row-saturday';
                            }
                            
                            // Format: Senin, 01 Desember 2025
                            $formattedDate = $hariNames[$dayNum] . ', ' . str_pad($dayDate, 2, '0', STR_PAD_LEFT) . ' ' . $bulan[$dayMonth] . ' ' . $dayYear;
                            
                            // Check for replacement
                            $replacement = isset($replacementByDate[$date]) ? $replacementByDate[$date] : null;
                            $replacementName = $replacement ? (isset($replacement['backup_name']) ? $replacement['backup_name'] : '-') : '-';
                            
                            // Count rows for this date (for rowspan)
                            $rowCount = count($daySchedules);
                            $firstRow = true;
                        ?>
                            <?php foreach ($daySchedules as $idx => $s): 
                                $sName = isset($s['user_name']) && $s['user_name'] ? $s['user_name'] : (isset($s['username']) ? $s['username'] : '-');
                                $sBlok = isset($s['blok']) ? $s['blok'] : '-';
                                $sPhone = isset($s['phone']) ? $s['phone'] : '-';
                                $isMySchedule = ($userId > 0 && isset($s['user_id']) && (int)$s['user_id'] === $userId);
                            ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <?php if ($firstRow): ?>
                                <td rowspan="<?php echo $rowCount; ?>" class="date-cell<?php echo $isToday ? ' fw-bold' : ''; ?>">
                                    <?php echo htmlspecialchars($formattedDate); ?>
                                    <?php if ($isToday): ?>
                                        <span class="badge bg-success">Hari Ini</span>
                                    <?php elseif ($isSunday): ?>
                                        <span class="badge bg-danger">Minggu</span>
                                    <?php elseif ($isSaturday): ?>
                                        <span class="badge bg-primary">Sabtu</span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                                <td class="<?php echo $isMySchedule ? 'fw-bold text-primary' : ''; ?>">
                                    <?php echo htmlspecialchars($sName); ?>
                                    <?php if ($isMySchedule): ?>
                                        <i class="bi bi-star-fill text-warning" title="Jadwal Anda"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($sBlok); ?></td>
                                <td class="hide-mobile"><?php echo htmlspecialchars($sPhone); ?></td>
                                <?php if ($firstRow): ?>
                                <td rowspan="<?php echo $rowCount; ?>"><?php echo htmlspecialchars($replacementName); ?></td>
                                <?php endif; ?>
                                <?php if ($isRegularUser): ?>
                                <td>
                                    <?php if ($isMySchedule): ?>
                                    <a href="<?php echo htmlspecialchars($baseUrl); ?>/replacements/create?schedule_id=<?php echo (int)$s['id']; ?>" 
                                       class="btn btn-sm btn-outline-warning" title="Minta Pengganti">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </a>
                                    <?php else: ?>
                                    -
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php $firstRow = false; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-12 col-lg-4">
        <!-- Back Up / Pengganti Ronda -->
        <div class="sidebar-box">
            <div class="sidebar-header">
                <i class="bi bi-person-plus-fill"></i> Back Up / Pengganti Ronda
            </div>
            <table class="sidebar-table">
                <thead>
                    <tr>
                        <th style="width: 30px">No</th>
                        <th>Nama</th>
                        <th style="width: 40px">Blok</th>
                        <th>No HP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($backupUsers) === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($backupUsers as $b): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars(isset($b['name']) ? $b['name'] : '-'); ?></td>
                            <td><?php echo htmlspecialchars(isset($b['blok']) ? $b['blok'] : '-'); ?></td>
                            <td><?php echo htmlspecialchars(isset($b['phone']) ? $b['phone'] : '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Coordinator Ronda -->
        <div class="sidebar-box">
            <div class="sidebar-header">
                <i class="bi bi-person-badge-fill"></i> Coordinator Ronda
            </div>
            <table class="sidebar-table">
                <thead>
                    <tr>
                        <th style="width: 30px">No</th>
                        <th>Nama</th>
                        <th style="width: 40px">Blok</th>
                        <th>No HP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($coordinators) === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($coordinators as $c): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars(isset($c['name']) ? $c['name'] : '-'); ?></td>
                            <td><?php echo htmlspecialchars(isset($c['blok']) ? $c['blok'] : '-'); ?></td>
                            <td><?php echo htmlspecialchars(isset($c['phone']) ? $c['phone'] : '-'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Informasi -->
        <div class="info-box">
            <div class="info-header">
                <i class="bi bi-info-circle-fill"></i> Informasi
            </div>
            <div class="info-content">
                <ol>
                    <li>Mohon Maaf Bila Ada kesalahan Pemilihan Nama, Alamat &amp; No Hp (Mohon diinfokan ke Coord. Ronda).</li>
                    <li>Mohon Maaf Jika Request Schedule Ronda tidak ter-akomodir, dan Hari Libur akan di Rotasi.</li>
                    <li><span class="text-highlight">Kegiatan Ronda Malam dilakukan Pada Jam 00:00 - 04:00 wib</span></li>
                    <li>Toleransi Kehadiran Ronda Paling Lambat <strong>1 Jam</strong>, jika terlewat 1 jam sesuai kesepakatan dianggap tidak hadir</li>
                    <li>Jika Peserta Ronda tidak bisa hadir, <span class="text-danger-custom fw-bold">Wajib</span> mencari pengganti / Change Schedule atau Berkoordinasi dengan Coord. Ronda.</li>
                    <li>Untuk Penggantian Uang Ronda sebesar <strong>Rp. 50.000</strong>/orang/malam (Sesuai kesepakatan Musyawarah)</li>
                </ol>
            </div>
        </div>
    </div>
</div>
