Schema::create('users', function (Blueprint $table) {

    $table->id();
    $table->string('email')->unique();
    $table->string('password');
    $table->string('role');
    $table->timestamps();

});