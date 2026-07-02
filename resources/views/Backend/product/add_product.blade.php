@extends('admin.admin_dashboard')

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
@section('main-content')
    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center m b-3">
                <div class="breadcrumb-title pe-3">Add Product</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Add Product</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="container">
                <div class="main-body">
                    <div class="row">
                        <div class="col-lg-10">
                            <div class="card">
                                <div class="card-body">
                                    <form id="myForm" method="post" action="{{ route('store.product') }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Product Name</h6>
                                            </div>
                                            <div class="form-group col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="product_name" required/>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Product Image</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="file" class="form-control" name="Product_Image"
                                                    id="image" required/>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0"></h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <img id="showImage" src="{{ url('upload/no_image.jpg') }}"
                                                    alt="Product_Image" style="width: 100px; hight:100px;">
                                            </div>
                                        </div>
                                        <input type="hidden" class="form-control" name="product_multi_image" id="image"
                                            multiple />
                                        {{-- <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Product Multi Image</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="file" class="form-control" name="product_multi_image"
                                                    id="image" multiple />
                                            </div>
                                        </div> --}}
                                        {{-- <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0"></h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <img id="showImage" src="{{ url('upload/no_image.jpg') }}"
                                                    alt="Product_Image" style="width: 100px; hight:100px;">
                                            </div>
                                        </div> --}}

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Product Description</h6>
                                            </div>
                                            <div class="form-group col-sm-9 text-secondary">
                                                <textarea type="text" class="form-control"  name="product_description" id="editor"></textarea>
                                            </div>
                                        </div>


                                          <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Canonical</h6>
                                            </div>
                                            <div class="form-group col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="canonical" placeholder="Add Canonical"  />
                                            </div>
                                        </div>

                                         <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Meta Title</h6>
                                            </div>
                                            <div class="form-group col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="meta_title" placeholder="Add Meta Title" />
                                            </div>
                                        </div>
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Meta Description</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												<textarea type="text" class="form-control" rows="10" name="meta_description" placeholder="Add Meta Description"></textarea>
											</div>
										</div>

                                        <div class="row">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="submit" class="btn btn-primary px-4" value="Save Changes" />
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end page wrapper -->

    {{-- image show --}}
    <script>
        $(document).ready(function() {
            $('#image').change(function(e) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#showImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });
        });
    </script>
    {{-- form valiedtion
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myForm').validate({
                rules: {
                    brand_name: {
                        required: true,
                    },
                },
                messages: {
                    brand_name: {
                        required: 'Please Enter Brand Name',
                    },
                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
            });
        });
    </script> --}}
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endsection
