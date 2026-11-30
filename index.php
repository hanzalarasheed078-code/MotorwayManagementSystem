<?php
require_once __DIR__ . '/includes.php';

$vehicles = readData('vehicles.json');
$challans = readData('challans.json');
$trips = readData('trips.json');
$checks = readData('checks.json');
$message = '';
$error = '';
$printChallan = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'check_vehicle') {
        $type = trim($_POST['vehicle_type'] ?? '');
        $weight = (float)($_POST['weight'] ?? 0);
        $plate = strtoupper(trim($_POST['plate'] ?? ''));
        $limits = [
            'Car' => 0, 'Motorcycle' => 0, 'Van' => 3000,
            'Bus' => 18000, 'Truck' => 30000, 'Heavy Truck' => 40000
        ];
        $allowed = array_key_exists($type, $limits) && $weight > 0;
        $limit = $limits[$type] ?? 0;
        $status = $allowed && ($limit === 0 || $weight <= $limit);
        $record = [
            'plate' => $plate, 'type' => $type, 'weight' => $weight,
            'limit' => $limit, 'status' => $status ? 'Allowed' : 'Not allowed',
            'date' => date('Y-m-d H:i')
        ];
        array_unshift($checks, $record);
        writeData('checks.json', $checks);
        $message = $status ? 'Vehicle check complete: this vehicle is allowed.' : 'Vehicle check complete: this vehicle is not allowed under the sample rules.';
    }

    if ($action === 'create_challan') {
        $plate = strtoupper(trim($_POST['plate'] ?? ''));
        $owner = trim($_POST['owner'] ?? '');
        $cnic = trim($_POST['cnic'] ?? '');
        $vehicle = trim($_POST['vehicle'] ?? '');
        $model = trim($_POST['model'] ?? '');
        $reason = trim($_POST['reason'] ?? '');
        $details = trim($_POST['details'] ?? '');
        $speed = (int)($_POST['speed'] ?? 0);
        $fine = (int)($_POST['fine'] ?? 0);
        $photoName = '';

        if ($plate && $owner && $cnic && $vehicle && $model && $reason) {
            if (!empty($_FILES['vehicle_photo']['name'])) {
                $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
                $ext = strtolower(pathinfo($_FILES['vehicle_photo']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowedExt, true) && $_FILES['vehicle_photo']['error'] === UPLOAD_ERR_OK) {
                    $photoName = uniqid('vehicle_', true) . '.' . $ext;
                    move_uploaded_file($_FILES['vehicle_photo']['tmp_name'], __DIR__ . '/uploads/' . $photoName);
                }
            }
            $challan = [
                'id' => 'CH-' . date('ymd') . '-' . rand(100, 999),
                'plate' => $plate, 'owner' => $owner, 'cnic' => $cnic,
                'vehicle' => $vehicle, 'model' => $model, 'reason' => $reason,
                'details' => $details, 'speed' => $speed, 'fine' => $fine,
                'photo' => $photoName, 'date' => date('Y-m-d H:i')
            ];
            array_unshift($challans, $challan);
            writeData('challans.json', $challans);
            $printChallan = $challan;
            $message = 'E-Challan created successfully. Use the Print button on the challan.';
        } else {
            $error = 'Please fill in all required challan fields.';
        }
    }

    if ($action === 'calculate_toll') {
        $start = trim($_POST['start'] ?? '');
        $end = trim($_POST['end'] ?? '');
        $vehicleType = trim($_POST['toll_vehicle'] ?? 'Car');
        $distance = (float)($_POST['distance'] ?? 0);
        $rates = ['Motorcycle' => 2, 'Car' => 4, 'Van' => 6, 'Bus' => 9, 'Truck' => 12, 'Heavy Truck' => 15];
        $rate = $rates[$vehicleType] ?? 4;
        $amount = round($distance * $rate);
        if ($start && $end && $distance > 0) {
            $trip = [
                'start' => $start, 'end' => $end, 'vehicle' => $vehicleType,
                'distance' => $distance, 'rate' => $rate, 'amount' => $amount,
                'date' => date('Y-m-d H:i')
            ];
            array_unshift($trips, $trip);
            writeData('trips.json', $trips);
            $message = 'Toll calculated. Estimated amount: Rs. ' . number_format($amount);
        } else {
            $error = 'Enter start point, end point and a distance greater than zero.';
        }
    }

    if ($action === 'vip_protocol') {
        $vipPlate = strtoupper(trim($_POST['vip_plate'] ?? ''));
        $vipType = trim($_POST['vip_type'] ?? 'VIP');
        if ($vipPlate !== '') {
            $message = "VIP protocol set for {$vipPlate}. Keep the vehicle in the far-left lane and keep the fast lane clear.";
        } else {
            $error = 'Enter the VIP vehicle registration number.';
        }
    }

    $vehicles = readData('vehicles.json');
    $challans = readData('challans.json');
    $trips = readData('trips.json');
    $checks = readData('checks.json');
}

