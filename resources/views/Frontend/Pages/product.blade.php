@extends('Frontend.master')

@section('body')

    <section class="pager-sec">
      <div class="container">
        <ul class="pager-info">
          <li><a href="{{route('home.index')}}" title="">Home</a></li>
          <li><span>Product</span></li>
        </ul>
        <!--pager-info end-->
      </div>
    </section>
    <!---pager-sec end-->

    <div class="page-content p-0">
      <section class="block tp-100 service-page">
        <div class="container">
          <div class="sec-title">
            <h2>Our Prouct</h2>
          </div>
          <!--sec-title end-->
          <div class="servies_page">
            <!--tabs_list end-->
            <div class="servies_row active" id="cooling-services">
              <div class="row">
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/Product/Cooling Room.jpg')}}"
                          alt="Water Cooled Screw Chiller"
                          title="Water Cooled Screw Chiller"
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Water Cooled Screw Chiller"
                          >Freon Cold Room</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/banner-img4.jpg')}}"
                          alt="Water Cooled Screw Chiller"
                          title="Water Cooled Screw Chiller"
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Water Cooled Screw Chiller"
                          >Ammonia Cold Room</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/Water Cooled Scroll Chiller.jpg')}}"
                          alt="Water Cooled Scroll Chiller"
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Heat Exchanger"
                          >Water Cooled Scroll Chiller</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img src="{{asset('Frontend/images/Product/Ciler.jpg')}}" alt="" />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Air Conditioning System"
                          >Water Cooled Screw Chiller</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}">
                    <div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/Air Cooled Scroll Chiller.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Air cooled screw chiller"
                          >Air cooled Scroll chiller</a
                        >
                      </h2>
                    </div>
                  </a>
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/Air cooled screw chiller.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Water Cooled Scroll Chiller"
                          >Air Cooled Screw chiller</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/Product/Colling Tower.jpg')}}"
                          alt="Water Cooled Screw Chiller"
                          title="Water Cooled Screw Chiller"
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Water Cooled Screw Chiller"
                          >Round Cooling Tower</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/Square Cooling Tower.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="Square Cooling Tower"
                          >Square Cooling Tower</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/Clean Room Inside.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a href="{{route('product.details')}}" title="Square Cooling Tower">Clean Room </a>
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/hvac_system.jpg')}}"
                          alt="Water Cooled Screw Chiller"
                          title="HVAC System"
                        />
                      </div>
                      <h2>
                        <a href="{{route('product.details')}}" title="HVAC System"
                          >HVAC System</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}">
                    <div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/VRFSystem.jpg')}}"
                          alt="Water Cooled Screw Chiller"
                          title="VRF Air Conditioning System"
                        />
                      </div>
                      <h2>
                        <a
                          href="{{route('product.details')}}"
                          title="VRF Air Conditioning System"
                          >VRF Air Conditioning System</a
                        >
                      </h2>
                    </div>
                  </a>
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/plate-type-heat-exchanger-500x500.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a href="{{route('product.details')}}" title="Heat Exchanger"
                          >Heat Exchanger</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images//resources/Product/Wall Exhust fan.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a href="{{route('product.details')}}" title="Air Conditioning System"
                          >Ventilation System</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img src="{{asset('Frontend/images/resources/Product/Pump.jpeg')}}" alt="" />
                      </div>
                      <h2>
                        <a href="{{route('product.details')}}" title="Air cooled screw chiller">Pump</a>
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                  <a href="{{route('product.details')}}"
                    ><div class="servies_details">
                      <div class="servies_img">
                        <img
                          src="{{asset('Frontend/images/resources/Product/ammonia spears parts.jpg')}}"
                          alt=""
                        />
                      </div>
                      <h2>
                        <a href="{{route('product.details')}}" title="Water Cooled Scroll Chiller"
                          >Spare Parts</a
                        >
                      </h2>
                    </div></a
                  >
                  <!--servies_details end-->
                </div>
              </div>
            </div>
            <!--servies_row end-->
            <!--servies_row end-->
          </div>
          <!--servies_page end-->
        </div>
      </section>
    </div>
    <!--page-content end-->

@endsection
