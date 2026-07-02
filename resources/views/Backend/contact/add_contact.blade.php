@extends('admin.admin_dashboard')

@section('main-content')

		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center m b-3">
					<div class="breadcrumb-title pe-3">Add Contact</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Add Contact</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--meta title and meta description start-->
                <div class="container">
					<div class="main-body">
						<div class="row">
							<div class="col-lg-10">
								<div class="card">
									<div class="card-body">
                                        <form id="myForm" method="post" action="{{route('update.contact.meta')}}" enctype="multipart/form-data">
                                            @csrf
                                        <div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Select Page</h6>
											</div>
                                            <div class="col-sm-9 text-secondary">
                                                <select class="form-select" name="page" required>
                                                    <option value="home">Home</option>
                                                    <option value="about">About Us</option>
                                                    <option value="product">Product</option>
                                                    <option value="contact">Contact Us</option>
                                                </select>
                                            </div>
										</div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Canonical</h6>
                                            </div>
                                            <div class="form-group col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="canonical" placeholder="Add Canonical" required />
                                            </div>
                                        </div>

                                         <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0">Meta Title</h6>
                                            </div>
                                            <div class="form-group col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="meta_title" placeholder="Add Meta Title" required/>
                                            </div>
                                        </div>
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Meta Description</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												<textarea type="text" class="form-control" rows="10" name="meta_description" placeholder="Add Meta Description" required></textarea>
											</div>
										</div>


										<div class="row">
											<div class="col-sm-3"></div>
											<div class="col-sm-9 text-secondary">
												<input type="submit" class="btn btn-primary px-4" value="Save"/>
											</div>
										</div>
                                    </form>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>
				<!--meta title and meta description end-->
				<!--end breadcrumb-->
				<div class="container">
					<div class="main-body">
						<div class="row">
							<div class="col-lg-10">
								<div class="card">
									<div class="card-body">
                                        <form id="myForm" method="post" action="{{route('update.contact.us')}}" enctype="multipart/form-data">
                                            @csrf

                                        <input type="hidden" name="id" value="{{$get_contact->id}}">
										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Title</h6>
											</div>
											<div class="form-group col-sm-9 text-secondary">
												<input type="text" class="form-control" name="title" value="{{$get_contact->title}}"/>
											</div>
										</div>

										<div class="row mb-3">
											<div class="col-sm-3">
												<h6 class="mb-0">Description</h6>
											</div>
											<div class="col-sm-9 text-secondary">
												<textarea type="text" class="form-control" rows="10" name="description">{{$get_contact->description}}</textarea>
											</div>
										</div>
										<div class="row">
											<div class="col-sm-3"></div>
											<div class="col-sm-9 text-secondary">
												<input type="submit" class="btn btn-primary px-4" value="Save Changes"/>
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
@endsection
