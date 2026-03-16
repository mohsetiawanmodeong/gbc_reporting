<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - '. $menu : "Welcome"; ?></title>
    <link href="<?= BASE_URL ?>/assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/select2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <?php if($menu == "Admin"):?>
<style>
    :root{
      --bg: #0f172a;       /* slate-900 */
      --panel: #111827;    /* gray-900 */
      --accent: #22c55e;   /* green-500 */
      --accent-2: #16a34a; /* green-600 */
      --food: #ef4444;     /* red-500 */
      --text: #e5e7eb;     /* gray-200 */
      --muted: #9ca3af;    /* gray-400 */
      --grid: #1f2937;     /* gray-800 */
      --head: #38bdf8;     /* sky-400 */
    }

    * { box-sizing: border-box; }
    body {
      margin: 0; min-height: 100vh;
      display: grid; place-items: center;
      background: radial-gradient(1200px 600px at 20% 10%, #0b1224 0%, var(--bg) 40%, #090e1d 100%);
      color: var(--text); font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
    }

    .container {
      width: 80%; max-width: 400px; padding: 16px;
    }

    header {
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
      margin-bottom: 12px;
    }
    h1 {
      font-size: 1.25rem; margin: 0; font-weight: 700; letter-spacing: 0.3px;
    }
    .scores {
      display: flex; gap: 12px; align-items: baseline;
      font-variant-numeric: tabular-nums;
    }
    .scores span { color: var(--muted); }
    .badge {
      background: #0b1a2f; border: 1px solid #0e2344; color: #7dd3fc;
      padding: 4px 8px; border-radius: 999px; font-size: 0.75rem;
    }

    .panel {
      background: linear-gradient(180deg, #0d1427 0%, var(--panel) 100%);
      border: 1px solid #0b1a2f; border-radius: 16px; padding: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.35), inset 0 1px 0 rgba(255,255,255,0.03);
    }

    canvas {
      display: block; width: 100%; height: auto;
      border-radius: 12px; background: #0b1224; border: 1px solid #0e2344;
      image-rendering: pixelated;
    }

    .controls {
      margin-top: 12px; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;
    }
    button {
      padding: 10px 12px; border-radius: 10px; border: 1px solid #103054;
      background: linear-gradient(180deg, #0a1a2e 0%, #0e233f 100%);
      color: #cfe7ff; font-weight: 600; cursor: pointer;
      transition: transform .06s ease, filter .2s ease;
    }
    button:hover { filter: brightness(1.1); }
    button:active { transform: scale(0.98); }

    .dpad {
      margin-top: 10px;
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 6px;
      width: 70%;
      margin-inline: auto;
    }
    .dpad .empty { visibility: hidden; }

    .footer {
      margin-top: 10px; text-align: center; color: var(--muted); font-size: 0.85rem;
    }
  </style>


    <?php endif;?>
    <link rel="shortcut icon" href="#">
</head>
<body class="bg-white">
    <div class="d-flex" id="wrapper">
         <?php if($menu != "Admin"):?>

        <?php  
            if($menu != "Login"){
                require_once '../app/views/Templates/navbar.php';
            }
        endif; ?>

        <div class="container-fluid">
            <?php require_once '../app/views/' . $viewPath . '.php'; ?>
        </div>
    </div>
</div>

    <script src="<?= BASE_URL ?>/assets/js/jquery-3.6.0.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/jquery.dataTables.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/all.min.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/chart.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/select2.min.js"></script>
    <?php if($menu != "Login"): ?>
        <script src="<?= BASE_URL ?>/assets/js/scripts.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Dashboard"): ?>
        <script src="<?= BASE_URL ?>/assets/js/myChart.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Departments"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/departments.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Locations"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/locations.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Machines"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/machines.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Employees"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/employees.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Add Daily Onboard Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/add_daily_onboard.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Add Daily Haulage Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/add_daily_haulage.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Add Daily Offboard Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/add_daily_offboard.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Manpower Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/set_up_manpower.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Handover Onboard Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/handover.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Handover Haulage Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/handover3.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Handover Offboard Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/handover2.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Onboard Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/onboard.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Offboard Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/offboard.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Haulage Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/haulage.js"></script>
    <?php endif;  ?>
    <?php if($menu == "Equipment Status Reports"): ?>
        <script src="<?= BASE_URL ?>assets/js/custom/equipment_status.js"></script>
    <?php endif;  ?>

</body>
</html>