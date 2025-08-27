<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('work_calendar', function (Blueprint $table) {
            $table->id(); // = index_rec อัตโนมัติ
            $table->date('work_date')->unique();          // YYYY-MM-DD (คริสต์ศักราช)
            $table->string('thai_date', 10);              // dd-mm-พ.ศ.
            $table->string('date_name', 32);              // ชื่อวันภาษาไทย
            $table->char('holiday_week', 1)->default('N'); // 'Y' เสาร์-อาทิตย์, 'N' จ.-ศ.
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('work_calendar');
    }
};
