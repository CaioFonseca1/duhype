<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductAdminController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('stockSizes')
            ->when($request->filled('busca'), function ($query) use ($request) {
                $term = $request->busca;
                $query->where('nome', 'like', "%{$term}%")->orWhere('marca', 'like', "%{$term}%");
            })
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product(['destaque' => false]);
        return view('admin.products.create', compact('product'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['product']['imagem'] = $this->resolveImage($request, $data['product']['imagem'] ?? null);
        $product = Product::create($data['product']);
        $this->syncStock($product, $data['stock']);

        return redirect()->route('admin.products.index')->with('success', 'Produto cadastrado.');
    }

    public function edit(Product $product)
    {
        $product->load('stockSizes');
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        $data['product']['imagem'] = $this->resolveImage($request, $data['product']['imagem'] ?? $product->imagem);
        $product->update($data['product']);
        $this->syncStock($product, $data['stock']);

        return redirect()->route('admin.products.index')->with('success', 'Produto atualizado.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produto removido.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'categoria' => ['required', 'string', 'max:100'],
            'marca' => ['required', 'string', 'max:100'],
            'imagem' => ['nullable', 'string', 'max:500'],
            'imagem_arquivo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif,svg', 'max:4096'],
            'destaque' => ['nullable', 'boolean'],
            'stock' => ['nullable', 'array'],
            'stock.*.tamanho' => ['nullable', 'string', 'max:10'],
            'stock.*.quantidade' => ['nullable', 'integer', 'min:0'],
            'stock.*.preco' => ['nullable', 'numeric', 'min:0'],
        ]);

        return [
            'product' => [
                'nome' => $data['nome'],
                'descricao' => $data['descricao'] ?? null,
                'categoria' => $data['categoria'],
                'marca' => $data['marca'],
                'imagem' => $data['imagem'] ?? null,
                'destaque' => $request->boolean('destaque'),
            ],
            'stock' => collect($data['stock'] ?? [])->filter(fn ($row) => filled($row['tamanho'] ?? null))->values()->all(),
        ];
    }

    private function resolveImage(Request $request, ?string $fallback): ?string
    {
        if (!$request->hasFile('imagem_arquivo')) {
            return $fallback;
        }

        $file = $request->file('imagem_arquivo');
        $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = $name.'-'.uniqid().'.'.$extension;
        $file->move(public_path('images/products/custom'), $filename);

        return 'images/products/custom/'.$filename;
    }

    private function syncStock(Product $product, array $stockRows): void
    {
        $product->stockSizes()->delete();
        foreach ($stockRows as $row) {
            $product->stockSizes()->create([
                'tamanho' => $row['tamanho'],
                'quantidade' => (int) ($row['quantidade'] ?? 0),
                'preco' => (float) ($row['preco'] ?? 0),
            ]);
        }
    }
}
