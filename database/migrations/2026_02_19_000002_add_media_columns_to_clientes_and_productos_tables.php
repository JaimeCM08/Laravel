<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('clientes')) {
            Schema::table('clientes', function (Blueprint $table) {
                if (! Schema::hasColumn('clientes', 'foto')) {
                    $table->string('foto')->nullable()->after('direccion');
                }
            });
        }

        if (Schema::hasTable('productos')) {
            Schema::table('productos', function (Blueprint $table) {
                if (! Schema::hasColumn('productos', 'foto')) {
                    $table->string('foto')->nullable()->after('stock');
                }

                if (! Schema::hasColumn('productos', 'ficha_pdf')) {
                    $table->string('ficha_pdf')->nullable()->after('foto');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('clientes')) {
            Schema::table('clientes', function (Blueprint $table) {
                if (Schema::hasColumn('clientes', 'foto')) {
                    $table->dropColumn('foto');
                }
            });
        }

        if (Schema::hasTable('productos')) {
            Schema::table('productos', function (Blueprint $table) {
                if (Schema::hasColumn('productos', 'ficha_pdf')) {
                    $table->dropColumn('ficha_pdf');
                }

                if (Schema::hasColumn('productos', 'foto')) {
                    $table->dropColumn('foto');
                }
            });
        }
    }
};
