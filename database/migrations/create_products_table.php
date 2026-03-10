Schema::create('products', function (Blueprint $table) {

    $table->id();
    $table->string('name');
    $table->integer('amount'); // valor em centavos
    $table->timestamps();

});