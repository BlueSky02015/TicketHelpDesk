<?php
require_once __DIR__ . '/../models/Ticket.php';

/**
 * TicketController
 * Menjembatani request (GET/POST) dengan model Ticket, termasuk validasi.
 */
class TicketController
{
    private Ticket $ticketModel;
    public const PER_PAGE = 5;

    public function __construct()
    {
        $this->ticketModel = new Ticket();
    }

    /**
     * Data untuk halaman index (list, search, filter, pagination).
     */
    public function index(): array
    {
        $search = trim($_GET['search'] ?? '');
        $statusFilter = trim($_GET['status'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $offset = ($page - 1) * self::PER_PAGE;

        $tickets = $this->ticketModel->getAll($search, $statusFilter, self::PER_PAGE, $offset);
        $total = $this->ticketModel->countAll($search, $statusFilter);
        $totalPages = (int)ceil($total / self::PER_PAGE);

        return [
            'tickets' => $tickets,
            'total' => $total,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ];
    }

    public function find(int $id): ?array
    {
        return $this->ticketModel->getById($id);
    }

    /**
     * @return array{success: bool, errors: array}
     */
    public function store(array $data): array
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->ticketModel->subject = $data['subject'];
        $this->ticketModel->category = $data['category'];
        $this->ticketModel->description = $data['description'];

        return ['success' => $this->ticketModel->create(), 'errors' => []];
    }

    /**
     * @return array{success: bool, errors: array}
     */
    public function updateTicket(array $data): array
    {
        $errors = $this->validate($data);
        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $this->ticketModel->id = (int)$data['id'];
        $this->ticketModel->subject = $data['subject'];
        $this->ticketModel->category = $data['category'];
        $this->ticketModel->description = $data['description'];
        $this->ticketModel->status = $data['status'];

        return ['success' => $this->ticketModel->update(), 'errors' => []];
    }

    public function destroy(int $id): bool
    {
        return $this->ticketModel->delete($id);
    }

    private function validate(array $data): array
    {
        $errors = [];

        if (empty(trim($data['subject'] ?? ''))) {
            $errors['subject'] = 'Subject wajib diisi.';
        }
        if (empty(trim($data['category'] ?? '')) || !in_array($data['category'], Ticket::CATEGORIES, true)) {
            $errors['category'] = 'Category wajib dipilih.';
        }
        if (empty(trim($data['description'] ?? ''))) {
            $errors['description'] = 'Description wajib diisi.';
        }
        if (isset($data['status']) && !in_array($data['status'], Ticket::STATUSES, true)) {
            $errors['status'] = 'Status tidak valid.';
        }

        return $errors;
    }
}
