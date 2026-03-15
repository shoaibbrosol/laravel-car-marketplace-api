<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            if ( ! Schema::hasColumn('posts', 'inspection_id')) {
                $table->foreignId('inspection_id')
                    ->nullable()
                    ;
            }

            if ( ! Schema::hasColumn('posts', 'auction_id')) {
                $table->foreignId('auction_id')
                    ->nullable()
                    ;
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            if (Schema::hasColumn('posts', 'auction_id')) {
                $table->dropColumn('auction_id');
            }

            if (Schema::hasColumn('posts', 'inspection_id')) {
                $table->dropColumn('inspection_id');
            }
        });
    }
};
