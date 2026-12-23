<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->boolean('wifi')->default(false)->after('electric_price');
            $table->boolean('parking')->default(false)->after('wifi');
            $table->enum('room_type', ['single', 'shared'])->default('single')->after('parking');
            $table->string('area')->nullable()->after('address'); // តំបន់
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['wifi', 'parking', 'room_type', 'area']);
        });
    }
};