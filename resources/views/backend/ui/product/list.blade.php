@extends('backend.layout')
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Product list</h1>
        <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
            For more information about DataTables, please visit the <a target="_blank"
                href="https://datatables.net">official DataTables documentation</a>.</p>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
                <strong>{{session('success')}}</strong>
                {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
            </div>
        @endif

        <!-- DataTales Example -->
        <div class="card shadow mb-4 fade show">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">All Product</h6>
                <div class="float-right">
                    <a href="{{ route('products.create')}}" class="btn btn-primary btn-sm float-right">Add Product</a>
                    <button class="btn btn-primary btn-sm mr-1" id="downloadbtn">Download List</button>
                </div>
                
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->price}}</td>
                                <td>{{ $item->stock }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ $item->brand->name }}</td>
                                <td>
                                    <a href="{{ route('products.show', $item->id) }}" class="btn btn-info btn-sm">View</a>
                                    <a href="{{ route('products.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('products.destroy', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this book ?');">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            
                            @endforeach
                            
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('downloadscript')
    $('#downloadbtn').on('click', function() {
    let data = [];

    // header row ကို Action column မပါအောင်ယူမယ်
    let headers = [];
    $('#dataTable thead tr th').each(function(index) {
    if (index !== 3) {
    headers.push($(this).text());
    }
    });
    data.push(headers);

    // body rows ကိုလည်း Action column မပါအောင် loop
    $('#dataTable tbody tr').each(function() {
    let rowData = [];
    $(this).find('td').each(function(index) {
    if (index !== 3) { // 3 = Action col index
    rowData.push($(this).text());
    }
    });
    data.push(rowData);
    });

    // JSON/Array → Sheet → Workbook
    var ws = XLSX.utils.aoa_to_sheet(data);
    var wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

    // Export to Excel
    XLSX.writeFile(wb, "Product_list.xlsx");
    });
@endsection