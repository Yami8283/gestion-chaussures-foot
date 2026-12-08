<?php

function sortLink($baseUrl, $label, $column, $currentSort, $currentDir, $params)
{
    $newDir = ($currentSort === $column && $currentDir === 'asc') ? 'desc' : 'asc';

    $query = ['sort' => $column, 'dir' => $newDir];
    foreach ($params as $key => $value) {
        if ($value !== '') {
            $query[$key] = $value;
        }
    }

    $url = $baseUrl . '?' . http_build_query($query);

    $arrow = '';
    if ($currentSort === $column) {
        $arrow = ($currentDir === 'asc') ? ' ▲' : ' ▼';
    }

    return '<a href="' . $url . '">' . $label . $arrow . '</a>';
}