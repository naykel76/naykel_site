<?php

use App\Models\Widget;

return [

    'widget' => [
        'model' => Widget::class,
        'routePrefix' => 'admin.widgets',

        'index' => [
            'columns' => ['code', 'name', 'department', 'status', 'is_active', 'price', 'published_at'],
            'perPage' => 16,
            'buttons' => [],
            'sortableColumns' => ['code', 'name', 'price', 'published_at'],
            'sortColumn' => 'name',
            'sortDirection' => 'asc',
            'searchableFields' => ['code', 'name'],
        ],
    ],

];
