<?php

class CustomerController
{
    public function index()
    {
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $dir = isset($_GET['dir']) ? $_GET['dir'] : 'asc';
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;

        $total = Customer::countSearch($q);
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $customers = Customer::search($q, $sort, $dir, $page, $perPage);

        Flight::render('clients/list', [
            'customers' => $customers,
            'q' => $q,
            'sort' => $sort,
            'dir' => $dir,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function show($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::render('error', ['code' => 404, 'title' => 'Client introuvable', 'message' => 'Ce client n\'existe pas ou a ete supprime.', 'backUrl' => '/']);
            exit;
        }

        Flight::render('clients/show', ['customer' => $customer]);
    }

    public function createForm()
    {
        Flight::render('clients/form', ['customer' => null, 'data' => null, 'errors' => []]);
    }

    public function create()
    {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    Flight::render('error', ['code' => 403, 'title' => 'Requete invalide', 'message' => 'Le jeton de securite est invalide ou a deja ete utilise.', 'backUrl' => '/']);
    exit;
}
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            Flight::render('clients/form', ['customer' => null, 'data' => $_POST, 'errors' => $errors]);
            return;
        }

        Customer::create($_POST);
        setFlash('Client cree avec succes.');
        Flight::redirect('/');
    }

    public function editForm($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::render('error', ['code' => 404, 'title' => 'Client introuvable', 'message' => 'Ce client n\'existe pas ou a ete supprime.', 'backUrl' => '/']);
            exit;
        }

        Flight::render('clients/form', ['customer' => $customer, 'data' => null, 'errors' => []]);
    }

    public function edit($id)
    {
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            $data = $_POST;
            $data['id'] = $id;
            Flight::render('clients/form', ['customer' => $data, 'data' => $data, 'errors' => $errors]);
            return;
        }

        Customer::update($id, $_POST);
        setFlash('Client modifie avec succes.');
        Flight::redirect('/clients/' . $id);
    }

    public function deleteForm($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::render('error', ['code' => 404, 'title' => 'Client introuvable', 'message' => 'Ce client n\'existe pas ou a ete supprime.', 'backUrl' => '/']);
            exit;
        }

        Flight::render('clients/delete', ['customer' => $customer]);
    }

    public function delete($id)
    {
        Customer::softDelete($id);
        setFlash('Client supprime.');
        AuditLog::log('customer_soft_delete', 'customer', $id);
        Flight::redirect('/');
    }

    private function validate($data)
    {
        $errors = [];

        if (trim($data['first_name']) === '') {
            $errors['first_name'] = 'Le prenom est obligatoire.';
        }
        if (trim($data['last_name']) === '') {
            $errors['last_name'] = 'Le nom est obligatoire.';
        }
        if (trim($data['email']) !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'email n\'est pas valide.';
        }

        return $errors;
    }

    public function hardDeleteForm($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::render('error', ['code' => 404, 'title' => 'Client introuvable', 'message' => 'Ce client n\'existe pas ou a ete supprime.', 'backUrl' => '/']);
            exit;
        }

        Flight::render('clients/hard_delete', ['customer' => $customer]);
    }

    public function hardDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE customer_id = ?');
        $stmt->execute([$id]);
        $orderCount = $stmt->fetchColumn();

        if ($orderCount > 0) {
            Flight::render('error', ['code' => 409, 'title' => 'Suppression impossible', 'message' => 'Ce client a des commandes liees. Supprimez ou reassignez-les d\'abord.', 'backUrl' => '/clients/' . $id]);
            exit;
        }

        Customer::hardDelete($id);
        setFlash('Client supprime definitivement.');
        AuditLog::log('customer_hard_delete', 'customer', $id);
        Flight::redirect('/');
    }
}