<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('relation_type', 100);
            $table->integer('relation_id');
            $table->string('content', 1000);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->index(['relation_type', 'relation_id']);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
        });

        Role::create(['name' => 'client']);

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('client_id')->nullable();
            $table->foreign('client_id')->references('id')->on('clients');
        });

        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->renameColumn('admin_approved', 'client_approved');
            $table->integer('staff_qty')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign('employees_user_id_foreign');
            $table->dropColumn('user_id');
        });

        $role = Role::findByName('client');
        $role->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_client_id_foreign');
            $table->dropColumn('client_id');
        });

        Schema::table('visits_schedule', function (Blueprint $table) {
            $table->renameColumn('client_approved', 'admin_approved');
            $table->dropColumn('staff_qty');
        });
    }
};
