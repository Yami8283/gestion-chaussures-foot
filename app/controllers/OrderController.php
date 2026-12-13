<?php

class OrderController
{
    public function index()
    {
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        $status = isset($_GET['status']) ? $_GET['status'] : '';
        $dateFrom = isset($_GET['date_from']) ? $_GET['date_from'] : '';
        $dateTo = isset($_GET['date_to']) ? $_GET['date_to'] : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $dir = isset($_GET['dir']) ? $_GET['dir'] : 'asc';
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;

        $total = Order::countSearch($q, $status, $dateFrom, $dateTo);
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $orders = Order::search($q, $status, $dateFrom, $dateTo, $sort, $dir, $page, $perPage);

        Flight::render('orders/list', [
            'orders' => $orders,
            'q' => $q,
            'status' => $status,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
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
            Flight::render('error', ['code' => 404, 'title' => 'Commande introuvable', 'message' => 'Cette commande n\'existe pas ou a ete supprimee.', 'backUrl' => '/orders']);
            exit;
        }

        $lines = Order::lines($id);
        $history = Order::statusHistory($id);

        Flight::render('orders/show', ['order' => $order, 'lines' => $lines, 'history' => $history]);
    }

    public function createForm()
    {
        $user = currentUser();
if ($user['email_verified_at'] === null) {
    Flight::render('error', ['code' => 403, 'title' => 'Email non verifie', 'message' => 'Vous devez verifier votre adresse email avant de creer une commande.', 'backUrl' => '/']);
    return;
}
        $customers = Customer::all();
        $products = Product::all();
        Flight::render('orders/form', ['customers' => $customers, 'products' => $products, 'errors' => [], 'data' => null]);
    }

    public function create()
    {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    Flight::render('error', ['code' => 403, 'title' => 'Requete invalide', 'message' => 'Le jeton de securite est invalide ou a deja ete utilise.', 'backUrl' => '/']);
    exit;
}
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            $customers = Customer::all();
            $products = Product::all();
            Flight::render('orders/form', ['customers' => $customers, 'products' => $products, 'errors' => $errors, 'data' => $_POST]);
            return;
        }

        $user = currentUser();
if ($user['email_verified_at'] === null) {
    Flight::render('error', ['code' => 403, 'title' => 'Email non verifie', 'message' => 'Vous devez verifier votre adresse email avant de creer une commande.', 'backUrl' => '/']);
    return;
}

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
            Flight::render('error', ['code' => 404, 'title' => 'Commande introuvable', 'message' => 'Cette commande n\'existe pas ou a ete supprimee.', 'backUrl' => '/orders']);
            exit;
        }

        $user = currentUser();
        $isOwner = Order::belongsToUser($id, $user['id']);
        $isManager = ($user['role'] === 'gestionnaire' || $user['role'] === 'administrateur');

        if (!$isOwner && !$isManager) {
            Flight::render('error', ['code' => 403, 'title' => 'Acces refuse', 'message' => 'Vous n\'avez pas les droits pour cette action.', 'backUrl' => '/orders']);
            exit;
        }

        Flight::render('orders/status', ['order' => $order, 'isManager' => $isManager]);
    }

        public function updateStatus($id)
    {
        $order = Order::find($id);

        if (!$order) {
            Flight::render('error', ['code' => 404, 'title' => 'Commande introuvable', 'message' => 'Cette commande n\'existe pas ou a ete supprimee.', 'backUrl' => '/orders']);
            exit;
        }

        $user = currentUser();
        $isOwner = Order::belongsToUser($id, $user['id']);
        $isManager = ($user['role'] === 'gestionnaire' || $user['role'] === 'administrateur');

        if (!$isOwner && !$isManager) {
            Flight::render('error', ['code' => 403, 'title' => 'Acces refuse', 'message' => 'Vous n\'avez pas les droits pour cette action.', 'backUrl' => '/orders']);
            exit;
        }

        $oldStatus = $order['status'];
        $newStatus = $_POST['status'] ?? '';

        $allowed = ['draft', 'validated', 'delivered', 'cancelled'];
        if (!in_array($newStatus, $allowed)) {
            Flight::render('error', ['code' => 400, 'title' => 'Statut invalide', 'message' => 'Le statut envoye n\'est pas valide.', 'backUrl' => '/orders/' . $id]);
            exit;
        }

        $transitions = [
            'draft' => ['validated', 'cancelled'],
            'validated' => ['delivered', 'cancelled'],
            'delivered' => [],
            'cancelled' => [],
        ];

                if (!isset($transitions[$oldStatus])) {
            Flight::render('error', ['code' => 400, 'title' => 'Statut inconnu', 'message' => 'Le statut actuel de la commande est inconnu : ' . $oldStatus, 'backUrl' => '/orders/' . $id]);
            exit;
        }
        
        if (!in_array($newStatus, $transitions[$oldStatus])) {
            Flight::render('error', ['code' => 403, 'title' => 'Transition non autorisee', 'message' => 'Impossible de passer de ' . $oldStatus . ' a ' . $newStatus . '.', 'backUrl' => '/orders/' . $id]);
            exit;
        }

        if ($newStatus === 'cancelled' && !$isManager) {
            Flight::render('error', ['code' => 403, 'title' => 'Acces refuse', 'message' => 'Seul un gestionnaire peut annuler une commande.', 'backUrl' => '/orders/' . $id]);
            exit;
        }

        Order::updateStatus($id, $newStatus);
        Order::addStatusHistory($id, $oldStatus, $newStatus, $user['id']);
        AuditLog::log('order_status_change', 'order', $id, $oldStatus . ' -> ' . $newStatus);

        setFlash('Statut de la commande modifie.');
        Flight::redirect('/orders/' . $id);
    }
    }
