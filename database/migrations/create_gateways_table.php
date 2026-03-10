Schema::create('gateways', function (Blueprint $table) {

    $table->id();
    $table->string('name');
    $table->boolean('is_active')->default(true);
    $table->integer('priority')->default(1);
    $table->timestamps();

});