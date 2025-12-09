<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$userId = $_SESSION['user_id'];
$errors = [];

// fetch categories for dropdown
$stmt = $pdo->prepare('SELECT id,name FROM categories WHERE user_id = ? ORDER BY name ASC');
$stmt->execute([$userId]);
$cats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// handle post actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  if ($action === 'create' || $action === 'update') {
    $title = trim($_POST['title'] ?? '');
    $amount = $_POST['amount'] ?? '';
    $expense_date = $_POST['expense_date'] ?? '';
    $category_id = (int)($_POST['category_id'] ?? 0);
    $note = trim($_POST['note'] ?? '');

    if ($title === '') $errors[] = 'Title required.';
    if (!is_numeric($amount) || $amount <= 0) $errors[] = 'Valid amount required.';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expense_date)) $errors[] = 'Date required (YYYY-MM-DD).';
    if ($category_id <= 0) $errors[] = 'Select category.';

    if (empty($errors)) {
      if ($action === 'create') {
        $stmt = $pdo->prepare('INSERT INTO expenses (user_id, category_id, title, amount, expense_date, note) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$userId, $category_id, $title, $amount, $expense_date, $note]);
        header('Location: /expenses/index.php');
        exit;
      } else {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE expenses SET category_id=?, title=?, amount=?, expense_date=?, note=? WHERE id=? AND user_id=?');
        $stmt->execute([$category_id, $title, $amount, $expense_date, $note, $id, $userId]);
        header('Location: /expenses/index.php');
        exit;
      }
    }
  } elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM expenses WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    header('Location: /expenses/index.php');
    exit;
  }
}

// filters via GET
$where = 'WHERE e.user_id = ?';
$params = [$userId];
if (!empty($_GET['category']) && is_numeric($_GET['category'])) {
  $where .= ' AND e.category_id = ?';
  $params[] = (int)$_GET['category'];
}
if (!empty($_GET['date_from'])) {
  $where .= ' AND e.expense_date >= ?';
  $params[] = $_GET['date_from'];
}
if (!empty($_GET['date_to'])) {
  $where .= ' AND e.expense_date <= ?';
  $params[] = $_GET['date_to'];
}
$sql = 'SELECT e.*, c.name as category_name FROM expenses e LEFT JOIN categories c ON e.category_id = c.id ' . $where . ' ORDER BY e.expense_date DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// edit record if requested
$edit = null;
if (!empty($_GET['edit']) && is_numeric($_GET['edit'])) {
  $stmt = $pdo->prepare('SELECT * FROM expenses WHERE id = ? AND user_id = ?');
  $stmt->execute([(int)$_GET['edit'], $userId]);
  $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="page-wrapper">
  <div class="page-container">
    <div class="row">
      <div class="col-md-5">
        <div class="card p-3 card-shadow">
          <h5><?= $edit ? 'Edit Expense' : 'Add Expense' ?></h5>
          <?php if ($errors): ?><div class="alert alert-danger"><?= s(implode('<br>', $errors)) ?></div><?php endif; ?>
          <form method="post">
            <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
            <div class="mb-2"><input class="form-control" name="title" placeholder="Title" value="<?= s($edit['title'] ?? '') ?>"></div>
            <div class="mb-2"><input class="form-control" name="amount" type="number" step="0.01" placeholder="Amount" value="<?= s($edit['amount'] ?? '') ?>"></div>
            <div class="mb-2"><input class="form-control" name="expense_date" type="date" value="<?= s($edit['expense_date'] ?? date('Y-m-d')) ?>"></div>
            <div class="mb-2">
              <select name="category_id" class="form-select">
                <option value="">-- Choose category --</option>
                <?php foreach ($cats as $c): ?>
                  <option value="<?= $c['id'] ?>" <?= (isset($edit['category_id']) && $edit['category_id'] == $c['id']) ? 'selected' : '' ?>><?= s($c['name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-2"><input class="form-control" name="note" placeholder="Note" value="<?= s($edit['note'] ?? '') ?>"></div>
            <button class="btn btn-primary w-100"><?= $edit ? 'Update' : 'Add' ?></button>
            <?php if ($edit): ?><a href="/expenses/index.php" class="btn btn-secondary w-100 mt-2">Cancel</a><?php endif; ?>
          </form>
        </div>
      </div>

      <div class="col-md-7">
        <div class="card p-3 card-shadow">
          <h5>Filter</h5>
          <form method="get" class="row g-2 mb-3">
            <div class="col"><select name="category" class="form-select">
                <option value=''>All</option><?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'selected' : '' ?>><?= s($c['name']) ?></option><?php endforeach; ?>
              </select></div>
            <div class="col"><input type="date" name="date_from" class="form-control" value="<?= s($_GET['date_from'] ?? '') ?>"></div>
            <div class="col"><input type="date" name="date_to" class="form-control" value="<?= s($_GET['date_to'] ?? '') ?>"></div>
            <div class="col-auto"><button class="btn btn-outline-primary">Filter</button></div>
            <div class="col-auto"><a href="/expenses/index.php" class="btn btn-outline-secondary">Reset</a></div>
          </form>

          <h5>Expenses</h5>
          <table class="table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($expenses as $e): ?>
                <tr>
                  <td><?= s($e['expense_date']) ?></td>
                  <td><?= s($e['title']) ?></td>
                  <td><?= s($e['category_name'] ?? '—') ?></td>
                  <td>₱<?= number_format($e['amount'], 2) ?></td>
                  <td>
                    <a href="/expenses/index.php?edit=<?= $e['id'] ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form method="post" style="display:inline" onsubmit="return confirm('Delete?')">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $e['id'] ?>">
                      <button class="btn btn-sm btn-outline-danger">Delete</button>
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
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>