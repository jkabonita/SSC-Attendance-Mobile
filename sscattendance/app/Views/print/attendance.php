<?php
use App\Models\SettingsModel;
$settingsModel = new SettingsModel();
$systemName = $settingsModel->getSetting('system_name') ?? (config('Organization')->systemName ?? 'SSC Attendance System');
$logo = $settingsModel->getSetting('logo') ?? (config('Organization')->logo ?? 'images/ssc-mark.svg');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html { font-size: 16px; }
        body, h2, h3, h4, h5, h6, p, table, th, td {
            font-family: 'Segoe UI', 'Arial', 'Helvetica Neue', Helvetica, sans-serif;
            letter-spacing: 0.01em;
        }
        .print-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
            padding: 1.2rem 1.5rem 2rem 1.5rem;
            max-width: 950px;
            margin: 0.5rem auto 2rem auto;
        }
        .logo img {
            height: 2.8rem;
            max-width: 100%;
        }
        .header-title {
            font-family: 'Arial Black', Arial, sans-serif;
            font-size: 1.7rem;
            text-align: center;
            font-weight: bold;
            margin-top: 0.5rem;
            margin-bottom: 0.2rem;
            word-break: break-word;
        }
        .header-sub {
            font-size: 1.1rem;
            font-weight: 400;
            text-align: center;
            margin-bottom: 1.2rem;
            color: #555;
        }
        .admin-name {
            font-size: 1.1rem;
            font-weight: bold;
            text-align: center;
            margin-top: 2rem;
            word-break: break-word;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table {
            margin-top: 1.5rem;
            border-radius: 10px;
            overflow: hidden;
            width: 100%;
            table-layout: auto;
            background: #fff;
        }
        .table thead th {
            background: #f1f5f9;
            font-weight: bold;
            border-bottom: 2px solid #e2e8f0;
            font-size: 1.05rem;
            padding: 0.75em 0.5em;
            word-break: break-word;
            white-space: nowrap;
        }
        .table tbody tr {
            transition: background 0.2s;
        }
        .table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .table tbody td {
            padding: 0.65em 0.5em;
            font-size: 1rem;
            border-bottom: 1px solid #e2e8f0;
            word-break: break-word;
            max-width: 220px;
        }
        .table-bordered {
            border: 1px solid #e2e8f0;
        }
        .btn, .input {
            margin-bottom: 0.5rem;
        }
        .d-flex.flex-wrap.gap-2 > * { margin-right: 0.5rem; margin-bottom: 0.5rem; }
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            justify-content: flex-end;
        }
        .action-buttons .btn {
            flex: 1 1 auto;
            min-width: 120px;
            max-width: 200px;
        }
        @media (max-width: 600px) {
            .print-card {
                padding: 1rem;
                margin: 0.5rem;
                border-radius: 12px;
            }
            .header-title {
                font-size: 1.3rem;
            }
            .header-sub {
                font-size: 1rem;
            }
            .admin-name {
                font-size: 1rem;
                margin-top: 1.5rem;
            }
            .table thead th, .table tbody td {
                font-size: 0.92rem;
                padding: 0.5em 0.3em;
            }
            .action-buttons {
                justify-content: center;
            }
            .action-buttons .btn {
                min-width: 100px;
            }
            .logo {
                margin: 0 auto;
            }
        }
        @media print {
            html, body {
                font-size: 15px !important;
                background: #fff !important;
            }
            .no-print { display: none !important; }
            .print-card {
                box-shadow: none;
                border-radius: 0;
                padding: 0.5cm 0.5cm 1cm 0.5cm;
                width: 100%;
                max-width: 100%;
                margin: 0 !important;
            }
            .table {
                font-size: 0.95rem;
            }
            @page {
                size: 8.5in 13in;
                margin: 1.2cm;
            }
            /* Letter size (8.5x11in) */
            @media print and (max-height: 11.5in) {
                @page { size: 8.5in 11in; margin: 1.2cm; }
            }
        }
    </style>
</head>
<body class="bg-light">
    <div class="print-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <div class="logo mb-2 mb-md-0">
                <img src="<?= base_url($logo) ?>" alt="<?= esc($systemName) ?>">
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary no-print" onclick="promptEventName('print')">Print</button>
                <button class="btn btn-success no-print" onclick="promptEventName('save')">Save as Image</button>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary no-print">Back</a>
                <a href="<?= base_url('print/history') ?>" class="btn btn-secondary no-print">Print History</a>
            </div>
        </div>
        <div class="header-title" id="event-title"><?= esc($systemName) ?></div>
        <div class="header-sub" id="event-sub">Event Attendance Report</div>
        <hr>
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($officers)): ?>
                        <?php $id_number = 1; ?>
                        <?php foreach ($officers as $officer): ?>
                            <tr>
                                <td><?= $id_number++ ?></td>
                                <td><?= esc($officer['name'], 'html') ?></td>
                                <td><?= esc($officer['position'], 'html') ?></td>
                                <td><?= !empty($officer['status']) ? esc($officer['status'], 'html') : 'No status' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center">No officers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="admin-name mt-4">
            <p><?= esc($admin['name'] ?? 'Admin', 'html') ?></p>
            <p><?= esc($admin['position'] ?? '', 'html') ?></p>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
    async function promptEventName(action) {
        const eventName = (prompt('Enter the event name:') || '').trim();
        if (!eventName || eventName.length > 255) {
            alert('Enter an event name of 1–255 characters.');
            return;
        }
        const form = new FormData();
        form.append('event_name', eventName);
        form.append(<?= json_encode(csrf_token()) ?>, <?= json_encode(csrf_hash()) ?>);
        try {
            const response = await fetch('<?= base_url('print/attendance') ?>', { method: 'POST', body: form });
            if (!response.ok) throw new Error('Unable to save print history. Refresh the page and try again.');
            document.getElementById('event-sub').textContent = eventName + ' Attendance Report';
            if (action === 'print') window.print();
            else await saveAsImage(eventName);
        } catch (error) {
            alert(error.message || 'Unable to create this report.');
        }
    }
    async function saveAsImage(eventName) {
        const controls = [...document.querySelectorAll('.no-print')];
        controls.forEach(el => el.style.display = 'none');
        try {
            const canvas = await html2canvas(document.querySelector('.print-card'), { scale: 2 });
            const link = document.createElement('a');
            link.href = canvas.toDataURL('image/png');
            link.download = eventName.replace(/[^a-z0-9_-]/gi, '_') + '_attendance_report.png';
            link.click();
        } finally {
            controls.forEach(el => el.style.display = '');
        }
    }
    // Show a print size tip for users
    window.onload = function() {
        if (window.matchMedia && window.matchMedia('print').matches === false) {
            const tip = document.createElement('div');
            tip.className = 'alert alert-info no-print';
            tip.style.marginBottom = '1rem';
            tip.innerHTML = 'Tip: For best results, select <b>8.5x13 (Legal)</b> or <b>8.5x11 (Letter)</b> in your print dialog.';
            document.querySelector('.print-card').insertBefore(tip, document.querySelector('.print-card').firstChild);
        }
    };
    </script>
</body>
</html>