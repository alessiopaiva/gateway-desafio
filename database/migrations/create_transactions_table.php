Schema::create('transactions', function (Blueprint $table) {

    $table->id();

    $table->string('client');
    $table->string('gateway');

    $table->string('external_id')->nullable();

    $table->string('status');

    $table->integer('amount');

    $table->string('card_last_numbers');

    $table->timestamps();

});