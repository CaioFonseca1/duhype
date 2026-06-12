@extends('layouts.app')
@section('title', 'Novo produto | DU.HYPE')
@section('content')
<section class="section narrow">
    <div class="section-heading"><span class="eyebrow">Admin</span><h1>Novo produto</h1></div>
    <form method="POST" action="{{ route('admin.products.store') }}" class="panel" enctype="multipart/form-data">
        @include('admin.products._form')
    </form>
</section>
@endsection
