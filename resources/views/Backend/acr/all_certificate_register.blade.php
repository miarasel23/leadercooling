@extends('admin.admin_dashboard')

@section('main-content')

		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">

              <h6 class="mb-0 text-uppercase">Multi Certificate Registration</h6>
              <hr/>
             <div class="card">
                 <div class="card-body">
                     <div class="mb-4">
                         <label for="single-select-field" class="form-label">Basic single Certificate</label>
                         <select class="form-select" id="single-select-field" data-placeholder="Choose one thing">
                             <option selected disabled>select certificate name</option>
                             <option>Reactive</option>
                             <option>Solution</option>
                             <option>Conglomeration</option>
                             <option>Algoritm</option>
                             <option>Holistic</option>
                         </select>
                     </div>
                 </div>
             </div>
			  <!--start stepper one-->
			  <div class="col">
				<div class="card">
					<div class="card-body">
						<ul class="nav nav-pills mb-3" role="tablist">
							<li class="nav-item" role="presentation">
								<a class="nav-link active" data-bs-toggle="pill" href="#birth-registration" role="tab" aria-selected="true">
									<div class="d-flex align-items-center">
										{{-- <div class="tab-icon"><i class='bx bx-home font-18 me-1'></i>
										</div> --}}
										<div class="tab-title"><b>জন্ম নিবন্ধনের মাধ্যমে</b></div>
									</div>
								</a>
							</li>
							<li class="nav-item" role="presentation">
								<a class="nav-link" data-bs-toggle="pill" href="#national-identity-card-registration" role="tab" aria-selected="false">
									<div class="d-flex align-items-center">
										{{-- <div class="tab-icon"><i class='bx bx-user-pin font-18 me-1'></i>
										</div> --}}
										<div class="tab-title"><b>জাতীয় পরিচয়পত্রের মাধ্যমে</b></div>
									</div>
								</a>
							</li>
							<li class="nav-item" role="presentation">
								<a class="nav-link" data-bs-toggle="pill" href="#general-registration" role="tab" aria-selected="false">
									<div class="d-flex align-items-center">
										{{-- <div class="tab-icon"><i class='bx bx-microphone font-18 me-1'></i>
										</div> --}}
										<div class="tab-title"><b>সাধারণ নিবন্ধন</b></div>
									</div>
								</a>
							</li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
							<div class="tab-pane fade show active" id="birth-registration" role="tabpanel">
								<div class="row">
									<div class="col-xl-12 mx-auto">
										<div class="card">
											<div class="card-body p-4">
												<form class="row g-3 needs-validation" novalidate>

													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">জন্ম নিবন্ধন নম্বর <span class="text-danger">*</span></label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="জন্ম নিবন্ধন নম্বর" required>
														<div class="invalid-feedback">
															জন্ম নিবন্ধন নম্বর আবশ্যক!
														  </div>
													</div>										
													<div class="col-md-4">
														<label for="bsValidation10" class="form-label">জন্ম তারিখ <span class="text-danger">*</span></label>
														<select id="bsValidation11" class="form-select" required>
															<option selected disabled value>বছর</option>
															<option>One</option>
															<option>Two</option>
															<option>Three</option>
														</select>
														<div class="invalid-feedback">
															বছর আবশ্যক!
														</div>
													</div>
													<div class="col-md-4">
														<label for="bsValidation11" class="form-label">মাস <span class="text-danger">*</span></label>
														<select id="bsValidation11" class="form-select" required>
															<option selected disabled value>মাস</option>
															<option>One</option>
															<option>Two</option>
															<option>Three</option>
														</select>
														<div class="invalid-feedback">
															মাস আবশ্যক!
														 </div>
													</div>
													<div class="col-md-4">
														<label for="bsValidation12" class="form-label">দিন <span class="text-danger">*</span></label>
														<select id="bsValidation11" class="form-select" required>
															<option selected disabled value>দিন</option>
															<option>One</option>
															<option>Two</option>
															<option>Three</option>
														</select>
														<div class="invalid-feedback">
															দিন আবশ্যক!
														</div>
													</div>
													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">মোবাইল নম্বর <span class="text-danger">*</span></label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="মোবাইল নম্বর" required>
														<div class="invalid-feedback">
															মোবাইল নম্বর আবশ্যক!
														  </div>
													</div>
													<div class="col-md-12">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" id="bsValidation14" required>
															<label class="form-check-label" for="bsValidation14">আমি প্রত্যয়ন সিস্টেমের তথ্য অ্যাক্সেস নীতিমালা সাথে একমত</label>
															<div class="invalid-feedback">
																You must agree before submitting.
															  </div>
														</div>
													</div>
													<div class="col-md-12">
														<div class="d-md-flex d-grid align-items-center gap-3">
															<button type="submit" class="btn btn-primary px-4">নিবন্ধন করুন</button>
															<button type="reset" class="btn btn-light px-4">রিসেট করুন</button>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
								</div>
								<!--end row-->
							</div>
							<div class="tab-pane fade" id="national-identity-card-registration" role="tabpanel">
								<div class="row">
									<div class="col-xl-12 mx-auto">
										<div class="card">
											<div class="card-body p-4">
												<form class="row g-3 needs-validation" novalidate>

													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">জাতীয় পরিচয়পত্র নম্বর <span class="text-danger">*</span></label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="জাতীয় পরিচয়পত্র নম্বর" required>
														<div class="invalid-feedback">
															জাতীয় পরিচয়পত্র নং আবশ্যক!
														  </div>
													</div>										
													<div class="col-md-4">
														<label for="bsValidation10" class="form-label">জন্ম তারিখ <span class="text-danger">*</span></label>
														<select id="bsValidation11" class="form-select" required>
															<option selected disabled value>বছর</option>
															<option>One</option>
															<option>Two</option>
															<option>Three</option>
														</select>
														<div class="invalid-feedback">
															বছর আবশ্যক!
														</div>
													</div>
													<div class="col-md-4">
														<label for="bsValidation11" class="form-label">মাস <span class="text-danger">*</span></label>
														<select id="bsValidation11" class="form-select" required>
															<option selected disabled value>মাস</option>
															<option>One</option>
															<option>Two</option>
															<option>Three</option>
														</select>
														<div class="invalid-feedback">
															মাস আবশ্যক!
														 </div>
													</div>
													<div class="col-md-4">
														<label for="bsValidation12" class="form-label">দিন <span class="text-danger">*</span></label>
														<select id="bsValidation11" class="form-select" required>
															<option selected disabled value>দিন</option>
															<option>One</option>
															<option>Two</option>
															<option>Three</option>
														</select>
														<div class="invalid-feedback">
															দিন আবশ্যক!
														</div>
													</div>
													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">মোবাইল নম্বর <span class="text-danger">*</span></label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="মোবাইল নম্বর" required>
														<div class="invalid-feedback">
															মোবাইল নম্বর আবশ্যক!
														  </div>
													</div>
													<div class="col-md-12">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" id="bsValidation14" required>
															<label class="form-check-label" for="bsValidation14">আমি প্রত্যয়ন সিস্টেমের তথ্য অ্যাক্সেস নীতিমালা সাথে একমত</label>
															<div class="invalid-feedback">
																You must agree before submitting.
															  </div>
														</div>
													</div>
													<div class="col-md-12">
														<div class="d-md-flex d-grid align-items-center gap-3">
															<button type="submit" class="btn btn-primary px-4">নিবন্ধন করুন</button>
															<button type="reset" class="btn btn-light px-4">রিসেট করুন</button>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
								</div>
								<!--end row-->
							</div>
							<div class="tab-pane fade" id="general-registration" role="tabpanel">
								<div class="row">
									<div class="col-xl-12 mx-auto">
										<div class="card">
											<div class="card-body p-4">
												<form class="row g-3 needs-validation" novalidate>

													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">নাম (ইংরেজিতে) <span class="text-danger">*</span></label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="নাম (ইংরেজিতে)" required>
														<div class="invalid-feedback">
															নাম (ইংরেজিতে) আবশ্যক!
														  </div>
													</div>
													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">নাম (বাংলায়)</label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="নাম (বাংলায়)" required>
														{{-- <div class="invalid-feedback">
															নাম (বাংলায়)
														  </div> --}}
													</div>
													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">ই-মেইল ঠিকানা</label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="ই-মেইল ঠিকানা" required>
														{{-- <div class="invalid-feedback">
															ই-মেইল ঠিকানা
														  </div> --}}
													</div>
													<div class="col-md-12">
														<label for="bsValidation3" class="form-label">মোবাইল নম্বর <span class="text-danger">*</span></label>
														<input type="text" class="form-control" id="bsValidation3" placeholder="মোবাইল নম্বর" required>
														<div class="invalid-feedback">
															মোবাইল নম্বর আবশ্যক!
														  </div>
													</div>
													<div class="col-md-12">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" id="bsValidation14" required>
															<label class="form-check-label" for="bsValidation14">Agree to terms and conditions</label>
															<div class="invalid-feedback">
																You must agree before submitting.
															  </div>
														</div>
													</div>
													<div class="col-md-12">
														<div class="d-md-flex d-grid align-items-center gap-3">
															<button type="submit" class="btn btn-primary px-4">নিবন্ধন করুন</button>
															<button type="reset" class="btn btn-light px-4">রিসেট করুন</button>
														</div>
													</div>
												</form>
											</div>
										</div>
									</div>
								</div>
								<!--end row-->
							</div>
						</div>
					</div>
				</div>
			</div>
				<!--end stepper one-->

			</div>
		</div>
		<!--end page wrapper -->

@endsection
