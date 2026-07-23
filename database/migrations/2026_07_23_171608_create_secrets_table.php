<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class
{
    public function up(): void
    {
        Schema::create('secrets', function (Blueprint $table) {
            $table->id();
$table->string('uri');
$table->foreignId('user_id');
$table->dateTime('read_at');
$table->timestamps();//
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('secrets');
    }
};
