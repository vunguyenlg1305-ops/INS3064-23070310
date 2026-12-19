<?php
// ============================================================================
// Contact Manager (OOP MVC) — ContactController
// INS3064 · Homework 11 · Nguyen Long Vu (23070310)
// ============================================================================

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private const GROUPS = ['General', 'Family', 'Friends', 'Work', 'Other'];

    private ContactModel $model;

    public function __construct()
    {
        $this->model = new ContactModel();
    }

    public function index(): void
    {
        $search = trim((string) (filter_input(INPUT_GET, 'q', FILTER_UNSAFE_RAW) ?? ''));
        $sort   = (string) (filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'name');
        $dir    = strtolower((string) (filter_input(INPUT_GET, 'dir', FILTER_UNSAFE_RAW) ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';

        $contacts      = $this->model->getAll($search, $sort, $dir);
        $totalContacts = $this->model->countAll();

        $this->render('contacts/index', [
            'pageTitle'     => 'Contact Manager',
            'pageSubtitle'  => 'OOP & MVC Edition · INS3064 Homework 11',
            'contacts'      => $contacts,
            'totalContacts' => $totalContacts,
            'search'        => $search,
            'sort'          => $sort,
            'dir'           => $dir,
        ]);
    }

    public function create(): void
    {
        $this->render('contacts/create', [
            'pageTitle'    => 'Add New Contact',
            'pageSubtitle' => 'Create a new contact via ContactController::store()',
            'groups'       => self::GROUPS,
            'errors'       => [],
            'form'         => [
                'name'       => '',
                'email'      => '',
                'phone'      => '',
                'group_name' => 'General',
                'notes'      => '',
            ],
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?route=/create');
        }

        [$data, $errors] = $this->validateInput($_POST, null);

        if (!empty($errors)) {
            $this->render('contacts/create', [
                'pageTitle'    => 'Add New Contact',
                'pageSubtitle' => 'Create a new contact via ContactController::store()',
                'groups'       => self::GROUPS,
                'errors'       => $errors,
                'form'         => $data,
            ]);
            return;
        }

        $this->model->create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] !== '' ? $data['phone'] : null,
            'group_name' => $data['group_name'],
            'notes'      => $data['notes'] !== '' ? $data['notes'] : null,
        ]);

        $this->setFlash('success', 'Contact added successfully!');
        $this->redirect('index.php?route=/');
    }

    public function edit(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $contact = ($id && $id > 0) ? $this->model->findById($id) : null;

        if ($contact === null) {
            $this->render('contacts/edit', [
                'pageTitle'    => 'Edit Contact',
                'pageSubtitle' => 'Update contact details',
                'contact'      => null,
                'groups'       => self::GROUPS,
                'errors'       => [],
                'form'         => [],
            ]);
            return;
        }

        $this->render('contacts/edit', [
            'pageTitle'    => 'Edit Contact',
            'pageSubtitle' => 'Update contact details via ContactController::update()',
            'contact'      => $contact,
            'groups'       => self::GROUPS,
            'errors'       => [],
            'form'         => [
                'id'         => (string) $contact['id'],
                'name'       => (string) $contact['name'],
                'email'      => (string) ($contact['email'] ?? ''),
                'phone'      => (string) ($contact['phone'] ?? ''),
                'group_name' => (string) ($contact['group_name'] ?? 'General'),
                'notes'      => (string) ($contact['notes'] ?? ''),
            ],
        ]);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php?route=/');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $contact = ($id && $id > 0) ? $this->model->findById($id) : null;

        if ($contact === null) {
            $this->setFlash('error', 'Contact not found.');
            $this->redirect('index.php?route=/');
        }

        [$data, $errors] = $this->validateInput($_POST, $id);
        $data['id'] = (string) $id;

        if (!empty($errors)) {
            $this->render('contacts/edit', [
                'pageTitle'    => 'Edit Contact',
                'pageSubtitle' => 'Update contact details via ContactController::update()',
                'contact'      => $contact,
                'groups'       => self::GROUPS,
                'errors'       => $errors,
                'form'         => $data,
            ]);
            return;
        }

        $this->model->update($id, [
            'name'       => $data['name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] !== '' ? $data['phone'] : null,
            'group_name' => $data['group_name'],
            'notes'      => $data['notes'] !== '' ? $data['notes'] : null,
        ]);

        $this->setFlash('success', 'Contact updated successfully!');
        $this->redirect('index.php?route=/');
    }

    public function delete(): void
    {
        $id = $_SERVER['REQUEST_METHOD'] === 'POST'
            ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)
            : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        $contact = ($id && $id > 0) ? $this->model->findById($id) : null;

        if ($contact === null) {
            $this->setFlash('error', 'Contact not found.');
            $this->redirect('index.php?route=/');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->delete($id);
            $this->setFlash('success', 'Contact "' . $contact['name'] . '" deleted successfully.');
            $this->redirect('index.php?route=/');
        }

        $this->render('contacts/delete', [
            'pageTitle'    => 'Delete Contact',
            'pageSubtitle' => 'Confirm permanent deletion',
            'contact'      => $contact,
        ]);
    }

    /**
     * @param array<string, mixed> $post
     * @return array{0: array<string, string>, 1: array<int, string>}
     */
    private function validateInput(array $post, ?int $excludeId): array
    {
        $name      = trim((string) ($post['name'] ?? ''));
        $email     = trim((string) ($post['email'] ?? ''));
        $phone     = trim((string) ($post['phone'] ?? ''));
        $groupName = trim((string) ($post['group_name'] ?? 'General'));
        $notes     = trim((string) ($post['notes'] ?? ''));
        $errors    = [];

        if ($name === '') {
            $errors[] = 'Name is required.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Name must be 100 characters or fewer.';
        }

        if ($email === '') {
            $errors[] = 'Email is required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } elseif ($this->model->emailExists($email, $excludeId)) {
            $errors[] = 'That email address is already in use by another contact.';
        }

        if (!in_array($groupName, self::GROUPS, true)) {
            $groupName = 'General';
        }

        return [
            [
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'group_name' => $groupName,
                'notes'      => $notes,
            ],
            $errors,
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    private function render(string $viewName, array $data = []): void
    {
        $flash = $this->getFlash();
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../views/' . $viewName . '.php';
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        require __DIR__ . '/../views/layout.php';
    }

    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * @return array{type: string, message: string}|null
     */
    private function getFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    private function redirect(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }
}
