Schema::create('clients', function (Blueprint $table) {

    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamps();

});