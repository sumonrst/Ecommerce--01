@extends('backend.master')

@section('content')
    <div class="content-wrapper" style="min-height: 391px;">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h5 class="m-0 btn btn-primary">
                            <a href="{{ route('childcategories.index') }}" style="color: white;">Back to Category Dashbord</a>
                        </h5>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Child Category Info Update</li>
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
                                <h5 class="m-0">Child Category</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('childcategories.update', $childcategories->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label>Select Category</label>
                                        <select name="category_id" class="form-control">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ $cat->id == $childcategories->category_id ? 'selected' : '' }}>
                                                    {{ $cat->name }}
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
                                            @foreach ($subcategories as $subcat)
                                            <option value="{{ $subcat->id }}" {{ $subcat->id == $childcategories->subcategory_id ? 'selected' : '' }}>
                                                {{ $subcat->name }}
                                            @endforeach
                                        </select>
                                        @error('subcategory_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="child_cat_name">Child Category:</label>
                                        <input type="text" name="child_cat_name" id="child_cat_name" value="{{ old('name', $childcategories->child_cat_name) }}" class="form-control"
                                            placeholder="Enter Child Category Name">
                                        <span id="name-error" class="text-danger"></span>
                                        @error('child_cat_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>


                                    <button type="submit" class="btn btn-primary">Update</button>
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
