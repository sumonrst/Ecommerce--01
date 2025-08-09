@extends('backend.master')

@section('content')

        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Child Category Page</h1>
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
                            <li class="breadcrumb-item active">Child Category Page</li>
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
                                    <h5 class="m-0">Child Category</h5>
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
                                            <th>Category Name</th>
                                            <th>Sub CatName</th>
                                            <th>Child CatName</th>
                                            <th>Slug</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($childcategories as $key => $childcat)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $childcat->cat_name }}</td>
                                            <td>{{ $childcat->subcat_name }}</td>
                                            <td>{{ $childcat->child_cat_name }}</td>
                                            <td>{{ $childcat->child_cat_slug }}</td>
                                            <td>
                                                <a href="{{ route('childcategories.edit', $childcat->id) }}" class="btn btn-success"><i
                                                        class="fa-solid fa-pen-to-square"></i></a>
                                                <form action="{{ route('childcategories.destroy', $childcat->id) }}" method="POST" style="display:inline;">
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
                <form action="{{ route('childcategories.store', ) }}" method="POST" enctype="multipart/form-data" id="regForm">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Select Category</label>
                            <select name="category_id" class="form-control">
                                <option value="">Select Category</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Select SubCategory</label>
                            <select name="subcategory_id" class="form-control">
                                <option value="">Select SubCategory</option>
                                @foreach($subcategories as $subcat)
                                    <option value="{{ $subcat->id }}">{{ $subcat->name }}</option>
                                @endforeach
                            </select>
                            @error('subcategory_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="child_cat_name">Child Category:</label>
                            <input type="text" name="child_cat_name" id="child_cat_name" class="form-control"
                                placeholder="Enter Child Category Name">
                                <span id="name-error" class="text-danger"></span>
                                @error('child_cat_name')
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


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $('#category_select').change(function() {
            var category_id = $(this).val();
            if (category_id) {
                // Make an Ajax request to get subcategories
                $.ajax({
                    url: '/get-subcategories/' + category_id, // You'll need to define this route
                    type: "GET",
                    dataType: "json",
                    success: function(data) {
                        if (data.length > 0) {
                            // If subcategories exist, show the field and populate options
                            $('#subcategory_field').show();
                            $('#subcategory_select').empty().append('<option value="">Select SubCategory</option>');
                            $.each(data, function(key, value) {
                                $('#subcategory_select').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                        } else {
                            // If no subcategories, hide the field
                            $('#subcategory_field').hide();
                            $('#subcategory_select').empty().append('<option value="">Select SubCategory</option>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Error fetching subcategories:", error);
                        $('#subcategory_field').hide(); // Hide on error
                    }
                });
            } else {
                // If no category is selected, hide the subcategory field
                $('#subcategory_field').hide();
                $('#subcategory_select').empty().append('<option value="">Select SubCategory</option>');
            }
        });
    });
</script>



    <style>
        .is-invalid {
            border-color: #dc3545;
        }
    </style>
@endsection
