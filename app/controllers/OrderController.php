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
}