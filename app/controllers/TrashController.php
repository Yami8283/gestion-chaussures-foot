<?php

class TrashController
{
    public function index()
    {
        $customers = Trash::customers();
        $products = Trash::products();
        $orders = Trash::orders();

        Flight::render('trash/index', [
            'customers' => $customers,
            'products' => $products,
            'orders' => $orders,
        ]);
    }

    public function restoreCustomer($id)
    {
        Trash::restoreCustomer($id);
        AuditLog::log('customer_restored', 'customer', $id);
        setFlash('Client restaure.');
        Flight::redirect('/admin/trash');
    }

    public function restoreProduct($id)
    {
        Trash::restoreProduct($id);
        AuditLog::log('product_restored', 'product', $id);
        setFlash('Produit restaure.');
        Flight::redirect('/admin/trash');
    }

    public function restoreOrder($id)
    {
        Trash::restoreOrder($id);
        AuditLog::log('order_restored', 'order', $id);
        setFlash('Commande restauree.');
        Flight::redirect('/admin/trash');
    }
}