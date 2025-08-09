@extends('backend.master')

@section('content')

        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Product Page</h1>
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
                            <li class="breadcrumb-item active">Product Page</li>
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
                                    <h5 class="m-0">Product</h5>
                                    <a href="{{ route('post.create') }}" class="btn btn-primary">+ Add New</a>
                                    {{-- <button class="btn btn-primary" data-toggle="modal" data-target="#productmodal"> + Add
                                        New
                                    </button> --}}
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Image</th>
                                            <th>Post Title</th>
                                            <th>Categories</th>
                                            <th>Author</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($blogposts->count() > 0)
                                        @foreach ($blogposts as $key => $blogpost)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td><img src="{{ asset($blogpost->featured_image) }}"
                                                style="width: 135px;height: 75px;margin: 0 auto;display: flex;"
                                                alt="">
                                            </td>
                                            <td>{{ $blogpost->title }}</td>
                                            <td>{{ $blogpost->category_name }}</td>
                                            <td>{{ $blogpost->content }}</td>
                                            <td>{{ $blogpost->user_name }}</td>
                                            <td>{{ $blogpost->created_at }}</td>
                                            <td>{{ $blogpost->status }}</td>
                                            <td>
                                                <a href="{{ route('post.edit', $blogpost->id) }}" class="btn btn-success"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="{{ route('post.destroy', $blogpost->id) }}" method="POST" style="display:inline;">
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
                                                <td colspan="12" >
                                                    <h5 class="text-center">No Post found</h5>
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




    <!-- Book Modal Start-->

    <div class="modal fade" id="productmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="" method="POST" enctype="multipart/form-data" id="regForm">
                    @csrf

                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                            <label>Product Name</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                {{-- @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach --}}
                            </select>
                        </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                            <label>Product Name</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                {{-- @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach --}}
                            </select>
                        </div>
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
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



    <style>
        .is-invalid {
            border-color: #dc3545;
        }
    </style>
@endsection
