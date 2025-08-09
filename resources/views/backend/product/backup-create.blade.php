@extends('backend.master')

@section('content')
    <div class="content-wrapper" style="min-height: 391px;">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Product Form</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Product Form</li>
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
                                <h5 class="m-0">Enter Product</h5>
                            </div>
                            <div class="card-body">

                                <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="name">Product Name:</label>
                                                <input type="text" name="name" id="name" class="form-control"
                                                    placeholder="Enter Product Name">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="quantity">Quantity : </label>
                                                <input type="text" name="quantity" id="quantity" class="form-control"
                                                    placeholder="Enter Product quantity">
                                                @error('price')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="short_description">Short Description : </label>
                                                <input type="text" name="short_description" id="short_description"
                                                    class="form-control" placeholder="Enter Short Description"
                                                    name="short_description">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="long_description">Long Description : </label>
                                                <input type="text" name="long_description" id="long_description"
                                                    class="form-control" placeholder="Enter Long Description"
                                                    name="long_description">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="price">Price : </label>
                                                <input type="text" name="price" id="price" class="form-control"
                                                    placeholder="Enter Product Price" name="price">
                                                @error('price')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="sale_price">Sale Price : </label>
                                                <input type="text" name="sale_price" id="sale_price" class="form-control"
                                                    placeholder="Enter Long Description">
                                                @error('sale_price')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="status">Status : </label>
                                                <input type="text" name="status" id="status" class="form-control"
                                                    placeholder="Enter Product status" name="price">
                                                @error('status')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="brand_id">Brand</label>
                                                <select class="form-control" name="brand_id">
                                                    <option disabled="" selected="">--Chose Brands--</option>
                                                    @foreach ($brands as $brand)
                                                        <option value="{{ $brand->id }}">{{ $brand->brand }}</option>
                                                    @endforeach
                                                </select>
                                                @error('brand_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="category_id">Select Category</label>
                                                <select class="form-control" name="category_id" id="subcategory_id">
                                                    <option disabled="" selected="">--Chose Category--</option>
                                                    @foreach($categories as $cat)
                                                        @php
                                                            $subcats = DB::table('sub_categories')->where('category_id', $cat->id)->get();
                                                        @endphp
                                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                        @foreach ($subcats as $subcat)
                                                            <option value="{{ $subcat->id }}">--{{ $subcat->name }}</option>
                                                        @endforeach

                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="category_id">Select SubCategory</label>
                                                <select class="form-control" name="category_id">
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="category_id">Select Child Category</label>
                                                <select class="form-control" name="childcategory" id="childcategory">
                                                    {{-- @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                    @endforeach --}}
                                                </select>
                                                @error('category_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="feature_image">Select Feature Image: </label>
                                                <input type="file" class="dropify" data-default-file="url_of_your_file" />
                                                {{-- <input type="file" name="feature_image" id="feature_image"
                                                    class="form-control"> --}}
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="gallery_image">Select Gallery Image: </label>
                                                <input type="file" class="dropify" data-default-file="url_of_your_file" />
                                                {{-- <input type="file" id="gallery_image" name="gallery_image[]" multiple
                                                    class="form-control"> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <br><br>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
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
@endsection





<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
    // Load Subcategories when Category selected
    $('#category_id').on('change', function() {
      var categoryId = $(this).val();
      if (categoryId) {
        $.ajax({
          url: '/get-subcategories/' + categoryId,
          type: 'GET',
          dataType: 'json',
          success: function(data) {
            $('#subcategory_id').empty().append('<option value="">-- Choose Subcategory --</option>');
            $('#childcategory_id').empty().append('<option value="">-- Choose Childcategory --</option>'); // reset childcategory
            $.each(data, function(key, subcat) {
              $('#subcategory_id').append('<option value="'+ subcat.id +'">'+ subcat.name +'</option>');
            });
          }
        });
      }
    });

    // Load Childcategories when Subcategory selected
    $('#subcategory_id').on('change', function() {
      var subcategoryId = $(this).val();
      if (subcategoryId) {
        $.ajax({
          url: '/get-childcategories/' + subcategoryId,
          type: 'GET',
          dataType: 'json',
          success: function(data) {
            $('#childcategory_id').empty().append('<option value="">-- Choose Childcategory --</option>');
            $.each(data, function(key, childcat) {
              $('#childcategory_id').append('<option value="'+ childcat.id +'">'+ childcat.name +'</option>');
            });
          }
        });
      }
    });
  });
</script>


