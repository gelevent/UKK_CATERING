<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_pelanggan');
            $table->unsignedBigInteger('id_paket');

            $table->foreign('id_pelanggan')
                  ->references('id')
                  ->on('pelanggan')
                  ->cascadeOnDelete();

            $table->foreign('id_paket')
                  ->references('id')
                  ->on('paket_wisata')
                  ->cascadeOnDelete(); // ⬅️ INI YANG DITAMBAHKAN

            $table->dateTime('tgl_reservasi_wisata');
            $table->integer('harga');
            $table->integer('jumlah_peserta');
            $table->decimal('diskon', 10, 0)->default(0);
            $table->float('nilai_diskon')->default(0);
            $table->bigInteger('total_bayar');
            $table->string('file_bukti_tf')->nullable();
            $table->enum(
                'status_reservasi_wisata',
                ['pending', 'confirmed', 'completed', 'cancelled']
            )->default('pending');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservasi');
    }
};
