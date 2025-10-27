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
        Schema::table('racks', function (Blueprint $table) {
            // 기존 컬럼들 확인 후 필요한 컬럼들 추가
            if (!Schema::hasColumn('racks', 'room_id')) {
                $table->unsignedBigInteger('room_id')->after('id');
            }
            if (!Schema::hasColumn('racks', 'name')) {
                $table->string('name')->after('room_id');
            }
            if (!Schema::hasColumn('racks', 'description')) {
                $table->string('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('racks', 'rows')) {
                $table->integer('rows')->default(1)->after('description');
            }
            if (!Schema::hasColumn('racks', 'columns')) {
                $table->integer('columns')->default(1)->after('rows');
            }
            if (!Schema::hasColumn('racks', 'status')) {
                $table->string('status')->default('active')->after('columns');
            }
            
            // 외래키 제약조건 추가 (없는 경우에만)
            if (!Schema::hasColumn('racks', 'room_id')) {
                $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('racks', function (Blueprint $table) {
            // 외래키 제약조건 제거
            $table->dropForeign(['room_id']);
            
            // 추가된 컬럼들 제거
            $table->dropColumn([
                'room_id', 
                'name', 
                'description', 
                'rows', 
                'columns', 
                'status'
            ]);
        });
    }
};
