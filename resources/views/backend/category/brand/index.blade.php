@extends('backend.master')

@section('content')
    <div class="content-wrapper" style="min-height: 391px;">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Brand Page</h1>
                        <div class="error_message">
                            @if (session('success'))
                                <div
                                    style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border: 1px solid #c3e6cb;">
                                    {{ session('success') }}
                                </div>
                            @endif
                        </div>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Brand Page</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">

                    <!-- /.col-md-6 -->
                    <div class="col-lg-12">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <h5 class="m-0">Brand</h5>
                                    {{-- <a href="{{ route('bdbook.create') }}" class="btn btn-primary">create student</a> --}}
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#brandmodal"> + Add
                                        New
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Brand Name</th>
                                            <th>Slug</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($brands->count() > 0)


                                        @foreach ($brands as $key => $brand)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $brand->brand }}</td>
                                            <td>{{ $brand->brand_slug }}</td>
                                            <td>
                                                <a href="{{ route('brand.edit', $brand->id) }}" class="btn btn-success"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="{{ route('brand.destroy', $brand->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger" type="submit"><i
                                                            class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach

                                        @else
                                            <tr>
                                                <td colspan="5" >
                                                    <h5 class="text-center">No tags found</h5>
                                                </td>
                                            </tr>
                                        @endif

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- /.col-md-6 -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content -->
    </div>



    <!-- Book Modal Start-->

    <div class="modal fade" id="brandmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('brand.store', ) }}" method="POST" enctype="multipart/form-data" id="regForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="brand_name">Brand Name: </label>
                            <input type="text" name="brand_name" id="brand_name" class="form-control"
                                placeholder="Enter Brand Name">
                                <span id="name-error" class="text-danger"></span>
                                @error('brand_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>







    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // AJAX check on keyup
            $('#name').on('keyup', function() {
                let name = $(this).val();
                $('#name-error').text('');

                if (name.length > 0) {
                    $.ajax({
                        url: '{{ route('subcategory.checkName') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            name: name
                        },
                        success: function(response) {
                            if (response.exists) {
                                $('#name-error').text('এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে।');
                                $('#submitBtn').prop('disabled', true);
                            } else {
                                $('#name-error').text('');
                                $('#submitBtn').prop('disabled', false);
                            }
                        }
                    });
                } else {
                    $('#name-error').text('');
                    $('#submitBtn').prop('disabled', false);
                }
            });
        });
    </script> --}}


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // AJAX check on keyup
            $('#brand_name').on('keyup', function() {
                let brand_name = $(this).val();
                $('#name-error').text('');

                if (brand_name.length > 0) {
                    $.ajax({
                        url: '{{ route('brand.checkName') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            brand_name: brand_name // only input field name
                        },
                        success: function(response) {
                            if (response.exists) {
                                $('#name-error').text('এই নামটি ইতিমধ্যেই ব্যবহৃত হয়েছে।');
                                $('#submitBtn').prop('disabled', true);
                            } else {
                                $('#name-error').text('');
                                $('#submitBtn').prop('disabled', false);
                            }
                        }
                    });
                } else {
                    $('#name-error').text('');
                    $('#submitBtn').prop('disabled', false);
                }
            });
        });
    </script>




    <style>
        .is-invalid {
            border-color: #dc3545;
        }
        .text-danger{
            border-color: #dc3545;
        }
    </style>
@endsection
