<?php
require_once __DIR__ . '/includes/config.php';
require_login();
$userId = $_SESSION['user_id'];
// totals
$stmt = $pdo->prepare('SELECT IFNULL(SUM(amount),0) as total FROM expenses WHERE user_id = ?');
$stmt->execute([$userId]);
$total = $stmt->fetchColumn();
$stmt = $pdo->prepare('SELECT COUNT(*) FROM categories WHERE user_id = ?');
$stmt->execute([$userId]);
$catCount = $stmt->fetchColumn();

// monthly summary (last 6 months)
$stmt = $pdo->prepare("SELECT strftime('%Y-%m', expense_date) as ym, IFNULL(SUM(amount),0) as sum
    FROM expenses WHERE user_id = ? GROUP BY ym ORDER BY ym DESC LIMIT 6");
$stmt->execute([$userId]);
$monthly = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<div class="page-wrapper">
  <div class="page-container">
    <div class="container mt-4">
      <div class="row g-3">
        <div class="col-md-6">
          <div class="card p-3 card-shadow">
            <h5>Total Expenses</h5>
            <p class="fs-3">₱<?= number_format($total, 2) ?></p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card p-3 card-shadow">
            <h5>Total Categories</h5>
            <p class="fs-3"><?= s($catCount) ?></p>
          </div>
        </div>
      </div>

      <div class="card mt-3 card-shadow p-3">
        <h5>Recent monthly totals (up to 6 months)</h5>
        <table class="table">
          <thead>
            <tr>
              <th>Month</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($monthly as $m): ?>
              <tr>
                <td><?= s($m['ym']) ?></td>
                <td>₱<?= number_format($m['sum'], 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>