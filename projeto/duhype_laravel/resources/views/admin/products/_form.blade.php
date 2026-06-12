@csrf
<div class="form-grid two">
    <label>Nome <input name="nome" value="{{ old('nome', $product->nome) }}" required></label>
    <label>Marca <input name="marca" value="{{ old('marca', $product->marca) }}" required></label>
    <label>Categoria <input name="categoria" value="{{ old('categoria', $product->categoria) }}" required></label>

    <label>
        Imagem por link ou caminho
        <input name="imagem" value="{{ old('imagem', $product->imagem) }}" placeholder="images/products/tenis.jpg ou https://...">
        <span class="hint">Você pode colar uma URL da internet ou usar um caminho dentro da pasta public.</span>
    </label>

    <label>
        Enviar imagem do computador
        <input name="imagem_arquivo" type="file" accept="image/*">
        <span class="hint">Ao escolher um arquivo aqui, ele substitui o campo acima automaticamente.</span>
    </label>

    @if($product->imagem)
        <div>
            <span class="hint">Imagem atual:</span>
            <img class="preview-thumb" src="{{ $product->imagem_url }}" alt="Imagem atual de {{ $product->nome }}">
        </div>
    @endif

    <label class="checkbox"><input type="checkbox" name="destaque" value="1" @checked(old('destaque', $product->destaque))> Produto em destaque</label>
    <label class="full">Descrição <textarea name="descricao" rows="4">{{ old('descricao', $product->descricao) }}</textarea></label>
</div>

<h2>Estoque por tamanho</h2>
<div class="stock-form-grid">
@php
    $rows = old('stock', $product->exists ? $product->stockSizes->map(fn($s) => ['tamanho' => $s->tamanho, 'quantidade' => $s->quantidade, 'preco' => $s->preco])->toArray() : [ ['tamanho'=>'38','quantidade'=>0,'preco'=>0], ['tamanho'=>'39','quantidade'=>0,'preco'=>0], ['tamanho'=>'40','quantidade'=>0,'preco'=>0] ]);
@endphp
@for($i = 0; $i < max(6, count($rows)); $i++)
    @php $row = $rows[$i] ?? ['tamanho'=>'', 'quantidade'=>'', 'preco'=>'']; @endphp
    <div class="stock-row">
        <input name="stock[{{ $i }}][tamanho]" placeholder="Tam." value="{{ $row['tamanho'] }}">
        <input name="stock[{{ $i }}][quantidade]" type="number" min="0" placeholder="Qtd." value="{{ $row['quantidade'] }}">
        <input name="stock[{{ $i }}][preco]" type="number" min="0" step="0.01" placeholder="Preço" value="{{ $row['preco'] }}">
    </div>
@endfor
</div>
<button class="btn btn-primary" type="submit">Salvar</button>
<a class="btn btn-secondary" href="{{ route('admin.products.index') }}">Cancelar</a>
