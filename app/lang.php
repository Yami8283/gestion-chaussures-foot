<?php

function t($key)
{
    $user = currentUser();
    $lang = 'fr';
    if ($user !== null) {
        $prefs = UserPreference::get($user['id']);
        $lang = $prefs['language'];
    }

    $translations = [
        'clients' => ['fr' => 'Clients', 'en' => 'Customers'],
        'dashboard' => ['fr' => 'Tableau de bord', 'en' => 'Dashboard'],
        'profile' => ['fr' => 'Profil', 'en' => 'Profile'],
        'products' => ['fr' => 'Produits', 'en' => 'Products'],
        'orders' => ['fr' => 'Commandes', 'en' => 'Orders'],
        'logout' => ['fr' => 'Deconnexion', 'en' => 'Logout'],
    ];

    return $translations[$key][$lang] ?? $key;
}