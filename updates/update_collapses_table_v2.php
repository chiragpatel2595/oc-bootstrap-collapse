<?php namespace ChiragPatel\BootstrapCollapse\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class UpdateCollapsesTableV2 extends Migration
{
    public function up()
    {
        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->integer('group_id')->unsigned()->nullable()->after('id');
            $table->string('icon')->nullable()->after('description');
            $table->integer('sort_order_new')->default(0)->after('sort_order');
        });

        // Copy sort_order string values to integer column
        \Db::table('chiragpatel_bootstrapcollapse_collapses')->get()->each(function ($row) {
            \Db::table('chiragpatel_bootstrapcollapse_collapses')
                ->where('id', $row->id)
                ->update(['sort_order_new' => (int) $row->sort_order]);
        });

        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->dropColumn('sort_order');
        });

        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->renameColumn('sort_order_new', 'sort_order');
        });

        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->foreign('group_id')
                ->references('id')
                ->on('chiragpatel_bootstrapcollapse_groups')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->dropForeign(['group_id']);
            $table->dropColumn(['group_id', 'icon']);
        });

        // Revert sort_order back to string
        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->string('sort_order_str')->nullable()->after('is_active');
        });

        \Db::table('chiragpatel_bootstrapcollapse_collapses')->get()->each(function ($row) {
            \Db::table('chiragpatel_bootstrapcollapse_collapses')
                ->where('id', $row->id)
                ->update(['sort_order_str' => (string) $row->sort_order]);
        });

        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->dropColumn('sort_order');
        });

        Schema::table('chiragpatel_bootstrapcollapse_collapses', function ($table) {
            $table->renameColumn('sort_order_str', 'sort_order');
        });
    }
}
