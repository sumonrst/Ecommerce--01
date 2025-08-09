@extends('backend.master')

@section('content')
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h5 class="m-0 btn btn-primary"><a href="{{ route('post.index') }}" style="color: white;">Back
                                to Posts  </a></h5>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Post Info Update</li>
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
                                <h5 class="m-0">Post</h5>
                            </div>
                            <div class="card-body">


                                <form action="{{ route('post.update', $post->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="name">Post Title:</label>
                                                <input type="text" name="title" id="title" value="{{ old('name', $post->title) }}" class="form-control"
                                                    placeholder="Enter Post title">
                                                @error('title')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="excerpt">Excerpt : </label>
                                                    <textarea class="form-control" name="excerpt" id="excerpt">{{ old('description', $post->excerpt) }}</textarea>
                                                @error('excerpt')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="description">Description : </label>
                                                    <textarea class="form-control" name="description" id="description">{{ old('description', $post->content) }}</textarea>
                                                @error('description')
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
                                                            {{ $cat->id == $post->category_id ? 'selected' : '' }}>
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
                                                            {{ $subcat->id == $post->subcategory_id ? 'selected' : '' }}>
                                                            {{ $subcat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('subcategory_id')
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

                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                @foreach ($tags as $tag)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="tags[]" id="tag{{ $tag->id }}" value="{{ $tag->id }}" {{ in_array($tag->id, $post_tags) ? 'checked' : '' }}>
                                                    <label for="tag{{ $tag->id }}" class="form-check-label">{{ $tag->name }}</label>
                                                </div>
                                                @endforeach
                                                @error('excerpt')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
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
