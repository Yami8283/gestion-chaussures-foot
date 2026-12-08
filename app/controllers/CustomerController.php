<?php

class CustomerController
{
    public function index()
    {
        $customers = Customer::all();
        Flight::render('clients/list', ['customers' => $customers]);
    }

    public function show($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::halt(404, '<h1>404 - Client introuvable</h1><p><a href="/">Retour a la liste</a></p>');
        }

        Flight::render('clients/show', ['customer' => $customer]);
    }

    public function createForm()
    {
        Flight::render('clients/form', ['customer' => null, 'data' => null, 'errors' => []]);
    }

    public function create()
    {
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            Flight::render('clients/form', ['customer' => null, 'data' => $_POST, 'errors' => $errors]);
            return;
        }

        Customer::create($_POST);
        Flight::redirect('/');
    }

    public function editForm($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::halt(404, '<h1>404 - Client introuvable</h1><p><a href="/">Retour a la liste</a></p>');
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
        Flight::redirect('/clients/' . $id);
    }

    public function deleteForm($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::halt(404, '<h1>404 - Client introuvable</h1><p><a href="/">Retour a la liste</a></p>');
        }

        Flight::render('clients/delete', ['customer' => $customer]);
    }

    public function delete($id)
    {
        Customer::softDelete($id);
        Flight::redirect('/');
    }

    private function validate($data)
    {
        $errors = [];

        if (trim($data['first_name']) === '') {
            $errors[] = 'Le prenom est obligatoire.';
        }
        if (trim($data['last_name']) === '') {
            $errors[] = 'Le nom est obligatoire.';
        }
        if (trim($data['email']) !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'L\'email n\'est pas valide.';
        }

        return $errors;
    }

        public function hardDeleteForm($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            Flight::halt(404, '<h1>404 - Client introuvable</h1><p><a href="/">Retour a la liste</a></p>');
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
            Flight::halt(409, '<h1>409 - Suppression impossible</h1><p>Ce client a des commandes liees. Supprimez ou reassignez-les d\'abord.</p><p><a href="/clients/' . $id . '">Retour</a></p>');
        }

        Customer::hardDelete($id);
        Flight::redirect('/');
    }
}