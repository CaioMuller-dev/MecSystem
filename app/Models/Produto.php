<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produto extends Model
{
    use HasFactory;

    public const UNIDADES = [
        'unidade' => 'Unidade',
        'par' => 'Par',
        'litro' => 'Litro',
        'mililitro' => 'Mililitro',
        'kg' => 'Quilograma',
        'metro' => 'Metro',
    ];

    public const UNIDADES_FRACIONAVEIS = ['litro', 'mililitro', 'kg', 'metro'];

    protected $fillable = [
        'codigo_barras',
        'descricao',
        'unidade',
        'preco_custo',
        'preco_venda',
        'quantidade_estoque',
        'estoque_minimo',
        'categoria_id',
    ];

    public function aceitaFracao(): bool
    {
        return in_array($this->unidade, self::UNIDADES_FRACIONAVEIS, true);
    }

    protected function casts(): array
    {
        return [
            'preco_custo' => 'decimal:2',
            'preco_venda' => 'decimal:2',
            'quantidade_estoque' => 'decimal:2',
            'estoque_minimo' => 'decimal:2',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(MovimentacaoEstoque::class);
    }

    public function itensOrdemServico(): HasMany
    {
        return $this->hasMany(OsItemProduto::class);
    }
}
