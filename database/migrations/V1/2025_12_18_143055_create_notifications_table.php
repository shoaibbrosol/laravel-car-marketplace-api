<?php

use App\Enums\Admin\v1\NotificationType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                // Polymorphic relation (related model)
                $table->morphs('notifiable'); 
                // creates: notifiable_id, notifiable_type
                // Notification content
                $table->string('notification_type', 50)->nullable();
                $table->string('notification_title', 255);
                $table->text('notification_msg');
                // Extra data
                $table->json('additional_parameters')->nullable();
                $table->string('click_action_url', 255)->nullable();
                $table->string('image', 255)->nullable();
                // Status flags
                $table->boolean('is_read')->default(false);
                $table->boolean('is_sent')->default(false);
                // Timestamps
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->ipAddress('sent_from_ip')->nullable();
                $table->timestamps();
                // Indexes
                $table->index('user_id');
                $table->index('notification_type');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
