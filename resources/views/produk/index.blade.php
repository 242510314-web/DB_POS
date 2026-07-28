@extends('layouts.app')

@section('title', 'Produk')

@section('content')

@include('layouts.navbar')

<h1>Halaman Produk</h1>

@can('create', App\Models\Produk::class)
<a href="{{ route('produk.create') }}" method="GET" class="btn btn-primary mb-3">create</a>
@endcan

<form action="{{ route('produk.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            value=""
            class="form-control"
            placeholder="Search nama produk"
        >
        <button class="btn btn-outline-secondary" type="submit">
            Search
        </button>
    </div>
</form>

<table class="table">
    <thead>
    <tr>
        <th scope="col">#</th>
        <th scope="col">User</th>
        <th scope="col">Foto</th>
        <th scope="col">Nama</th>
        <th scope="col">Harga Beli</th>
        <th scope="col">Harga Jual</th>
        <th scope="col">Stok</th>
        <th scope="col">Aksi</th>
    </tr>
    </thead>

    <tbody>

    @forelse ($products as $product)

    <tr>

        <th scope="row">
            {{ $products->firstItem() + $loop->index }}
        </th>

        <td>
            {{ $product->user->name }}
        </td>

        <td>
            <img src="{{ asset('storage/'.$product->foto) }}"
            width="100"
            class="img-thumbnail">
        </td>

        <td>
            {{ $product->nama }}
        </td>

        <td>
            {{ $product->harga_beli }}
        </td>

        <td>
            {{ $product->harga_jual }}
        </td>

        <td>
            {{ $product->stok }}
        </td>

        <td class="d-flex gap-1">

            @can('update', $product)

            <a href="{{ route('produk.edit', $product) }}" 
            class="btn btn-warning">
                Edit
            </a>

            @endcan

            ||

            @can('delete', $product)

            <form action="{{ route('produk.destroy', $product) }}" 
            method="POST" 
            class="d-inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger" 
                onclick="return confirm('Apakah anda yakin akan menghapus user ini?')">
                    Hapus
                </button>

            </form>

            @endcan

        </td>

    </tr>

    @empty

    <tr>
        <td colspan="8">
            <h1>Data tidak tersedia.</h1>
        </td>
    </tr>

    @endforelse

    </tbody>

</table>


{{ $products->links() }}



<style>

/* Background halaman */
body {
    background: linear-gradient(135deg, #eef6ff, #dbeafe);
    min-height: 100vh;
}


/* Judul */
h1 {
    color: #3b82f6;
    font-weight: 700;
}



/* Tombol Create */
.btn-primary {
    background: #6ea8fe;
    border: none;
    border-radius: 25px;
    padding: 10px 25px;
    box-shadow: 0 5px 15px rgba(110,168,254,0.3);
    transition: 0.3s;
}


.btn-primary:hover {
    background: #4f8cff;
    transform: translateY(-2px);
}



/* Search */
.input-group {
    background: white;
    padding: 5px;
    border-radius: 30px;
    box-shadow: 0 5px 20px rgba(100,150,255,0.15);
}


.input-group .form-control {
    border: none;
    border-radius: 25px 0 0 25px;
    padding: 12px 20px;
}


.input-group .form-control:focus {
    box-shadow: none;
}


.btn-outline-secondary {
    border: none;
    background: #e0edff;
    color: #3b82f6;
    border-radius: 0 25px 25px 0;
    padding: 10px 25px;
}


.btn-outline-secondary:hover {
    background: #6ea8fe;
    color: white;
}



/* Tabel */
.table {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(59,130,246,0.15);
}


.table thead {
    background: #dbeafe;
    color: #2563eb;
}


.table thead th {
    padding: 15px;
}


.table tbody td,
.table tbody th {
    padding: 15px;
    vertical-align: middle;
}


.table tbody tr {
    transition: 0.3s;
}


.table tbody tr:hover {
    background: #f0f7ff;
}



/* Foto */
.img-thumbnail {
    border: 3px solid #dbeafe;
    border-radius: 15px;
    padding: 5px;
    box-shadow: 0 5px 15px rgba(100,150,255,0.2);
}



/* Tombol Edit */
.btn-warning {
    background: #93c5fd;
    border: none;
    color: white;
    border-radius: 20px;
    padding: 7px 18px;
}


.btn-warning:hover {
    background: #60a5fa;
    color: white;
}



/* Tombol Hapus */
.btn-danger {
    border-radius: 20px;
    padding: 7px 18px;
}



/* Pagination */
.pagination {
    margin-top: 20px;
}


.pagination .page-link {
    color: #3b82f6;
    border-radius: 10px;
    margin: 0 3px;
}


.pagination .active .page-link {
    background: #6ea8fe;
    border-color: #6ea8fe;
}


</style>


@endsection