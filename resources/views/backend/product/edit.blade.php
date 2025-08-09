@extends('backend.master')

@section('content')
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h5 class="m-0 btn btn-primary"><a href="{{ route('product.index') }}" style="color: white;">Back
                                to
                                Category Dashbord</a></h5>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Category Info Update</li>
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
                                <h5 class="m-0">Category</h5>
                            </div>
                            <div class="card-body">


                                <form action="{{ route('product.update', $product->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="name">Product Name:</label>
                                                <input type="text" name="name" id="name"
                                                    value="{{ old('name', $product->name) }}" class="form-control"
                                                    placeholder="Enter Product Name">
                                                @error('name')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="quantity">Quantity : </label>
                                                <input type="text" name="quantity" id="quantity"
                                                    value="{{ old('quantity', $product->quantity) }}" class="form-control"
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
                                                    value="{{ old('short_description', $product->short_description) }}"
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
                                                    value="{{ old('long_description', $product->long_description) }}"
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
                                                <input type="text" name="price" id="price"
                                                    value="{{ old('price', $product->price) }}" class="form-control"
                                                    placeholder="Enter Product Price" name="price">
                                                @error('price')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="sale_price">Sale Price : </label>
                                                <input type="text" name="sale_price" id="sale_price"
                                                    value="{{ old('sale_price', $product->sale_price) }}"
                                                    class="form-control" placeholder="Enter Long Description">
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
                                                <select name="status" class="form-control" id="status">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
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
                                                        <option value="{{ $brand->id }}"
                                                            {{ $brand->id == $product->brand_id ? 'selected' : '' }}>
                                                            {{ $brand->brand }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('brand_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>



                                    <div class="row">
                                        {{-- Category --}}
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="category_id">Select Category</label>
                                                <select class="form-control" name="category_id" id="category_id">
                                                    <option value="" selected disabled>--Choose Category--</option>
                                                    @foreach ($categories as $cat)
                                                        <option value="{{ $cat->id }}"
                                                            {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                                            {{ $cat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Subcategory --}}
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="subcategory_id">Select Subcategory</label>
                                                <select class="form-control" name="subcategory_id" id="subcategory_id">
                                                    <option value="" disabled>--Choose Subcategory--</option>
                                                    @foreach ($subcategories as $subcat)
                                                        <option value="{{ $subcat->id }}"
                                                            {{ $subcat->id == $product->subcategory_id ? 'selected' : '' }}>
                                                            {{ $subcat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('subcategory_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        {{-- Childcategory --}}
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="childcategory_id">Select Childcategory</label>
                                                <select class="form-control" name="childcategory_id"
                                                    id="childcategory_id">
                                                    <option value="" disabled>--Choose Childcategory--</option>
                                                    @foreach ($childcategories as $childcat)
                                                        <option value="{{ $childcat->id }}"
                                                            {{ $childcat->id == $product->childcategory_id ? 'selected' : '' }}>
                                                            {{ $childcat->child_cat_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('childcategory_id')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="feature_image">Select Feature Image: </label>
                                                <input type="file" name="feature_image" class="dropify"
                                                    data-default-file="url_of_your_file" />
                                                {{-- <input type="file" name="feature_image" id="feature_image"
                                                    class="form-control"> --}}
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="gallery_image">Select Gallery Image: </label>
                                                <input type="file" name="gallery_image[]" multiple class="dropify"
                                                    data-default-file="url_of_your_file" />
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

@endsection


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        // যখন Category সিলেক্ট হবে, তখন Subcategory লোড হবে
        $('#category_id').on('change', function() {
            let categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: '/get-subcategories/' + categoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let options =
                            '<option value="" disabled selected>--Choose Subcategory--</option>';
                        $.each(data, function(key, subcat) {
                            options +=
                                `<option value="${subcat.id}">${subcat.name}</option>`;
                        });
                        $('#subcategory_id').html(options);
                        $('#childcategory_id').html(
                            '<option value="" disabled selected>--Choose Childcategory--</option>'
                        );
                    }
                });
            } else {
                $('#subcategory_id').html(
                    '<option value="" disabled selected>--Choose Subcategory--</option>');
                $('#childcategory_id').html(
                    '<option value="" disabled selected>--Choose Childcategory--</option>');
            }
        });

        //   Subcategory সিলেক্ট হবে, তখন Childcategory লোড হবে
        $('#subcategory_id').on('change', function() {
            let subcategoryId = $(this).val();
            if (subcategoryId) {
                $.ajax({
                    url: '/get-childcategories/' + subcategoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let options =
                            '<option value="" disabled selected>--Choose Childcategory--</option>';
                        $.each(data, function(key, childcat) {
                            options +=
                                `<option value="${childcat.id}">${childcat.child_cat_name}</option>`;
                        });
                        $('#childcategory_id').html(options);
                    }
                });
            } else {
                $('#childcategory_id').html(
                    '<option value="" disabled selected>--Choose Childcategory--</option>');
            }
        });

    });
</script>
