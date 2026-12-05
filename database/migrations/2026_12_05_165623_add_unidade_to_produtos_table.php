<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->string('unidade', 20)->default('unidade')->after('descricao');
        });

        DB::table('produtos')
            ->where('descricao', 'like', 'Fluido de freio%')
            ->update(['unidade' => 'litro']);

        $demoProducts = DB::table('produtos')
            ->where('descricao', 'like', '% %')
            ->get(['id', 'descricao', 'quantidade_estoque', 'estoque_minimo']);

        foreach ($demoProducts as $produto) {
            if (! preg_match('/ \d{3}$/', $produto->descricao) || str_starts_with($produto->descricao, 'Fluido de freio')) {
                continue;
            }

            $saldoInteiro = round((float) $produto->quantidade_estoque);
            $diferencaSaldo = $saldoInteiro - (float) $produto->quantidade_estoque;
            $entradaInicial = DB::table('movimentacao_estoques')
                ->where('produto_id', $produto->id)
                ->where('tipo', 'entrada')
                ->orderBy('id')
                ->first(['id', 'quantidade']);

            if ($entradaInicial && (float) $entradaInicial->quantidade + $diferencaSaldo > 0) {
                DB::table('movimentacao_estoques')
                    ->where('id', $entradaInicial->id)
                    ->update(['quantidade' => (float) $entradaInicial->quantidade + $diferencaSaldo]);
            }

            DB::table('produtos')->where('id', $produto->id)->update([
                'quantidade_estoque' => $saldoInteiro,
                'estoque_minimo' => round((float) $produto->estoque_minimo),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn('unidade');
        });
    }
};
