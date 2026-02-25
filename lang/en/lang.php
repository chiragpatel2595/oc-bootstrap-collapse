<?php return [
    'plugin' => [
        'name' => 'Bootstrap Collapse',
        'description' => 'Plugin for Bootstrap Collapse on frontend',
    ],
    'navigation' => [
        'collapses' => 'Collapses',
        'groups' => 'Groups',
    ],
    'collapses' => [
        'backend_name' => 'Collapse',
        'title' => 'Title',
        'description' => 'Description',
        'is_active' => 'Active',
        'updated_at' => 'Changed At',
        'group' => 'Group',
        'icon' => 'Icon',
    ],
    'groups' => [
        'backend_name' => 'Group',
        'name' => 'Name',
        'code' => 'Code',
        'description' => 'Description',
        'is_active' => 'Active',
    ],
    'component' => [
        'title' => 'Bootstrap Collapse',
        'description' => 'Add Bootstrap collapse to your page with this component.',
    ],
    'properties' => [
        'bootstrap_version' => [
            'title' => 'Bootstrap Version',
            'note' => 'Select the Bootstrap version used in your layout.',
        ],
        'group' => [
            'title' => 'Group',
            'note' => 'Filter collapses by group. Leave empty to show all.',
        ],
        'sortBy' => [
            'title' => 'Sort By',
            'note' => 'In which manner all records will display.',
        ],
        'pagination' => [
            'title' => 'Pagination',
            'note' => 'Check this if pagination is required.',
        ],
        'collapsesPerPage' => [
            'title' => 'Per Page',
            'note' => 'Number of items per page. Only works when pagination is selected.',
        ],
    ],
];
