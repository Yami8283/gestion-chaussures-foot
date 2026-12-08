<?php

class OrderController
{
            public function index()
    {
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $dir = isset($_GET['dir']) ? $_GET['dir'] : 'asc';
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;

        $total = Order::countSearch($q, $status);
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $orders = Order::search($q, $status, $sort, $dir, $page, $perPage);

        Flight::render('orders/list', [
            'orders' => $orders,
            'q' => $q,
            'status' => $status,
            'sort' => $sort,
            'dir' => $dir,
            'page' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
        ]);
    }

    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            Flight::halt(404, '<h1>404 - Commande introuvable</h1><p><a href="/orders">Retour a la liste</a></p>');
        }

        $lines = Order::lines($id);
        Flight::render('orders/show', ['order' => $order, 'lines' => $lines]);
    }

        public function createForm()
    {
        $customers = Customer::all();
        $products = Product::all();
        Flight::render('orders/form', ['customers' => $customers, 'products' => $products, 'errors' => [], 'data' => null]);
    }

    public function create()
    {
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            $customers = Customer::all();
            $products = Product::all();
            Flight::render('orders/form', ['customers' => $customers, 'products' => $products, 'errors' => $errors, 'data' => $_POST]);
            return;
        }

        $user = currentUser();

        $lines = [];
        foreach ($_POST['product_id'] as $index => $productId) {
            $quantity = (int) $_POST['quantity'][$index];
            if ($productId === '' || $quantity <= 0) {
                continue;
            }
            $product = Product::find($productId);
            if (!$product) {
                continue;
            }
            $lines[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'unit_price' => $product['price'],
            ];
        }

        $orderId = Order::create($_POST['customer_id'], $user['id'], $lines);
        setFlash('Commande creee avec succes.');
        Flight::redirect('/orders/' . $orderId);
    }

    private function validate($data)
    {
        $errors = [];

        if (!isset($data['customer_id']) || $data['customer_id'] === '') {
            $errors[] = 'Le client est obligatoire.';
        }
        if (!isset($data['product_id']) || count($data['product_id']) === 0) {
            $errors[] = 'Ajoutez au moins une ligne.';
        }

        $hasLine = false;
        if (isset($data['product_id'])) {
            foreach ($data['product_id'] as $index => $productId) {
                $quantity = isset($data['quantity'][$index]) ? (int) $data['quantity'][$index] : 0;
                if ($productId !== '' && $quantity > 0) {
                    $hasLine = true;
                }
            }
        }
        if (!$hasLine) {
            $errors[] = 'Ajoutez au moins une ligne valide (produit + quantite).';
        }

        return $errors;
    }

        public function statusForm($id)
    {
        $order = Order::find($id);

        if (!$order) {
            Flight::halt(404, '<h1>404 - Commande introuvable</h1><p><a href="/orders">Retour a la liste</a></p>');
        }

        $user = currentUser();
        $isOwner = Order::belongsToUser($id, $user['id']);
        $isManager = ($user['role'] === 'gestionnaire' || $user['role'] === 'administrateur');

        if (!$isOwner && !$isManager) {
            Flight::halt(403, '<h1>403 - Acces refuse</h1><p><a href="/orders">Retour</a></p>');
        }

        Flight::render('orders/status', ['order' => $order, 'isManager' => $isManager]);
    }

    public function updateStatus($id)
    {
        $order = Order::find($id);

        if (!$order) {
            Flight::halt(404, '<h1>404 - Commande introuvable</h1><p><a href="/orders">Retour a la liste</a></p>');
        }

        $user = currentUser();
        $isOwner = Order::belongsToUser($id, $user['id']);
        $isManager = ($user['role'] === 'gestionnaire' || $user['role'] === 'administrateur');

        if (!$isOwner && !$isManager) {
            Flight::halt(403, '<h1>403 - Acces refuse</h1><p><a href="/orders">Retour</a></p>');
        }

        $allowed = ['draft', 'validated', 'delivered', 'cancelled'];
        if (!in_array($_POST['status'], $allowed)) {
            Flight::halt(400, '<h1>400 - Statut invalide</h1><p><a href="/orders">Retour</a></p>');
        }

        if ($_POST['status'] === 'cancelled' && !$isManager) {
            Flight::halt(403, '<h1>403 - Seul un gestionnaire peut annuler une commande</h1><p><a href="/orders">Retour</a></p>');
        }

        Order::updateStatus($id, $_POST['status']);
        setFlash('Statut de la commande modifie.');
        Flight::redirect('/orders/' . $id);
    }
}