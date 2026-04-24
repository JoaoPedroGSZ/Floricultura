@extends('layouts.app')

@section('title', 'Editar Flor')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card custom-card-form">
                <div class="card-header bg-transparent border-0 pt-4 px-4 text-center">
                    <h3 class="card-title mb-0">Editar Flor</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('flores.update', $flor->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="{{ $flor->nome }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="fornecedor" class="form-label">Fornecedor</label>
                            <input type="text" class="form-control" id="fornecedor" name="fornecedor"
                                value="{{ $flor->fornecedor }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="cor" class="form-label">Cor</label>
                            <input type="text" class="form-control" id="cor" name="cor" value="{{ $flor->cor }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="categoria" class="form-label">Categoria</label>
                            <input type="text" class="form-control" id="categoria" name="categoria"
                                value="{{ $flor->categoria }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <input type="text" class="form-control" id="descricao" name="descricao"
                                value="{{ $flor->descricao }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantidade" class="form-label">Quantidade</label>
                            <input type="number" class="form-control" id="quantidade" name="quantidade"
                                value="{{ $flor->quantidade }}" required>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Atualizar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection