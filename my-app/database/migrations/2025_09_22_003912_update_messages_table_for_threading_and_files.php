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
        Schema::table('messages', function (Blueprint $table) {
            // 기존 컬럼들을 수정
            $table->dropColumn(['from', 'to']);
            
            // 새로운 컬럼들 추가
            $table->unsignedBigInteger('sender_id')->after('id');
            $table->unsignedBigInteger('project_id')->nullable()->after('sender_id');
            $table->unsignedBigInteger('thread_id')->nullable()->after('project_id');
            $table->unsignedBigInteger('parent_message_id')->nullable()->after('thread_id');
            $table->json('recipients')->nullable()->after('parent_message_id'); // 수신자 목록 (JSON)
            $table->boolean('send_email')->default(false)->after('recipients');
            $table->boolean('is_thread_starter')->default(false)->after('send_email');
            
            // 외래키 제약조건 추가
            $table->foreign('sender_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('cascade');
            $table->foreign('parent_message_id')->references('id')->on('messages')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // 외래키 제약조건 제거
            $table->dropForeign(['sender_id']);
            $table->dropForeign(['project_id']);
            $table->dropForeign(['parent_message_id']);
            
            // 추가된 컬럼들 제거
            $table->dropColumn([
                'sender_id', 
                'project_id', 
                'thread_id', 
                'parent_message_id', 
                'recipients', 
                'send_email', 
                'is_thread_starter'
            ]);
            
            // 기존 컬럼들 복원
            $table->string('from');
            $table->string('to');
        });
    }
};
