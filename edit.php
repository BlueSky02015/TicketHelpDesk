<?php
require_once __DIR__ . '/controllers/TicketController.php';

$controller = new TicketController();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$ticket = $controller->find($id);
if (!$ticket) {
    header('Location: index.php');
    exit;
}

$errors = [];
$old = $ticket;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'id' => $id,
        'subject' => trim($_POST['subject'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'status' => trim($_POST['status'] ?? ''),
    ];

    $result = $controller->updateTicket($old);

    if ($result['success']) {
        header('Location: index.php?updated=1');
        exit;
    }
    $errors = $result['errors'];
}

$pageTitle = 'Edit Ticket';
require __DIR__ . '/partials/header.php';
?>

<a href="index.php" class="back-link">&larr; Kembali ke daftar ticket</a>

<div class="page-header">
  <div>
    <h1>Edit Ticket #<?= str_pad((string)$id, 4, '0', STR_PAD_LEFT) ?></h1>
    <p>Perbarui informasi ticket di bawah ini.</p>
  </div>
</div>

<div class="card">
  <form method="POST" action="edit.php?id=<?= $id ?>">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="form-group">
      <label for="subject">Subject</label>
      <input
        type="text"
        id="subject"
        name="subject"
        class="form-control"
        value="<?= htmlspecialchars($old['subject']) ?>"
      >
      <?php if (isset($errors['subject'])): ?>
        <div class="error-text"><?= $errors['subject'] ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="category">Category</label>
      <select id="category" name="category" class="form-control">
        <?php foreach (Ticket::CATEGORIES as $cat): ?>
          <option value="<?= $cat ?>" <?= $old['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['category'])): ?>
        <div class="error-text"><?= $errors['category'] ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="description">Description</label>
      <textarea id="description" name="description" class="form-control"><?= htmlspecialchars($old['description']) ?></textarea>
      <?php if (isset($errors['description'])): ?>
        <div class="error-text"><?= $errors['description'] ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="status">Status</label>
      <select id="status" name="status" class="form-control">
        <?php foreach (Ticket::STATUSES as $status): ?>
          <option value="<?= $status ?>" <?= $old['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['status'])): ?>
        <div class="error-text"><?= $errors['status'] ?></div>
      <?php endif; ?>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Update Ticket</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
