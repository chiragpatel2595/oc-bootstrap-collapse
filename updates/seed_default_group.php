<?php namespace ChiragPatel\BootstrapCollapse\Updates;

use October\Rain\Database\Updates\Seeder;

class SeedDefaultGroup extends Seeder
{
    public function run()
    {
        $groupId = \Db::table('chiragpatel_bootstrapcollapse_groups')->insertGetId([
            'name' => 'Default',
            'slug' => 'default',
            'code' => 'default',
            'description' => 'Default collapse group',
            'is_active' => 1,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        \Db::table('chiragpatel_bootstrapcollapse_collapses')
            ->whereNull('group_id')
            ->update(['group_id' => $groupId]);
    }
}
