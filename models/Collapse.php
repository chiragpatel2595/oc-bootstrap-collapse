<?php namespace ChiragPatel\BootstrapCollapse\Models;

use Model;
use October\Rain\Database\Traits\Sortable;

class Collapse extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use Sortable;

    public $table = 'chiragpatel_bootstrapcollapse_collapses';

    protected $fillable = ['title', 'description', 'sort_order', 'group_id', 'icon'];

    public $rules = [
        'title' => 'required',
    ];

    public $belongsTo = [
        'group' => [Group::class],
    ];
}
