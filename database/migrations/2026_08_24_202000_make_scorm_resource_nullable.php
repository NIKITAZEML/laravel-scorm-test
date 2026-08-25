<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('scorm', function (Blueprint $table): void {
            $table->unsignedBigInteger('resource_id')->nullable()->change();
            $table->string('resource_type')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('scorm', function (Blueprint $table): void {
            $table->unsignedBigInteger('resource_id')->nullable(false)->change();
            $table->string('resource_type')->nullable(false)->change();
        });
    }
};
