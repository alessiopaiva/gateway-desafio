Schema::create('transaction_products', function (Blueprint $table) {

    $table->id();

    $table->foreignId('transaction_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->foreignId('product_id')
        ->constrained()
        ->cascadeOnDelete();

    $table->integer('quantity');

});