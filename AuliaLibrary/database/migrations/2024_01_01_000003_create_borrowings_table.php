public function up(): void
{
    Schema::create('borrowings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('book_id')->constrained()->cascadeOnDelete();
        $table->date('borrowed_at')->default(now());
        $table->date('due_at')->nullable();
        $table->date('returned_at')->nullable();
        $table->timestamps();
    });
}
