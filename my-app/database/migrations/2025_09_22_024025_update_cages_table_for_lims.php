<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cages', function (Blueprint $table) {
            // 기존 컬럼들 수정
            $table->dropColumn(['assigned_project', 'assigned_users']);
            
            // 새로운 컬럼들 추가
            $table->string('cage_number')->after('column'); // 케이지 번호
            $table->string('status')->default('available')->after('cage_number'); // available, occupied, maintenance
            $table->integer('max_capacity')->default(5)->after('status'); // 최대 수용 동물 수
            $table->integer('current_count')->default(0)->after('max_capacity'); // 현재 동물 수
            $table->text('notes')->nullable()->after('current_count'); // 메모
            
            // 컬럼명 변경
            $table->renameColumn('row', 'row_position');
            $table->renameColumn('column', 'column_position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cages', function (Blueprint $table) {
            // 추가된 컬럼들 제거
            $table->dropColumn([
                'cage_number', 
                'status', 
                'max_capacity', 
                'current_count', 
                'notes'
            ]);
            
            // 컬럼명 복원
            $table->renameColumn('row_position', 'row');
            $table->renameColumn('column_position', 'column');
            
            // 기존 컬럼들 복원
            $table->string('assigned_project');
            $table->string('assigned_users');
        });
    }
};
