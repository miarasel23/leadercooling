@extends('Frontend.master')
@if (!empty($meta))
    @section('title')
        {{ $meta->meta_title }}
    @endsection

    @section('meta_description')
        {{ $meta->meta_description }}
    @endsection

    @section('canonical')
        {{ $meta->canonical }}
    @endsection
@endif
@section('body')
    <section class="pager-sec">
        <div class="container">
            <ul class="pager-info">
                <li><a href="#" title="">Home</a></li>
                <li><span>Contact Us</span></li>
            </ul>
            <!--pager-info end-->
        </div>
    </section>
    <!---pager-sec end-->
    <!--address-01-full end-->
    @foreach ($office_location_address as $Item)
        <section class="map-full container">
            <h4 style="text-align: center;padding: 10px 10px;">{{$Item->office_name}}</h4>
            <div class="row">
                <div class="mapouter col-md-5">
                    <iframe id="gmap_canvas3"
                        src="{{$Item->map_src}}"></iframe>
                </div>
                <div class="mp_contact_info col-md-7">
                    <div class="container">
                        <div class=" mp_contact_info_details">
                            <div class="col-md-12"
                                style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                                <div class="cpt_info">
                                    <span class="cpt_icon"><i class="fa fa-map-marker"></i></span>
                                    <div class="cppt">
                                        <span>Address:</span>
                                        <h3>{{$Item->office_address}}</h3>
                                    </div>
                                </div>
                                <!--cpt_info end-->
                            </div>
                            <div class="col-md-12"
                                style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                                <div class="cpt_info">
                                    <span class="cpt_icon"><i class="fa fa-envelope"></i></span>
                                    <div class="cppt">
                                        <span>E-mail:</span>
                                        <h3>{{$Item->email_address}}</h3>
                                        <h3>{{$Item->email_address2}}</h3>
                                    </div>
                                </div>
                                <!--cpt_info end-->
                            </div>
                            <div class="col-md-12"
                                style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                                <div class="cpt_info">
                                    <span class="cpt_icon"><i class="fa fa-phone"></i></span>
                                    <div class="cppt">
                                        <span>Phone:</span>
                                        <h3>{{$Item->phone_number}}</h3>
                                        <h3>{{$Item->telephone_phone_number}}</h3>
                                    </div>
                                </div>
                                <!--cpt_info end-->
                            </div>
                        </div>
                        <!--mp_contact_info_details end-->
                    </div>
                </div>
                <!--mp_contact_info end-->
        </section>
    @endforeach

    <!--address-01-full end-->

    <!--address-01-full end-->
    {{-- <section class="map-full container">
      <h4 style="text-align: center;padding: 10px 10px;">Our Operation Office</h4>
      <div class="row">
        <div class="mapouter col-md-5">
          <iframe
            id="gmap_canvas3"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.1087637772243!2d90.39153601493362!3d23.77914098457519!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c110aee440e1%3A0x19e4238c2eb2a152!2sLeader%20Engineering%20Cooling%20System%20Limited!5e0!3m2!1sen!2sbd!4v1635759887605!5m2!1sen!2sbd"
          ></iframe>
        </div>
        <div class="mp_contact_info col-md-7">
          <div class="container">
            <div class=" mp_contact_info_details">
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-map-marker"></i></span>
                  <div class="cppt">
                    <span>Address:</span>
                    <h3>Road:30, House 432(4th Floor),Mohakhali DOHS, Dhaka 1206</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-envelope"></i></span>
                  <div class="cppt">
                    <span>E-mail:</span>
                    <h3>info@leadercooling.com</h3>
                    <h3>furkan@leadercooling.com</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-phone"></i></span>
                  <div class="cppt">
                    <span>Phone:</span>
                    <h3>01711703279, 01911556280</h3>
                    <h3>02-9833454</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
          </div>
          <!--mp_contact_info_details end-->
        </div>
      </div>
      <!--mp_contact_info end-->
    </section> --}}
    <!--address-01-full end-->

    <!--address-02-full end-->
    {{-- <section class="map-full container">
      <h4 style="text-align: center;padding: 10px 10px;">Our Registred Office</h4>
      <div class="row">
        <div class="mapouter col-md-5">
          <iframe id="gmap_canvas3"
           src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3650.569193524752!2d90.35331888789725!3d23.79835060075851!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755c0e87fce86e9%3A0xf624db2e5d036622!2s1%20Shah%20Alibag%20Road%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1637395289327!5m2!1sen!2sbd" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        <div class="mp_contact_info col-md-7">
          <div class="container">
            <div class=" mp_contact_info_details">
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-map-marker"></i></span>
                  <div class="cppt">
                    <span>Address:</span>
                    <h3>100/1-A Sha Ali Bhag, Mirpur-1, Dhaka 1216.</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-envelope"></i></span>
                  <div class="cppt">
                    <span>E-mail:</span>
                    <h3>service@leadercooling.com</h3>
                    <h3>forhad@leadercooling.com</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-phone"></i></span>
                  <div class="cppt">
                    <span>Phone:</span>
                    <h3>02-55076042</h3>
                    <h3>01911604916</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
          </div>
          <!--mp_contact_info_details end-->
        </div>
      </div>
      <!--mp_contact_info end-->
    </section> --}}
    <!--address-02-full end-->

    <!--address-03-full end-->
    {{-- <section class="map-full container">
      <h4 style="text-align: center;padding: 10px 10px;">Our Business Office</h4>
      <div class="row">
        <div class="mapouter col-md-5">
          <iframe
            id="gmap_canvas3"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.424308345028!2d90.40991111493274!3d23.732243984598334!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8f61b2e9245%3A0x53829191f8f11a4e!2sBangladesh%20Cold%20Storage%20Association!5e0!3m2!1sen!2sbd!4v1635759843047!5m2!1sen!2sbd"
          ></iframe>
        </div>
        <div class="mp_contact_info col-md-7">
          <div class="container">
            <div class=" mp_contact_info_details">
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-map-marker"></i></span>
                  <div class="cppt">
                    <span>Address:</span>
                    <h3>Bangladesh Cold Storage Association Bhaban(Ground Floor) 38, Puran Palton Dhaka-1000.</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-envelope"></i></span>
                  <div class="cppt">
                    <span>E-mail:</span>
                    <h3>sell@leadercooling.com</h3>
                    <h3>nasir@leadercooling.com</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-phone"></i></span>
                  <div class="cppt">
                    <span>Phone:</span>
                    <h3>01817339545-7</h3>
                    <h3>01711703279</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
          </div>
          <!--mp_contact_info_details end-->
        </div>
      </div>
      <!--mp_contact_info end-->
    </section> --}}
    <!--address-03-full end-->

    <!--address-03-full end-->
    {{-- <section class="map-full container">
      <h4 style="text-align: center;padding: 10px 10px;">Our Factory</h4>
      <div class="row">
        <div class="mapouter col-md-5">
          <iframe
            id="gmap_canvas3"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4350.238950652662!2d90.7453826140799!3d23.52889325835591!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x375451630fda76b7%3A0x727e72c574f11fcf!2sLeader%20engineering%20cooling%20system%20limited%20Manufacturing%20Plant!5e0!3m2!1sen!2sbd!4v1744953440564!5m2!1sen!2sbd"
          ></iframe>

        </div>
        <div class="mp_contact_info col-md-7">
          <div class="container">
            <div class=" mp_contact_info_details">
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-map-marker"></i></span>
                  <div class="cppt">
                    <span>Address:</span>
                    <h3>Dhakargaon, Hasanpur College, Daudkandi - 3516, Cumilla, Bangladesh</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-envelope"></i></span>
                  <div class="cppt">
                    <span>E-mail:</span>
                    <h3>sell@leadercooling.com</h3>
                    <h3>nasir@leadercooling.com</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
              <div class="col-md-12" style="margin-bottom: 10px ; background: #c4b7b7; padding: 19px 0px ; width: 50%; margin-left: 5%;">
                <div class="cpt_info">
                  <span class="cpt_icon"><i class="fa fa-phone"></i></span>
                  <div class="cppt">
                    <span>Phone:</span>
                    <h3>01817339545-7</h3>
                    <h3>01711703279</h3>
                  </div>
                </div>
                <!--cpt_info end-->
              </div>
          </div>
          <!--mp_contact_info_details end-->
        </div>
      </div>
      <!--mp_contact_info end-->
    </section> --}}

    <div class="page-content p-0">
        <div class="container">
            <section class="getin_touch block">
                <div class="row">
                    <div class="col-lg-4 col-md-4">
                        <div class="gettouch_text">
                            @foreach ($GetData as $data)
                                <h3 class="sc-title">{{ $data->title }}</span></h3>
                                <p>
                                    {{ $data->description }}
                                </p>
                            @endforeach

                            @php
                                $social_media = App\Models\SocialMedia::first();
                            @endphp
                            <h4>Follow us:</h4>
                            <ul class="social_lnks">
                                <li>
                                    <a href="{{$social_media->facebook_link}}" title=""><i
                                            class="fa fa-facebook"></i></a>
                                </li>
                                <li>
                                    <a href="{{$social_media->twitter_link}}" title=""><i class="fa fa-twitter"></i></a>
                                </li>
                                <li>
                                    <a href="{{$social_media->instagram_link}}" title=""><i class="fa fa-instagram"></i></a>
                                </li>
                            </ul>
                        </div>
                        <!--gettouch_text end-->
                    </div>
                    <div class="col-lg-8 col-md-8">
                        <div class="question_sec">
                            <form id="contactform" name="contactform" method="post"
                                action="{{ route('store.contact.info') }}">

                                @csrf

                                <div id="success">
                                    <p>Your message was sent successfully!</p>
                                </div>
                                <div id="error">
                                    <p>
                                        Something went wrong, try refreshing and submitting the
                                        form again.
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="input_field">
                                            <input type="text" name="user_name" placeholder="Your name" />
                                        </div>
                                        <!--input_field end-->
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input_field">
                                            <input type="number" name="phone_number" placeholder="Phone" />
                                        </div>
                                        <!--input_field end-->
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="input_field">
                                            <input type="email" name="email_address" placeholder="Your e-mail" />
                                        </div>
                                        <!--input_field end-->
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="input_field">
                                            <textarea name="question" placeholder="Your question"></textarea>
                                        </div>
                                        <!--input_field end-->
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="submit_btn">
                                            <input type="submit" id="submit" name="submit" value="Send Message" />
                                        </div>
                                        <!--submit_btn end-->
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!--question-sec end-->
                    </div>
                </div>
            </section>
            <!--getin_touch end-->
        </div>
    </div>
    <!--page-content end-->
@endsection
