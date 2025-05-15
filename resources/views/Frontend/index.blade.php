@extends('Frontend.master')

@section('body')

    <div class="banner-section">
      <div class="banner-slider">
        <div class="banner-slide">
          <img
            src="{{asset('Frontend/images/Product/Cooling Room.jpg')}}"
            alt=""
            style="height: 400px"
          />
          <!-- <div class="fig_text">
            <h3>Bringing Comfort to</h3>
            <h2>Your Home 24/7!</h2>
          </div> -->
          <!--fig_text end-->
        </div>
        <!--banner-slide end-->
        <div class="banner-slide">
          <img
            src="{{asset('Frontend')}}/images/resources/banner-img4.jpg"
            alt=""
            style="height: 400px"
          />
          <!-- <div class="fig_text">
            <h3>High-Quality Heating</h3>
            <h2>Installation & Repair</h2>
          </div> -->
          <!--fig_text end-->
        </div>
        <!--banner-slide end-->
        <div class="banner-slide">
          <img src="{{asset('Frontend')}}/images/Product/Ciler.jpg" alt="" style="height: 400px" />
          <!-- <div class="fig_text">
            <h3>Bringing Comfort to</h3>
            <h2>Your Home 24/7!</h2>
          </div> -->
          <!--fig_text end-->
        </div>
        <!--banner-slide end-->
        <div class="banner-slide">
          <img
            src="{{asset('Frontend')}}/images/Product/Colling Tower.jpg"
            alt=""
            style="height: 400px"
          />
          <!-- <div class="fig_text">
            <h3>High-Quality Heating</h3>
            <h2>Installation & Repair</h2>
          </div> -->
          <!--fig_text end-->
        </div>
        <!--banner-slide end-->
      </div>
      <!--banner-slider end-->
      <!-- <div class="fgt-logo">
        <img src="images/ft-logo.png" alt="" />
      </div> -->
      <!--fgt-logo end-->
      <div class="fig_sec" style="display: none"></div>
      <!--fig_sec end-->
    </div>
    <!--banner-section end-->

    <section class="serices_sec">
      <div class="container">
        <div class="service_sec_details">
          <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6 hlf-wdth full_wdth">
              <div class="service_details">
                <div class="svc_img">
                  <span class="svg_icon">
                    <i class="fa fa-location-arrow fa-2x"></i>
                  </span>
                </div>
                <div class="svss_info">
                  <h3>Operation Office</h3>
                  <p>
                    Road:30, House 432(4th Floor),Mohakhali DOHS, Dhaka 1206
                  </p>
                </div>
              </div>
              <!--service_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6 hlf-wdth full_wdth">
              <div class="service_details">
                <div class="svc_img">
                  <span class="svg_icon">
                    <i class="fa fa-location-arrow fa-2x"></i>
                  </span>
                </div>
                <div class="svss_info">
                  <h3>Registred Office</h3>
                  <p>100/1-A Sha Ali Bhag, Mirpur-1, Dhaka 1216.</p>
                </div>
              </div>
              <!--service_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-6 hlf-wdth full_wdth">
              <!-- style="border: 1 px solid #8a3c36; padding: 10 px 0 px ; background: #893b35;" -->
              <div class="service_details mag-b-0">
                <div class="svc_img">
                  <span class="svg_icon">
                    <i class="fa fa-location-arrow fa-2x"></i>
                  </span>
                </div>
                <div class="svss_info">
                  <h3>Business Office</h3>
                  <p>
                    Bangladesh Cold Storage Association Bhaban(Ground Floor) 38,
                    Puran Palton Dhaka-1000.
                  </p>
                </div>
              </div>
              <!--service_details end-->
            </div>
          </div>
        </div>
        <!--service_sec_details end-->
      </div>
    </section>
    <!--serices_sec end-->

    <section class="block service-block">
      <div class="container">
        <div class="sec-title">
          <h2>Our Product</h2>
        </div>
        <!--sec-title end-->
        <div class="servies_row active" id="cooling-services">
          <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/Product/Cooling Room.jpg"
                    alt="Water Cooled Screw Chiller"
                    title="Water Cooled Screw Chiller"
                  />
                </div>
                <h2>
                  <a href="{{route('product.details')}}" title="Water Cooled Screw Chiller"
                    >Cold Room Feons</a
                  >
                </h2>
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/resources/banner-img4.jpg"
                    alt="Water Cooled Screw Chiller"
                    title="Water Cooled Screw Chiller"
                  />
                </div>
                <h2>
                  <a href="{{route('product.details')}}" title="Water Cooled Screw Chiller"
                    >Cold Room Ammonia</a
                  >
                </h2>
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/resources/Product/Water Cooled Scroll Chiller.jpg"
                    alt=""
                  />
                </div>
                <h2>
                  <a
                    href="{{route('product.details')}}"
                    title="Water Cooled Scroll Chiller"
                    >Water Cooled Scroll Chiller</a
                  >
                </h2>
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}">
                <div class="servies_details">
                  <div class="servies_img">
                    <img src="{{asset('Frontend')}}/images/Product/Ciler.jpg" alt="" />
                  </div>
                  <h2>
                    <a
                      href="{{route('product.details')}}"
                      title="Air Conditioning System"
                      >Water Cooled Screw Chiller</a
                    >
                  </h2>
                </div>
              </a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/resources/Product/Air Cooled Scroll Chiller.jpg"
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
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/resources/Product/Air cooled screw chiller.jpg"
                    alt=""
                  />
                </div>
                <h2>
                  <a
                    href="{{route('product.details')}}"
                    title="Water Cooled Scroll Chiller"
                    >Air cooled Screw chiller</a
                  >
                </h2>
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/Product/Colling Tower.jpg"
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
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/resources/Product/Square Cooling Tower.jpg"
                    alt=""
                  />
                </div>
                <h2>
                  <a href="{{route('product.details')}}" title="Square Cooling Tower"
                    >Square Cooling Tower</a
                  >
                </h2>
              </div></a>
              <!--servies_details end-->
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
              <a href="{{route('product.details')}}"><div class="servies_details">
                <div class="servies_img">
                  <img
                    src="{{asset('Frontend')}}/images/resources/Product/Clean Room Inside.jpg"
                    alt=""
                  />
                </div>
                <h2>
                  <a href="{{route('product.details')}}" title="Square Cooling Tower">Clean Room</a>
                </h2>
              </div>
              <!--servies_details end-->
            </div></a>
          </div>
        </div>
        <div class="load-more">
          <a href="{{route('product')}}" title="" class="lnk_default"
            >all Products</a
          >
        </div>
      </div>
      <!--choose_services_sec end-->
    </section>

    <section class="block block less-gap rem_pb_0">
      <div class="fixed-bg" style="background-color: #e9e9e9"></div>
      <div class="container">
        <div class="why_us_sec">
          <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12">
              <div class="why_us">
                <h4>We are the best in our specialty</h4>
                <h3 class="sc-title">Why <span>Choose Us</span></h3>
                <ul class="proptz_list">
                  <li>
                    <div class="proptz_feature">
                      <div class="ppt">
                        <span class="ppt_icon">
                          <svg
                            version="1.1"
                            id="Capa_15"
                            xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink"
                            x="0px"
                            y="0px"
                            viewBox="0 0 372.96 372.96"
                            xml:space="preserve"
                          >
                            <g>
                              <g>
                                <path
                                  d="M133.04,128.128c-8.922-8.95-21.043-13.974-33.68-13.96c-26.311-0.007-47.646,21.316-47.653,47.627
                                  s21.316,47.646,47.627,47.653s47.646-21.316,47.653-47.627C146.99,149.185,141.973,137.065,133.04,128.128z"
                                />
                              </g>
                            </g>
                            <g>
                              <g>
                                <path
                                  d="M101.92,225.008h-5.08C43.411,225.14,0.132,268.42,0,321.848v6.84c0,3.756,3.044,6.8,6.8,6.8h185.12
                                  c3.756,0,6.8-3.044,6.8-6.8v-6.84C198.566,268.444,155.324,225.184,101.92,225.008z"
                                />
                              </g>
                            </g>
                            <g>
                              <g>
                                <path
                                  d="M340.64,60.568c-22.035-15.432-48.382-23.509-75.28-23.08c-26.898-0.429-53.245,7.648-75.28,23.08
                                  c-20,14.72-32.32,35.2-32.32,58c0.032,10.316,2.557,20.471,7.36,29.6c4.292,8.129,9.963,15.451,16.76,21.64l-17.08,35.48
                                  c-1.635,3.357-0.239,7.403,3.118,9.037c2.102,1.024,4.584,0.889,6.562-0.357l39.28-24.24c7.471,3.05,15.212,5.394,23.12,7
                                  c9.372,1.919,18.914,2.884,28.48,2.88c26.898,0.429,53.245-7.648,75.28-23.08c20-14.72,32.32-35.2,32.32-58
                                  C372.96,95.728,360.6,75.288,340.64,60.568z M316.372,107.636c-0.004,0.017-0.008,0.035-0.012,0.052h0
                                  c-0.266,1.185-0.846,2.277-1.68,3.16l-17.44,20l2.32,26.84c0.327,3.741-2.44,7.039-6.182,7.367
                                  c-1.307,0.114-2.619-0.152-3.778-0.767l-24.24-10.2l-24.8,10.52c-3.43,1.474-7.406-0.111-8.88-3.541
                                  c-0.446-1.039-0.625-2.173-0.52-3.299l2.32-26.84l-17.64-20.44c-2.443-2.853-2.11-7.145,0.743-9.588
                                  c0.823-0.705,1.803-1.203,2.857-1.452l26.2-6.08l13.88-22.88c1.924-3.225,6.098-4.28,9.323-2.357
                                  c0.969,0.578,1.779,1.388,2.357,2.357l13.8,22.96l26.2,6.08C314.867,100.339,317.183,103.969,316.372,107.636z"
                                />
                              </g>
                            </g>
                          </svg>
                        </span>
                      </div>
                      <!--ppt_icon end-->
                      <div class="ptz_info">
                        <h3>We Believe in Maintaining Solid Core Values</h3>
                        <p>
                          We base our business on honesty, integrity, teamwork,
                          and accountability, and that’s what our customers
                          expect from us.
                        </p>
                      </div>
                      <!--ptz_info end-->
                    </div>
                    <!--proptz_feature end-->
                  </li>
                  <li>
                    <div class="proptz_feature">
                      <div class="ppt">
                        <span class="ppt_icon">
                          <svg
                            version="1.1"
                            id="Capa_16"
                            xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink"
                            x="0px"
                            y="0px"
                            viewBox="0 0 512 512"
                            xml:space="preserve"
                          >
                            <g>
                              <g>
                                <circle cx="95.995" cy="64" r="64" />
                              </g>
                            </g>
                            <g>
                              <g>
                                <circle cx="415.995" cy="64" r="64" />
                              </g>
                            </g>
                            <g>
                              <g>
                                <circle cx="255.995" cy="64" r="64" />
                              </g>
                            </g>
                            <g>
                              <g>
                                <path
                                  d="M351.899,334.4l-14.56-145.568C335.707,172.384,322.011,160,305.531,160h-99.04c-16.512,0-30.208,12.384-31.84,28.8
                                l-14.56,145.6c-0.448,4.512,1.024,8.96,4.064,12.352c3.008,3.328,7.328,5.248,11.84,5.248h17.504l13.12,131.2
                                c1.632,16.384,15.36,28.8,31.872,28.8h35.04c16.512,0,30.208-12.416,31.84-28.8l13.12-131.2h17.504
                                c4.544,0,8.832-1.92,11.872-5.248C350.907,343.392,352.379,338.912,351.899,334.4z"
                                />
                              </g>
                            </g>
                            <g>
                              <g>
                                <path
                                  d="M140.475,368.288c-9.184-10.24-13.6-23.648-12.256-37.088l14.56-145.568c0.896-9.056,4.192-17.12,8.384-24.576
                                c-1.888-0.352-3.648-1.056-5.632-1.056h-99.04c-16.512,0-30.208,12.384-31.84,28.8L0.091,334.4
                                c-0.448,4.512,1.024,8.96,4.064,12.352C7.163,350.08,11.483,352,15.995,352h17.504l13.12,99.2
                                c1.632,16.384,15.36,28.8,31.872,28.8h35.04c16.512,0,30.208-12.416,31.84-28.8l9.6-72.512
                                C149.595,376.064,144.571,372.8,140.475,368.288z"
                                />
                              </g>
                            </g>
                            <g>
                              <g>
                                <path
                                  d="M511.899,334.336l-14.56-145.504C495.707,172.384,482.043,160,465.531,160h-99.04c-2.016,0-3.776,0.704-5.696,1.056
                                c4.192,7.456,7.488,15.52,8.384,24.576l14.56,145.568c1.376,13.312-3.008,26.816-12.064,36.896
                                c-4.16,4.576-9.248,7.872-14.624,10.528l9.6,72.512c1.632,16.416,15.328,28.8,31.84,28.8h35.04c16.512,0,30.208-12.416,31.84-28.8
                                l13.12-99.2h17.504c4.544,0,8.832-1.92,11.872-5.248C510.907,343.328,512.379,338.848,511.899,334.336z"
                                />
                              </g>
                            </g>
                          </svg>
                        </span>
                      </div>
                      <!--ppt_icon end-->
                      <div class="ptz_info">
                        <h3>We Treat Every Customer Like Family</h3>
                        <p>
                          We never think of the customer as the customer. We always put the customer first with our best service.
                        </p>
                      </div>
                      <!--ptz_info end-->
                    </div>
                    <!--proptz_feature end-->
                  </li>
                  <li>
                    <div class="proptz_feature">
                      <div class="ppt">
                        <span class="ppt_icon">
                          <svg
                            xmlns="http://www.w3.org/2000/svg"
                            height="512pt"
                            version="1.1"
                            viewBox="0 0 512.00001 512"
                            width="512pt"
                          >
                            <g id="surface1">
                              <path
                                d="M 497 36.953125 L 431.296875 36.953125 C 431.535156 29.675781 431.667969 22.355469 431.667969 15 C 431.667969 6.714844 424.949219 0 416.667969 0 L 95.335938 0 C 87.050781 0 80.335938 6.714844 80.335938 15 C 80.335938 22.355469 80.464844 29.675781 80.703125 36.953125 L 15 36.953125 C 6.714844 36.953125 0 43.667969 0 51.953125 C 0 119.164062 17.566406 182.574219 49.460938 230.507812 C 80.988281 277.894531 122.984375 305.074219 168.347656 307.71875 C 178.632812 318.910156 189.507812 328.035156 200.832031 334.996094 L 200.832031 401.664062 L 175.667969 401.664062 C 145.246094 401.664062 120.5 426.414062 120.5 456.832031 L 120.5 481.996094 L 119.433594 481.996094 C 111.148438 481.996094 104.433594 488.714844 104.433594 496.996094 C 104.433594 505.28125 111.148438 511.996094 119.433594 511.996094 L 392.566406 511.996094 C 400.851562 511.996094 407.566406 505.28125 407.566406 496.996094 C 407.566406 488.714844 400.851562 481.996094 392.566406 481.996094 L 391.5 481.996094 L 391.5 456.832031 C 391.5 426.414062 366.75 401.664062 336.332031 401.664062 L 311.167969 401.664062 L 311.167969 334.996094 C 322.492188 328.035156 333.363281 318.910156 343.648438 307.71875 C 389.015625 305.074219 431.007812 277.894531 462.539062 230.507812 C 494.433594 182.574219 512 119.164062 512 51.953125 C 512 43.667969 505.28125 36.953125 497 36.953125 Z M 74.4375 213.890625 C 48.128906 174.351562 32.671875 122.644531 30.316406 66.953125 L 82.378906 66.953125 C 87.789062 135.414062 103.859375 198.691406 128.976562 248.925781 C 132.976562 256.925781 137.160156 264.480469 141.5 271.601562 C 116.550781 262.179688 93.460938 242.484375 74.4375 213.890625 Z M 437.5625 213.890625 C 418.539062 242.484375 395.449219 262.179688 370.5 271.601562 C 374.84375 264.480469 379.023438 256.925781 383.023438 248.925781 C 408.140625 198.691406 424.207031 135.414062 429.621094 66.953125 L 481.683594 66.953125 C 479.328125 122.644531 463.871094 174.351562 437.5625 213.890625 Z M 437.5625 213.890625"
                              />
                            </g>
                          </svg>
                        </span>
                      </div>
                      <!--ppt_icon end-->
                      <div class="ptz_info">
                        <h3>We Believe in Setting the Standard Higher</h3>
                        <p>
                          We are determined to keep our customers happy with modernity.
                        </p>
                      </div>
                      <!--ptz_info end-->
                    </div>
                    <!--proptz_feature end-->
                  </li>
                </ul>
              </div>
              <!--why_us end-->
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12">
              <h3 style="margin-bottom: 20px">Find Us On Google Map</h3>
              <div class="mapouter">
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.1087637772243!2d90.39153601493362!3d23.77914098457519!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c110aee440e1%3A0x19e4238c2eb2a152!2sLeader%20Engineering%20Cooling%20System%20Limited!5e0!3m2!1sen!2sbd!4v1635759887605!5m2!1sen!2sbd"
                  width="600"
                  height="450"
                  style="border: 0"
                  allowfullscreen=""
                  loading="lazy"
                ></iframe>
              </div>
            </div>
          </div>
        </div>
        <!--why_us_sec end-->
      </div>
      <img src="{{asset('Frontend')}}/images/resources/bg3_3.jpg" alt="" class="btm_bg" />
    </section>

    <section class="block partners-sec">
      <div class="container">
        <div class="sec-title">
          <h4>Quality brands we trust</h4>
          <h2>Our Client</h2>
        </div>
        <!--sec-title end-->
        <div class="pt_carousel">
          <div class="pt-logo">
            <!-- <img src="images/resources/pt-logo1.png" alt="" /> -->
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header">Vaccine</h5>
              <img
                class="card-img-top"
                src="{{asset('Frontend')}}/images/resources/client/provitalogo.jpg"
                alt="Card image cap"
                style="height: 100px; width: auto"
              />
              <div class="card-body" style="background-color: #8a3c36">
                <h6 class="card-title">Provita Group</h6>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
          <div class="pt-logo">
            <!-- <img src="images/resources/pt-logo1.png" alt="" /> -->
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header">Fish / Meat</h5>
              <img
                class="card-img-top"
                src="{{asset('Frontend')}}/images/resources/client/madina-group.png"
                alt="Card image cap"
                style="height: 100px; width: auto"
              />
              <div class="card-body" style="background-color: #8a3c36">
                <h6 class="card-title">Modina Cold Storage</h6>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
          <div class="pt-logo">
            <!-- <img src="images/resources/pt-logo1.png" alt="" /> -->
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header">Fish / Meat</h5>
              <img
                class="card-img-top"
                src="{{asset('Frontend')}}/images/resources/pt-logo1.png"
                alt="Card image cap"
                style="height: 100px; width: auto"
              />
              <div class="card-body" style="background-color: #8a3c36">
                <h6 class="card-title">Sea Fish</h6>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
          <div class="pt-logo">
            <!-- <img src="images/resources/pt-logo1.png" alt="" /> -->
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header">Chicken</h5>
              <img
                class="card-img-top"
                src="{{asset('Frontend')}}/images/resources/client/titas.png"
                alt="Card image cap"
                style="height: 100px; width: auto"
              />
              <div class="card-body" style="background-color: #8a3c36">
                <h6 class="card-title">Titas Food & Agro</h6>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
          <div class="pt-logo">
            <!-- <img src="images/resources/pt-logo1.png" alt="" /> -->
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header">Others</h5>
              <img
                class="card-img-top"
                src="{{asset('Frontend')}}/images/resources/client/partex.png"
                alt="Card image cap"
                style="height: 100px; width: 80%"
              />
              <div class="card-body" style="background-color: #8a3c36">
                <h6 class="card-title">Partex Group</h6>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
          <div class="pt-logo">
            <!-- <img src="images/resources/pt-logo1.png" alt="" /> -->
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header">Others</h5>
              <img
                class="card-img-top"
                src="{{asset('Frontend')}}/images/resources/pt-logo1.png"
                alt="Card image cap"
                style="height: 100px; width: auto"
              />
              <div class="card-body" style="background-color: #8a3c36">
                <h6 class="card-title">Simanto Squire Market</h6>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
          <div class="pt-logo" style="display: none">
            <div class="card" style="width: 28rem">
              <h5 class="card-title card_header"></h5>
              <img class="card-img-top" src="images/resources/" alt="" />
              <div class="card-body">
                <h5 class="card-title"></h5>
              </div>
            </div>
          </div>
          <!--pt-logo end-->
        </div>
        <!--pt_carousel end-->
      </div>
    </section>
    <!--partners-sec end-->

@endsection
