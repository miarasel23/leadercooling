@extends('admin.admin_dashboard')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
      font-family: 'Siyam Rupali', Arial, sans-serif;
      background: #fff;
    }
    .certificate {
      border: 5px solid #000;
      padding: 30px;
      margin: 30px auto;
      width: 800px;
      background-color: #f9f9f9;
    }
    .logo {
      width: 80px;
    }
    .header-text {
      text-align: center;
    }
    .title {
      font-size: 28px;
      font-weight: bold;
      margin: 20px 0;
      text-decoration: underline;
    }
    .content {
      font-size: 18px;
      margin-top: 20px;
      line-height: 1.8;
    }
    .signature {
      margin-top: 50px;
      text-align: right;
    }
    .footer {
      text-align: center;
      font-size: 14px;
      margin-top: 30px;
    }

    .qr-code {
            width: 100px;
        }
  </style>

@section('main-content')

		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<!--breadcrumb-->
				<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
					<div class="breadcrumb-title pe-3">Certificate</div>
					<div class="ps-3">
						<nav aria-label="breadcrumb">
							<ol class="breadcrumb mb-0 p-0">
								<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
								</li>
								<li class="breadcrumb-item active" aria-current="page">Certificate View</li>
							</ol>
						</nav>
					</div>
				</div>
				<!--end breadcrumb-->
				<div class="card">
					<div class="card-body">
						<div id="invoice">
							<div class="toolbar hidden-print">
								<div class="text-end">
									<button type="button" class="btn btn-dark"><i class="fa fa-print"></i> Print</button>
									<button type="button" class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> Export as PDF</button>
								</div>
								<hr/>
							</div>
							<div class="invoice overflow-auto">
                                <div class="certificate">
                                    <div class="text-center">
                                      <img src="../gov_logo/gov_logo.png" class="logo mb-2">
                                      <div class="header-text">
                                        <h5>গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</h5>
                                        <h6>ইউনিয়ন পরিষদ, [ইউনিয়নের নাম]</h6>
                                        <h6>উপজেলা: [উপজেলার নাম], জেলা: [জেলার নাম]</h6>
                                      </div>
                                      <div class="title">নাগরিক সনদ</div>
                                    </div>
                                
                                    <div class="content">
                                      এটি প্রত্যয়ন করা যাইতেছে যে, <strong>[পূর্ণ নাম]</strong>, পিতা: <strong>[পিতার নাম]</strong>, মাতা: <strong>[মায়ের নাম]</strong>, গ্রাম: <strong>[গ্রামের নাম]</strong>, পোস্ট: <strong>[পোস্ট অফিস]</strong>, থানা: <strong>[থানার নাম]</strong>, জেলা: <strong>[জেলার নাম]</strong> এই ইউনিয়নের একজন স্থায়ী বাসিন্দা।
                                
                                      <br><br>
                                      তাহার জাতীয় পরিচয়পত্র নম্বর: <strong>[NID নম্বর]</strong>।
                                
                                      <br><br>
                                      এই মর্মে তাহার/তাহারী অনুরোধক্রমে এই সনদ প্রদান করা হইল।
                                    </div>
                                
                                    <div class="signature">
                                      <p>__________________________</p>
                                      <p><strong>চেয়ারম্যান</strong></p>
                                      <p>[ইউনিয়নের নাম] ইউনিয়ন পরিষদ</p>
                                    </div>
                                
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?data=NagorikSonod123456&size=100x100" alt="QR Code" class="qr-code">
                                    <div class="footer">
                                    
                                      <p>তারিখ: [DD/MM/YYYY]</p>
                                      <p>ইস্যু নম্বর: [সনদ নম্বর]</p>
                                    </div>
                                  </div>
								<!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
								<div></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--end page wrapper -->

@endsection