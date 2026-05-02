<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotesTable extends Migration
{
    /**
     * Crea la tabla `notes` que almacena las notas personales
     * con título, autor, cuerpo, clasificación y marca temporal.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('title', 150);
            $table->string('author', 150);
            $table->text('body');
            $table->enum('classification', [
                'personal',
                'trabajo',
                'escuela',
                'familia',
                'otros',
            ])->default('personal');
            $table->dateTime('note_date')->useCurrent();
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->onDelete('set null');

            $table->index('classification');
            $table->index('note_date');
        });
    }

    /**
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notes');
    }
}
