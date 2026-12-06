<?php

return [

    'general' => [
        [
            'label' => 'Dashboard',
            'icon'  => 'layout-dashboard',
            'route' => 'admin.dashboard',
        ],
    ],

    'order management' => [
        [
            'label' => 'Orders',
            'icon'  => 'shopping-bag',
            'route' => 'admin.orders.index',
        ],
    ],

    'menu management' => [
        [
            'label' => 'Categories',
            'icon'  => 'layout-grid',
            'route' => 'admin.categories.index',
        ],
        [
            'label' => 'Products',
            'icon'  => 'utensils-crossed',
            'route' => 'admin.products.index',
        ],
        [
            'label' => 'Promotions',
            'icon'  => 'tag',
            'route' => 'admin.promotions.index',
        ],
    ],

    'analytics' => [
        [
            'label' => 'Sales Reports',
            'icon'  => 'chart-no-axes-combined',
            'route' => 'admin.reports.index',
        ],
    ],

    'business settings' => [
        [
            'label' => 'Store Settings',
            'icon'  => 'store',
            'route' => 'admin.settings.index',
        ],
        [
            'label' => 'Delivery Settings',
            'icon'  => 'truck',
            'route' => 'admin.delivery.index',
        ],
        [
            'label' => 'Payment Methods',
            'icon'  => 'wallet',
            'route' => 'admin.payments.index',
        ],
        [
            'label' => 'Business Hours',
            'icon'  => 'clock',
            'route' => 'admin.business-hours.index',
        ],
        [
            'label' => 'Admin Users',
            'icon'  => 'users',
            'route' => 'admin.users.index',
        ],
    ],

];