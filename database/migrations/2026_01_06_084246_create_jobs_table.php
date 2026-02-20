<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id('job_id');
            $table->string('title');
             $table->string('website');
            $table->string('category');
            $table->string('job_type');
            $table->text('job_description');
            $table->json('skills');
            $table->json('education');
            $table->json('experience');
            $table->integer('vacancy');
            $table->decimal('salary', 10)->nullable();
            $table->string('location');
            $table->datetime('deadline');
            $table->string('job_logo')->nullable();
            $table->enum('job_status', ['1', '0',])->default('1');
            $table->enum('stage',['open','applied','shortlisted','interview', 'offer', 'rejected', 'hired'])->default('open');
            $table->unsignedBigInteger('organization_id');
            $table->foreign('organization_id')->references('organization_id')->on('organizations');
            $table->unsignedBigInteger('department_id');
            $table->foreign('department_id')->references('department_id')->on('departments');
            $table->timestamps();
            $table->softDeletes();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jobs');
    }
}
