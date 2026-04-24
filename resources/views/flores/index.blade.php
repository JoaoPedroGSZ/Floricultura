@extends('layouts.app')

@section('title', 'Flores')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Flores</h1>
        <a href="{{ route('flores.create') }}" class="btn btn-primary">Adicionar Flor</a>
    </div>

    <div class=" card custom-table">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Fornecedor</th>
                        <th>Categoria</th>
                        <th>Quantidade</th>
                        <th>Estoque Mínimo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($flores as $flor)
                        <tr>
                            <td>{{ $flor->nome }}</td>
                            <td>{{ $flor->fornecedor }}</td>
                            <td>{{ $flor->categoria }}</td>
                            <td>{{ $flor->quantidade }}</td>
                            <td>{{ $flor->estoque_minimo }}</td>
                            <td>
                                <a href="{{ route('flores.edit', $flor->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                <form action="{{ route('flores.destroy', $flor->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Tem certeza que deseja excluir esta flor?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection