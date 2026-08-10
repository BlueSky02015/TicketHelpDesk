<?php
require_once __DIR__ . '/controllers/TicketController.php';

$controller = new TicketController();
$data = $controller->index();

$pageTitle = 'Ticket List';

function statusBadgeClass(string $status): string
{
  return match ($status) {
    'Open' => 'badge-open',
    'In Progress' => 'badge-progress',
    'Closed' => 'badge-closed',
    default => '',
  };
}

function buildQuery(array $overrides = []): string
{
  $params = array_merge($_GET, $overrides);
  $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
  return http_build_query($params);
}

function sortUrl(string $column, string $currentSort, string $currentDirection): string
{
  if ($currentSort === $column) {
    $newDirection = $currentDirection === 'ASC' ? 'DESC' : 'ASC';
  } else {
    $newDirection = 'ASC';
  }

  return '?' . buildQuery([
    'sort' => $column,
    'direction' => $newDirection,
    'page' => 1
  ]);
}

function sortIcon(string $column, string $currentSort, string $currentDirection): string
{
  if ($currentSort !== $column) {
    return '↕';
  }
  return $currentDirection === 'ASC' ? '↑' : '↓';
}
require __DIR__ . '/partials/header.php';
?>

<?php if (isset($_GET['deleted'])): ?>
  <div class="alert alert-success">Ticket berhasil dihapus.</div>
<?php endif; ?>
<?php if (isset($_GET['created'])): ?>
  <div class="alert alert-success">Ticket baru berhasil dibuat.</div>
<?php endif; ?>
<?php if (isset($_GET['updated'])): ?>
  <div class="alert alert-success">Ticket berhasil diperbarui.</div>
<?php endif; ?>

<div class="page-header">
  <div>
    <h1>Daftar Ticket</h1>
    <p>Kelola semua ticket helpdesk yang masuk dari karyawan.</p>
  </div>
  <a href="create.php" class="btn btn-primary">+ Buat Ticket</a>
</div>

<div class="card">
  <div class="toolbar">
    <form method="GET" action="index.php">
      <input
        type="text"
        name="search"
        class="input"
        placeholder="Cari berdasarkan subject..."
        value="<?= htmlspecialchars($data['search']) ?>"
        >
      <select name="status" class="select">
        <option value="">Semua Status</option>
        <?php foreach (Ticket::STATUSES as $status): ?>
          <option value="<?= $status ?>" <?= $data['statusFilter'] === $status ? 'selected' : '' ?>>
            <?= $status ?>
          </option>
        <?php endforeach; ?>
      </select>
      <input type="hidden" name="sort" value="<?= htmlspecialchars($data['sortColumn']) ?>">
      <input type="hidden" name="direction" value="<?= htmlspecialchars($data['sortDirection']) ?>">
      <button type="submit" class="btn btn-secondary">Terapkan</button>
      <?php if ($data['search'] !== '' || $data['statusFilter'] !== ''): ?>
        <a href="index.php" class="btn btn-secondary">Reset</a>
      <?php endif; ?>
    </form>
  </div>

  <div class="summary-bar">
    <span class="total-badge">Total Ticket: <?= $data['total'] ?></span>
  </div>

  <div class="table-wrapper">
     <table>
      <thead>
        <tr>
          <th>
            <a href="<?= sortUrl('id', $data['sortColumn'], $data['sortDirection']) ?>" class="sort-link">
              Ticket ID <span class="sort-icon"><?= sortIcon('id', $data['sortColumn'], $data['sortDirection']) ?></span>
            </a>
          </th>
          <th>
            <a href="<?= sortUrl('subject', $data['sortColumn'], $data['sortDirection']) ?>" class="sort-link">
              Subject <span class="sort-icon"><?= sortIcon('subject', $data['sortColumn'], $data['sortDirection']) ?></span>
            </a>
          </th>
          <th>
            <a href="<?= sortUrl('category', $data['sortColumn'], $data['sortDirection']) ?>" class="sort-link">
              Category <span class="sort-icon"><?= sortIcon('category', $data['sortColumn'], $data['sortDirection']) ?></span>
            </a>
          </th>
          <th>
            <a href="<?= sortUrl('status', $data['sortColumn'], $data['sortDirection']) ?>" class="sort-link">
              Status <span class="sort-icon"><?= sortIcon('status', $data['sortColumn'], $data['sortDirection']) ?></span>
            </a>
          </th>
          <th>
            <a href="<?= sortUrl('created_at', $data['sortColumn'], $data['sortDirection']) ?>" class="sort-link">
              Created Date <span class="sort-icon"><?= sortIcon('created_at', $data['sortColumn'], $data['sortDirection']) ?></span>
            </a>
          </th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($data['tickets'])): ?>
          <tr>
            <td colspan="6">
              <div class="empty-state">Tidak ada ticket ditemukan.</div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($data['tickets'] as $ticket): ?>
            <tr>
              <td>#<?= str_pad((string)$ticket['id'], 4, '0', STR_PAD_LEFT) ?></td>
              <td><?= htmlspecialchars($ticket['subject']) ?></td>
              <td><?= htmlspecialchars($ticket['category']) ?></td>
              <td>
                <span class="badge <?= statusBadgeClass($ticket['status']) ?>">
                  <?= htmlspecialchars($ticket['status']) ?>
                </span>
              </td>
              <td><?= date('d M Y, H:i', strtotime($ticket['created_at'])) ?></td>
              <td>
                <div class="actions">
                  <a href="edit.php?id=<?= $ticket['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                  <form
                    class="delete-form"
                    method="POST"
                    action="delete.php"
                    data-subject="<?= htmlspecialchars($ticket['subject'], ENT_QUOTES) ?>"
                  >
                    <input type="hidden" name="id" value="<?= $ticket['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($data['totalPages'] > 1): ?>
    <div class="pagination">
      <?php if ($data['currentPage'] > 1): ?>
        <a href="?<?= buildQuery(['page' => $data['currentPage'] - 1]) ?>">&laquo; Prev</a>
      <?php endif; ?>

      <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
        <?php if ($i === $data['currentPage']): ?>
          <span class="active"><?= $i ?></span>
        <?php else: ?>
          <a href="?<?= buildQuery(['page' => $i]) ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>

      <?php if ($data['currentPage'] < $data['totalPages']): ?>
        <a href="?<?= buildQuery(['page' => $data['currentPage'] + 1]) ?>">Next &raquo;</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>