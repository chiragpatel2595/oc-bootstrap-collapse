<?php namespace ChiragPatel\BootstrapCollapse\Models;

use Model;
use October\Rain\Database\Traits\Sortable;

class Group extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;
    use Sortable;

    public $table = 'chiragpatel_bootstrapcollapse_groups';

    protected $fillable = ['name', 'slug', 'code', 'description', 'is_active', 'sort_order'];

    protected $slugs = ['slug' => 'name'];

    public $rules = [
        'name' => 'required',
        'code' => 'required|unique:chiragpatel_bootstrapcollapse_groups',
    ];

    public $hasMany = [
        'collapses' => [Collapse::class],
    ];
}
