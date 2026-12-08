<?php

class ProductController
{
            public function index()
    {
        $q = isset($_GET['q']) ? trim($_GET['q']) : '';
        $sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $dir = isset($_GET['dir']) ? $_GET['dir'] : 'asc';
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $perPage = 10;

        $total = Product::countSearch($q);
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $products = Product::search($q, $sort, $dir, $page, $perPage);

        Flight::render('products/list', [
            'products' => $products,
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
        $product = Product::find($id);

        if (!$product) {
            Flight::halt(404, '<h1>404 - Produit introuvable</h1><p><a href="/products">Retour a la liste</a></p>');
        }

        Flight::render('products/show', ['product' => $product]);
    }

    public function createForm()
    {
        $categories = Category::all();
        Flight::render('products/form', ['product' => null, 'data' => null, 'errors' => [], 'categories' => $categories]);
    }

    public function create()
    {
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            $categories = Category::all();
            Flight::render('products/form', ['product' => null, 'data' => $_POST, 'errors' => $errors, 'categories' => $categories]);
            return;
        }

        Product::create($_POST);
        setFlash('Produit cree avec succes.');
        Flight::redirect('/products');
    }

    public function editForm($id)
    {
        $product = Product::find($id);

        if (!$product) {
            Flight::halt(404, '<h1>404 - Produit introuvable</h1><p><a href="/products">Retour a la liste</a></p>');
        }

        $categories = Category::all();
        Flight::render('products/form', ['product' => $product, 'data' => null, 'errors' => [], 'categories' => $categories]);
    }

    public function edit($id)
    {
        $errors = $this->validate($_POST);

        if (count($errors) > 0) {
            $data = $_POST;
            $data['id'] = $id;
            $categories = Category::all();
            Flight::render('products/form', ['product' => $data, 'data' => $data, 'errors' => $errors, 'categories' => $categories]);
            return;
        }

        Product::update($id, $_POST);
        setFlash('Produit modifie avec succes.');
        Flight::redirect('/products/' . $id);
    }

    public function deleteForm($id)
    {
        $product = Product::find($id);

        if (!$product) {
            Flight::halt(404, '<h1>404 - Produit introuvable</h1><p><a href="/products">Retour a la liste</a></p>');
        }

        Flight::render('products/delete', ['product' => $product]);
    }

    public function delete($id)
    {
        Product::softDelete($id);
        setFlash('Produit supprime.');
        Flight::redirect('/products');
    }

        private function validate($data)
    {
        $errors = [];

        if (trim($data['name']) === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        }
        if (!isset($data['category_id']) || $data['category_id'] === '') {
            $errors['category_id'] = 'La categorie est obligatoire.';
        }
        if (!is_numeric($data['price']) || $data['price'] < 0) {
            $errors['price'] = 'Le prix doit etre un nombre positif.';
        }
        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            $errors['stock'] = 'Le stock doit etre un nombre positif.';
        }

        return $errors;
    }

    public function hardDeleteForm($id)
    {
        $product = Product::find($id);

        if (!$product) {
            Flight::halt(404, '<h1>404 - Produit introuvable</h1><p><a href="/products">Retour a la liste</a></p>');
        }

        Flight::render('products/hard_delete', ['product' => $product]);
    }

    public function hardDelete($id)
    {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM order_lines WHERE product_id = ?');
        $stmt->execute([$id]);
        $lineCount = $stmt->fetchColumn();

        if ($lineCount > 0) {
            Flight::halt(409, '<h1>409 - Suppression impossible</h1><p>Ce produit est utilise dans des commandes.</p><p><a href="/products/' . $id . '">Retour</a></p>');
        }

        Product::hardDelete($id);
        setFlash('Produit supprime definitivement.');
        Flight::redirect('/products');
    }
}