<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Replaces master_transactions. Ids are kept because project.category_id points to them.
     */
    public function up(): void
    {
        $this->createTable('transaction');
        $this->moveData('master_transactions', 'transaction');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->createTable('master_transactions');
        $this->moveData('transaction', 'master_transactions');
    }

    private function createTable(string $name): void
    {
        Schema::create($name, function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->integer('status')->nullable();
            $table->timestamps();
        });
    }

    private function moveData(string $from, string $to): void
    {
        $columns = ['id', 'name', 'created_by', 'updated_by', 'status', 'created_at', 'updated_at'];

        DB::table($to)->insertUsing($columns, DB::table($from)->select($columns));

        // Drop the old table only when every row was copied
        if (DB::table($from)->count() !== DB::table($to)->count()) {
            throw new RuntimeException("Could not copy all rows from {$from} to {$to}.");
        }

        Schema::drop($from);
    }
};
