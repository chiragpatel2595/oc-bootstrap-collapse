<?php namespace ChiragPatel\BootstrapCollapse\Components;

use Cms\Classes\ComponentBase;
use ChiragPatel\BootstrapCollapse\Models\Collapse as CollapseModel;
use ChiragPatel\BootstrapCollapse\Models\Group;

class Collapse extends ComponentBase
{
    public $collapses;

    public function componentDetails()
    {
        return [
            'name' => 'chiragpatel.bootstrapcollapse::lang.component.title',
            'description' => 'chiragpatel.bootstrapcollapse::lang.component.description',
        ];
    }

    public function defineProperties()
    {
        return [
            'bootstrapVersion' => [
                'title' => 'chiragpatel.bootstrapcollapse::lang.properties.bootstrap_version.title',
                'description' => 'chiragpatel.bootstrapcollapse::lang.properties.bootstrap_version.note',
                'type' => 'dropdown',
                'default' => '5',
                'options' => ['3' => 'Bootstrap 3', '4' => 'Bootstrap 4', '5' => 'Bootstrap 5'],
                'showExternalParam' => false,
            ],
            'group' => [
                'title' => 'chiragpatel.bootstrapcollapse::lang.properties.group.title',
                'description' => 'chiragpatel.bootstrapcollapse::lang.properties.group.note',
                'type' => 'dropdown',
                'default' => '',
                'showExternalParam' => false,
            ],
            'sortBy' => [
                'title' => 'chiragpatel.bootstrapcollapse::lang.properties.sortBy.title',
                'description' => 'chiragpatel.bootstrapcollapse::lang.properties.sortBy.note',
                'type' => 'dropdown',
                'default' => 'title-asc',
                'showExternalParam' => false,
                'options' => [
                    'title-asc' => 'Title Ascending',
                    'title-desc' => 'Title Descending',
                    'updated_at-asc' => 'Date modified Ascending',
                    'updated_at-desc' => 'Date modified Descending',
                    'sort_order-asc' => 'Sort Order',
                ],
            ],
            'pagination' => [
                'title' => 'chiragpatel.bootstrapcollapse::lang.properties.pagination.title',
                'description' => 'chiragpatel.bootstrapcollapse::lang.properties.pagination.note',
                'type' => 'checkbox',
                'showExternalParam' => false,
            ],
            'collapsesPerPage' => [
                'title' => 'chiragpatel.bootstrapcollapse::lang.properties.collapsesPerPage.title',
                'description' => 'chiragpatel.bootstrapcollapse::lang.properties.collapsesPerPage.note',
                'type' => 'string',
                'default' => '15',
                'showExternalParam' => false,
            ],
        ];
    }

    public function getGroupOptions()
    {
        return ['' => '- All Groups -'] + Group::where('is_active', true)
            ->orderBy('sort_order')
            ->pluck('name', 'id')
            ->toArray();
    }

    public function onRun()
    {
        list($sortField, $sortDirection) = $this->parseSorting();

        $query = $this->buildQuery($sortField, $sortDirection);

        if (!empty($this->property('pagination'))) {
            $this->page['collapses'] = $this->collapses = $query->paginate(
                $this->property('collapsesPerPage', 15),
                1
            );
        } else {
            $this->page['collapses'] = $this->collapses = $query->get();
        }

        $this->page['bootstrapVersion'] = $this->property('bootstrapVersion', '5');
        $this->page['accordionId'] = 'accordion-' . $this->id;
    }

    public function onPageChange()
    {
        list($sortField, $sortDirection) = $this->parseSorting();

        $query = $this->buildQuery($sortField, $sortDirection);

        $page = (int) post('page');

        $this->page['collapses'] = $this->collapses = $query->paginate(
            $this->property('collapsesPerPage', 15),
            $page
        );

        $this->page['bootstrapVersion'] = $this->property('bootstrapVersion', '5');
        $this->page['accordionId'] = 'accordion-' . $this->id;
    }

    protected function parseSorting()
    {
        $sortBy = $this->property('sortBy', 'title-asc');
        $parts = explode('-', $sortBy);

        return [$parts[0], $parts[1] ?? 'asc'];
    }

    protected function buildQuery($sortField, $sortDirection)
    {
        $query = CollapseModel::where('is_active', true)
            ->orderBy($sortField, $sortDirection);

        $groupId = $this->property('group');
        if (!empty($groupId)) {
            $query->where('group_id', $groupId);
        }

        return $query;
    }
}
