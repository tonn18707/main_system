<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pm_checklist', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('checkid', 50)->index();     // ซ้ำได้
            $table->string('check_name', 255)->nullable();
            $table->integer('item_no')->nullable();     // ซ้ำได้ ถ้าข้อมูลเป็นแบบนั้น
            $table->text('criteria_name');
            $table->integer('frequency')->nullable();   // 7, 30 ฯลฯ
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pm_checklist');
    }
};
