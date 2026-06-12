@extends('layouts.app')
@section('title', 'Editar produto | DU.HYPE')
@section('content')
<section class="section narrow">
    <div class="section-heading"><span class="eyebrow">Admin</span><h1>Editar produto</h1></div>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" class="panel" enctype="multipart/form-data">
        @method('PUT')
        @include('admin.products._form')
    </form>
</section>
@endsection
