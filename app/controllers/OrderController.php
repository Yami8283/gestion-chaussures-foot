<?php

class OrderController
{
    public function index()
    {
        $orders = Order::all();
        Flight::render('orders/list', ['orders' => $orders]);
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
}