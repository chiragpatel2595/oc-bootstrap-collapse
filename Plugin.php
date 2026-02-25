<?php namespace ChiragPatel\BootstrapCollapse;

use Backend;
use System\Classes\PluginBase;

class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => 'chiragpatel.bootstrapcollapse::lang.plugin.name',
            'description' => 'chiragpatel.bootstrapcollapse::lang.plugin.description',
            'author'      => 'Chirag Patel',
            'icon'        => 'icon-indent',
        ];
    }

    public function registerComponents()
    {
        return [
            \ChiragPatel\BootstrapCollapse\Components\Collapse::class => 'bootstrapCollapse',
        ];
    }

    public function registerNavigation()
    {
        return [
            'bootstrapcollapse' => [
                'label'       => 'Bootstrap Collapse',
                'url'         => Backend::url('chiragpatel/bootstrapcollapse/collapses'),
                'icon'        => 'icon-indent',
                'permissions' => ['chiragpatel.bootstrapcollapse.*'],
                'order'       => 500,
                'sideMenu'    => [
                    'collapses' => [
                        'label'       => 'chiragpatel.bootstrapcollapse::lang.navigation.collapses',
                        'icon'        => 'icon-list',
                        'url'         => Backend::url('chiragpatel/bootstrapcollapse/collapses'),
                        'permissions' => ['chiragpatel.bootstrapcollapse.*'],
                    ],
                    'groups' => [
                        'label'       => 'chiragpatel.bootstrapcollapse::lang.navigation.groups',
                        'icon'        => 'icon-object-group',
                        'url'         => Backend::url('chiragpatel/bootstrapcollapse/groups'),
                        'permissions' => ['chiragpatel.bootstrapcollapse.*'],
                    ],
                ],
            ],
        ];
    }

    public function registerSettings()
    {
    }
}
