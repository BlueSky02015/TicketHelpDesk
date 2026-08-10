<?php
require_once __DIR__ . '/controllers/TicketController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        $controller = new TicketController();
        $controller->destroy($id);
    }
}

header('Location: index.php?deleted=1');
exit;
