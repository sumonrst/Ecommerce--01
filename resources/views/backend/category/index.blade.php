@extends('backend.master')

@section('content')

        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Category Page</h1>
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
                            <li class="breadcrumb-item active">Category Page</li>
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
                                    <h5 class="m-0">Category</h5>
                                    {{-- <a href="{{ route('bdbook.create') }}" class="btn btn-primary">create student</a> --}}
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#categorymodal"> + Add
                                        New
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>SI No</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th>Description</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($categorys as $key => $category)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $category->name }}</td>
                                                <td>{{ $category->slug }}</td>
                                                <td>{{ $category->description }}</td>
                                                <td>
                                                    <a href="{{ route('category.edit', $category->id) }}" class="btn btn-success"><i class="fa-solid fa-pen-to-square"></i></a>
                                                    <form action="{{ route('category.destroy', $category->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger" type="submit"><i
                                                            class="fa-solid fa-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach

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

    <div class="modal fade" id="categorymodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add New Category</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data" id="regForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="name">Category Name:</label>
                            <input type="text" name="name" id="name" class="form-control"
                                placeholder="Enter Category Name">
                            <span id="name-error" class="text-danger"></span>
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="cat_description">Category Description :</label>
                            {{-- <input type="text" name="cat_description" id="cat_description" class="form-control"
                                placeholder="Enter Category Description"> --}}
                            <textarea class="form-control" name="cat_description" id="cat_description" placeholder="Enter Category Description"></textarea>
                            @error('cat_description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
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
  $(document).ready(function () {
    $('#regForm').on('submit', function (e) {
      let isValid = true;

      // আগের error ক্লিয়ার করা
      $('#f_name').removeClass('is-invalid');
      $('#f_name').next('.text-danger').remove();

      $('#l_name').removeClass('is-invalid');
      $('#l_name').next('.text-danger').remove();

      $('#b_description').removeClass('is-invalid');
      $('#b_description').next('.text-danger').remove();

      let fName = $('#f_name').val().trim();
      let lName = $('#l_name').val().trim();
      let description = $('#b_description').val().trim();

      if (fName === '') {
        $('#f_name').addClass('is-invalid');
        $('#f_name').after('<span class="text-danger">তোমার ফার্স্ট  নাম দিতে ভুলে গেছো </span>');
        isValid = false;
      }
      if (lName === '') {
        $('#l_name').addClass('is-invalid');
        $('#l_name').after('<span class="text-danger">তোমার লাস্ট নাম দিতে ভুলে গেছো </span>');
        isValid = false;
      }

      if(description ===''){
        $('#b_description').addClass('is-invalid');
        $('#b_description').after('<span class="text-danger">তোমার েসক্রিপশন নাম দিতে ভুলে গেছো </span>');
      }

      if (!isValid) {
        e.preventDefault(); // সাবমিট বন্ধ করা
      }
    });
  });
</script> --}}


    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // AJAX check on keyup
            $('#name').on('keyup', function() {
                let name = $(this).val();
                $('#name-error').text('');

                if (name.length > 0) {
                    $.ajax({
                        url: '{{ route('category.checkName') }}',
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
