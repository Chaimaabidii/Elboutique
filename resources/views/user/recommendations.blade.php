{{-- resources/views/recommendations.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-center text-success">🛍️ Produits Recommandés pour Vous</h2>

    <div class="row">
        @forelse ($recommended_products as $product)
            <div class="mb-4 col-md-4">
                <div class="border-0 shadow-sm card h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Produit #{{ $product->product_id }}</h5>
                        <p class="card-text">Popularité : <strong>{{ $product->popularity }}</strong></p>
                        <a href="{{ url('/shop/product/' . $product->product_id) }}" class="mt-2 btn btn-outline-primary btn-sm">
                            Voir le produit
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center col-12">
                <div class="alert alert-info">
                    Aucun produit recommandé pour le moment.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
