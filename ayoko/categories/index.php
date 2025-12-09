<?php
require_once __DIR__ . '/../includes/config.php';
require_login();
$userId = $_SESSION['user_id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';
  $name = trim($_POST['name'] ?? '');
  if ($action === 'create') {
    if ($name === '') $errors[] = 'Name required.';
    if (empty($errors)) {
      $stmt = $pdo->prepare('INSERT INTO categories (user_id, name) VALUES (?, ?)');
      $stmt->execute([$userId, $name]);
      header('Location: /categories/index.php');
      exit;
    }
  } elseif ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ? AND user_id = ?');
    $stmt->execute([$id, $userId]);
    header('Location: /categories/index.php');
    exit;
  } elseif ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    if ($name === '') $errors[] = 'Name required.';
    if (empty($errors)) {
      $stmt = $pdo->prepare('UPDATE categories SET name = ? WHERE id = ? AND user_id = ?');
      $stmt->execute([$name, $id, $userId]);
      header('Location: /categories/index.php');
      exit;
    }
  }
}

// fetch categories
$stmt = $pdo->prepare('SELECT * FROM categories WHERE user_id = ? ORDER BY name ASC');
$stmt->execute([$userId]);
$cats = $stmt->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="page-wrapper">
  <div class="page-container">
    <div class="row">
      <div class="col-md-4">
        <div class="card p-3 card-shadow">
          <h5 class="text-center">Add New Category</h5>
          <?php if ($errors): ?><div class="alert alert-danger"><?= s(implode('<br>', $errors)) ?></div><?php endif; ?>
          <form method="post">
            <input type="hidden" name="action" value="create">
            <div class="mb-2"><input class="form-control" name="name" placeholder="Category name"></div>
            <button class="btn btn-primary w-100 mt-2">Add Category</button>
          </form>
        </div>
      </div>
      <div class="col-md-8">
        <div class="card p-3 card-shadow">
          <h5>Your Categories</h5>
          <table class="table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cats as $c): ?>
                <tr>
                  <td><?= s($c['name']) ?></td>
                  <td>
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?= $c['id'] ?>">Edit</button>
                    <form method="post" style="display:inline" onsubmit="return confirm('Delete?')">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $c['id'] ?>">
                      <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>

                    <!-- Edit modal -->
                    <div class="modal fade" id="editModal<?= $c['id'] ?>" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form method="post">
                            <div class="modal-header">
                              <h5 class="modal-title">Edit Category</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="action" value="update">
                              <input type="hidden" name="id" value="<?= $c['id'] ?>">
                              <div class="mb-2"><input class="form-control" name="name" value="<?= s($c['name']) ?>"></div>
                            </div>
                            <div class="modal-footer">
                              <button class="btn btn-primary">Save</button>
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>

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