$counts = ['vehicles' => count($vehicles), 'challans' => count($challans), 'trips' => count($trips), 'checks' => count($checks)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorway Management System</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/script.js" defer></script>
</head>
<body>
<header class="topbar">
    <div>
        <p class="eyebrow">MOTORWAY ADMIN PORTAL</p>
        <h1>Motorway Management System</h1>
        <p class="subheading">A simple student project for basic motorway operations</p>
    </div>
    <div class="top-tag">MMS · DEMO</div>
</header>

<div class="page-wrap">
    <nav class="nav">
        <a href="#dashboard">Dashboard</a>
        <a href="#vehicle-check">Vehicle Check</a>
        <a href="#challan">E-Challan</a>
        <a href="#toll">Toll Calculator</a>
        <a href="#vip">VIP Protocol</a>
        <a href="#records">Recent Records</a>
    </nav>

    <?php if ($message): ?><div class="notice success"><?= h($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>

    <section id="dashboard" class="section">
        <div class="section-heading">
            <div><p class="eyebrow">OVERVIEW</p><h2>Dashboard</h2></div>
            <span class="muted"><?= date('d M Y') ?></span>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><span>Total vehicle checks</span><strong><?= $counts['checks'] ?></strong></div>
            <div class="stat-card"><span>E-Challans generated</span><strong><?= $counts['challans'] ?></strong></div>
            <div class="stat-card"><span>Toll calculations</span><strong><?= $counts['trips'] ?></strong></div>
            <div class="stat-card"><span>Registered demo vehicles</span><strong><?= $counts['vehicles'] ?></strong></div>
        </div>
        <div class="info-panel">
            <h3>Project modules</h3>
            <p>This demo combines vehicle eligibility checks, e-challan generation, toll estimation and VIP lane planning in one small PHP website.</p>
        </div>
    </section>

    <section id="vehicle-check" class="section">
        <div class="section-heading"><div><p class="eyebrow">SAFETY & ELIGIBILITY</p><h2>Vehicle Weight Check</h2></div></div>
        <div class="two-col">
            <form method="post" class="panel">
                <input type="hidden" name="action" value="check_vehicle">
                <label>Registration number<input name="plate" placeholder="e.g. ABC-123" required></label>
                <label>Vehicle type
                    <select name="vehicle_type" required>
                        <option value="">Select vehicle</option>
                        <option>Motorcycle</option><option>Car</option><option>Van</option>
                        <option>Bus</option><option>Truck</option><option>Heavy Truck</option>
                    </select>
                </label>
                <label>Current weight (kg)<input type="number" name="weight" min="1" step="1" placeholder="Enter weight" required></label>
                <button type="submit">Check eligibility</button>
            </form>
            <div class="panel pale">
                <h3>Sample project limits</h3>
                <p class="muted small">These are simplified demo values for learning, not official motorway regulations.</p>
                <table><tr><th>Vehicle</th><th>Maximum demo weight</th></tr>
                    <tr><td>Motorcycle / Car</td><td>No weight rule in this demo</td></tr>
                    <tr><td>Van</td><td>3,000 kg</td></tr><tr><td>Bus</td><td>18,000 kg</td></tr>
                    <tr><td>Truck</td><td>30,000 kg</td></tr><tr><td>Heavy Truck</td><td>40,000 kg</td></tr>
                </table>
                <p class="small muted">A vehicle above its sample limit is marked “Not allowed”.</p>
            </div>
        </div>
    </section>

    <section id="challan" class="section">
        <div class="section-heading"><div><p class="eyebrow">TRAFFIC ENFORCEMENT DEMO</p><h2>Create E-Challan</h2></div></div>
        <form method="post" enctype="multipart/form-data" class="panel form-grid">
            <input type="hidden" name="action" value="create_challan">
            <label>Vehicle registration number<input name="plate" placeholder="ABC-123" required></label>
            <label>Vehicle name / type<input name="vehicle" placeholder="Toyota Corolla" required></label>
            <label>Vehicle model<input name="model" placeholder="2020" required></label>
            <label>Registered owner's name<input name="owner" placeholder="Owner full name" required></label>
            <label>CNIC number (demo)<input name="cnic" placeholder="00000-0000000-0" pattern="[0-9]{5}-[0-9]{7}-[0-9]{1}" required></label>
            <label>Captured speed (km/h)<input type="number" name="speed" min="0" placeholder="e.g. 135"></label>
            <label>Violation reason
                <select name="reason" required>
                    <option value="">Select reason</option><option>Over-speeding</option>
                    <option>Reckless driving</option><option>Wrong lane / lane violation</option>
                    <option>Overloading</option><option>Other traffic violation</option>
                </select>
            </label>
            <label>Fine amount (Rs.)<input type="number" name="fine" min="0" value="2000" required></label>
            <label class="full">Additional description<textarea name="details" rows="3" placeholder="Write a short explanation of the violation"></textarea></label>
            <label class="full">Vehicle picture (JPG, PNG or WEBP)<input type="file" name="vehicle_photo" accept=".jpg,.jpeg,.png,.webp"></label>
            <div class="full"><button type="submit">Generate e-challan</button></div>
        </form>

        <?php if ($printChallan): ?>
        <div class="challan-card" id="printable-challan">
            <div class="challan-head"><div><p class="eyebrow">MOTORWAY MANAGEMENT SYSTEM</p><h3>Electronic Traffic Challan</h3></div><strong><?= h($printChallan['id']) ?></strong></div>
            <?php if ($printChallan['photo']): ?><img class="challan-photo" src="uploads/<?= h($printChallan['photo']) ?>" alt="Uploaded vehicle"><?php endif; ?>
            <div class="challan-details">
                <p><b>Vehicle:</b> <?= h($printChallan['vehicle']) ?> (<?= h($printChallan['model']) ?>)</p>
                <p><b>Registration:</b> <?= h($printChallan['plate']) ?></p>
                <p><b>Owner:</b> <?= h($printChallan['owner']) ?></p>
                <p><b>CNIC:</b> <?= h($printChallan['cnic']) ?></p>
                <p><b>Captured speed:</b> <?= h($printChallan['speed']) ?> km/h</p>
                <p><b>Violation:</b> <?= h($printChallan['reason']) ?></p>
                <p><b>Description:</b> <?= h($printChallan['details'] ?: 'No additional details') ?></p>
                <p><b>Fine:</b> Rs. <?= number_format((int)$printChallan['fine']) ?></p>
                <p><b>Date:</b> <?= h($printChallan['date']) ?></p>
            </div>
            <button type="button" onclick="window.print()">Print challan</button>
        </div>
        <?php endif; ?>
    </section>

    <section id="toll" class="section">
        <div class="section-heading"><div><p class="eyebrow">TOLL PLAZA</p><h2>Toll Calculator</h2></div></div>
        <div class="two-col">
            <form method="post" class="panel">
                <input type="hidden" name="action" value="calculate_toll">
                <label>Entry point / starting plaza<input name="start" placeholder="e.g. Lahore" required></label>
                <label>Exit point / destination plaza<input name="end" placeholder="e.g. Islamabad" required></label>
                <label>Vehicle type<select name="toll_vehicle"><option>Motorcycle</option><option selected>Car</option><option>Van</option><option>Bus</option><option>Truck</option><option>Heavy Truck</option></select></label>
                <label>Distance (km)<input type="number" name="distance" min="1" step="0.1" placeholder="e.g. 250" required></label>
                <button type="submit">Calculate estimated toll</button>
            </form>
            <div class="panel pale">
                <h3>Demo toll rates</h3>
                <p class="muted small">Formula: Distance × rate per km. Rates are fictional sample values for this student project.</p>
                <table><tr><th>Vehicle</th><th>Rate / km</th></tr>
                <tr><td>Motorcycle</td><td>Rs. 2</td></tr><tr><td>Car</td><td>Rs. 4</td></tr>
                <tr><td>Van</td><td>Rs. 6</td></tr><tr><td>Bus</td><td>Rs. 9</td></tr>
                <tr><td>Truck</td><td>Rs. 12</td></tr><tr><td>Heavy Truck</td><td>Rs. 15</td></tr></table>
            </div>
        </div>
    </section>

    <section id="vip" class="section">
        <div class="section-heading"><div><p class="eyebrow">TRAFFIC FLOW</p><h2>VIP Protocol & Lane Plan</h2></div></div>
        <div class="two-col">
            <form method="post" class="panel">
                <input type="hidden" name="action" value="vip_protocol">
                <label>VIP vehicle registration<input name="vip_plate" placeholder="e.g. VIP-001" required></label>
                <label>Protocol type<select name="vip_type"><option>VIP</option><option>Emergency convoy</option><option>Official protocol</option></select></label>
                <button type="submit">Set lane instruction</button>
            </form>
            <div class="panel lane-panel">
                <h3>Illustrative lane arrangement</h3>
                <div class="road">
                    <div class="lane vip-lane"><b>Far-left lane</b><span>VIP / protocol vehicles</span></div>
                    <div class="lane"><b>Middle lane</b><span>Normal traffic</span></div>
                    <div class="lane fast-lane"><b>Fast lane</b><span>Keep clear for approved movement</span></div>
                </div>
                <p class="small muted">This is a classroom workflow illustration. Actual lane instructions must follow official traffic authority directions.</p>
            </div>
        </div>
    </section>

    <section id="records" class="section">
        <div class="section-heading"><div><p class="eyebrow">SYSTEM ACTIVITY</p><h2>Recent Records</h2></div></div>
        <div class="panel">
            <h3>Vehicle checks</h3>
            <?php if (!$checks): ?><p class="muted">No vehicle checks yet.</p><?php else: ?>
            <div class="table-scroll"><table><tr><th>Plate</th><th>Type</th><th>Weight</th><th>Demo limit</th><th>Status</th><th>Date</th></tr>
            <?php foreach (array_slice($checks, 0, 8) as $r): ?><tr><td><?= h($r['plate']) ?></td><td><?= h($r['type']) ?></td><td><?= h($r['weight']) ?> kg</td><td><?= $r['limit'] ? h($r['limit']).' kg' : 'No rule' ?></td><td><span class="status <?= $r['status'] === 'Allowed' ? 'ok' : 'no' ?>"><?= h($r['status']) ?></span></td><td><?= h($r['date']) ?></td></tr><?php endforeach; ?>
            </table></div><?php endif; ?>
        </div>
        <div class="panel">
            <h3>Recent e-challans</h3>
            <?php if (!$challans): ?><p class="muted">No challans created yet.</p><?php else: ?>
            <div class="table-scroll"><table><tr><th>Challan ID</th><th>Plate</th><th>Owner</th><th>Reason</th><th>Fine</th><th>Date</th></tr>
            <?php foreach (array_slice($challans, 0, 8) as $c): ?><tr><td><?= h($c['id']) ?></td><td><?= h($c['plate']) ?></td><td><?= h($c['owner']) ?></td><td><?= h($c['reason']) ?></td><td>Rs. <?= number_format((int)$c['fine']) ?></td><td><?= h($c['date']) ?></td></tr><?php endforeach; ?>
            </table></div><?php endif; ?>
        </div>
        <div class="panel">
            <h3>Recent toll calculations</h3>
            <?php if (!$trips): ?><p class="muted">No toll calculations yet.</p><?php else: ?>
            <div class="table-scroll"><table><tr><th>Entry</th><th>Exit</th><th>Vehicle</th><th>Distance</th><th>Estimated toll</th><th>Date</th></tr>
            <?php foreach (array_slice($trips, 0, 8) as $t): ?><tr><td><?= h($t['start']) ?></td><td><?= h($t['end']) ?></td><td><?= h($t['vehicle']) ?></td><td><?= h($t['distance']) ?> km</td><td>Rs. <?= number_format((int)$t['amount']) ?></td><td><?= h($t['date']) ?></td></tr><?php endforeach; ?>
            </table></div><?php endif; ?>
        </div>
    </section>
    <footer>Motorway Management System · Educational demo project · Not an official motorway service</footer>
</div>
</body>
</html>
