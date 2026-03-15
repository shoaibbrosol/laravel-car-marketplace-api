<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            //$table->string('reference_id')->unique()->after('ulid');
           /*  $table->enum('status', ['pending','active','non_active','abandoned','rejected'])->default('pending')->after('is_default');
            $table->enum('ad_type', ['normal','featured','boosted'])->default('normal')->after('status');
            $table->timestamp('last_status_changed_at')->nullable()->after('updated_at');
            $table->index(['status']);
            $table->index(['ad_type']); */
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
           /*  $table->dropIndex(['status']);
            $table->dropIndex(['ad_type']);
            $table->dropColumn(['reference_id','status','ad_type','last_status_changed_at']); */
        });
    }
};
