<?php

class ProductController
{
    public function index()
    {
        $products = Product::all();
        Flight::render('products/list', ['products' => $products]);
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
        Flight::redirect('/products');
    }

    private function validate($data)
    {
        $errors = [];

        if (trim($data['name']) === '') {
            $errors[] = 'Le nom est obligatoire.';
        }
        if (!isset($data['category_id']) || $data['category_id'] === '') {
            $errors[] = 'La categorie est obligatoire.';
        }
        if (!is_numeric($data['price']) || $data['price'] < 0) {
            $errors[] = 'Le prix doit etre un nombre positif.';
        }
        if (!is_numeric($data['stock']) || $data['stock'] < 0) {
            $errors[] = 'Le stock doit etre un nombre positif.';
        }

        return $errors;
    }
}