<?php
require_once __DIR__ . '/controllers/TicketController.php';

$controller = new TicketController();
$errors = [];
$old = ['subject' => '', 'category' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = [
        'subject' => trim($_POST['subject'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
    ];

    $result = $controller->store($old);

    if ($result['success']) {
        header('Location: index.php?created=1');
        exit;
    }
    $errors = $result['errors'];
}

$pageTitle = 'Buat Ticket';
require __DIR__ . '/partials/header.php';
?>

<a href="index.php" class="back-link">&larr; Kembali ke daftar ticket</a>

<div class="page-header">
  <div>
    <h1>Buat Ticket Baru</h1>
    <p>Status ticket baru otomatis diset ke <strong>Open</strong>.</p>
  </div>
</div>

<div class="card">
  <form method="POST" action="create.php">
    <div class="form-group">
      <label for="subject">Subject</label>
      <input
        type="text"
        id="subject"
        name="subject"
        class="form-control"
        value="<?= htmlspecialchars($old['subject']) ?>"
        placeholder="Contoh: Laptop tidak bisa menyala"
      >
      <?php if (isset($errors['subject'])): ?>
        <div class="error-text"><?= $errors['subject'] ?></div>
      <?php endif; ?>
    </div>

    <div class="form-group">
      <label for="category">Category</label>
      <select id="category" name="category" class="form-control">
        <option value="">-- Pilih Category --</option>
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
      <textarea
        id="description"
        name="description"
        class="form-control"
        placeholder="Jelaskan detail masalah yang dialami..."
      ><?= htmlspecialchars($old['description']) ?></textarea>
      <?php if (isset($errors['description'])): ?>
        <div class="error-text"><?= $errors['description'] ?></div>
      <?php endif; ?>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan Ticket</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
