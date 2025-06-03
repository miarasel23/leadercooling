@extends('Frontend.master')

@section('body')
    <section class="pager-sec">
        <div class="container">
            <ul class="pager-info">
                <li><a href="#" title="">Home</a></li>
                <li><span>Product</span></li>
            </ul>
            <!--pager-info end-->
        </div>
    </section>
    <!---pager-sec end-->

    <div class="page-content p-0">
        <section class="block tp-100">
            <div class="container">
                <div class="service_single_page">
                    <div class="row">
                        <div class="col-lg-9 col-md-9 pull-right">
                            <div class="service-single-details">
                                <div class="service-single">
                                    <h4>Air cooled scroll chiller</h4>
                                    <div class="row col-md-12" style="margin-bottom: 20px">

                                        <div class="col-md-8" style="margin: 0 auto">
                                            <img src="{{ asset('Frontend/images/resources/Product/Air Cooled Scroll Chiller.jpg') }}"
                                                alt="" style="height: 250px; width: 100%" />
                                        </div>
                                    </div>
                                    <h2>Air cooled scroll chiller</h2>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <td class="table_type_td">Condition:</td>
                                                <td class="table_value_td">
                                                    Water Inlet/Qutlet : 12 deg. C/ 7 deg. C.
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Type:</td>
                                                <td class="table_value_td">Air Cooled</td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Place of Origin:</td>
                                                <td class="table_value_td">Bangladesh</td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Brand Name:</td>
                                                <td class="table_value_td">Leader</td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Capacity (TR):</td>
                                                <td class="table_value_td">3~100TR</td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Power:</td>
                                                <td class="table_value_td">3PH~380/415V~50Hz</td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Refrigerant:</td>
                                                <td class="table_value_td">R22/R407C/R404A/R134a</td>
                                            </tr>
                                            <tr>
                                                <td class="table_type_td">Warranty:</td>
                                                <td class="table_value_td">1 year</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <!--service-single end-->
                                <div class="service-svv">
                                    <div class="svv-img">
                                        <img src="{{ asset('Frontend/images/resources/vc.png') }}" alt="" />
                                    </div>
                                    <div class="svv-info">
                                        <h3>Peace of mind for you and your Industry.</h3>
                                        <p>
                                            Leader Engineering Cooling System Limited install with
                                            world class products in the field of HVACR with the
                                            technical support from world leaders like Bitzer –
                                            Germany, Copeland - USA, Carrier- USA, Emerson- USA,
                                            Hanbell- Taiwan, Schneider- France, Alfa Laval-Sweden,
                                            Samsung- Korea, HITACHI-Japan, BLUECOLD-India etc
                                        </p>
                                    </div>
                                    <!--svv-info end-->
                                </div>
                                <!--service-svv end-->
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 ful_wd pull-left">
                            <div class="side_bar">
                                <!--dvis end-->
                                <div class="contact_wd">
                                    <h3>Operation Office</h3>
                                    <ul>
                                        <li>
                                            <span><i class="fa fa-map-marker"></i></span>
                                            <h4>
                                                Road:30, House 432(4th Floor),Mohakhali DOHS, Dhaka
                                                1206
                                            </h4>
                                        </li>
                                        <li>
                                            <span><i class="fa fa-clock-o"></i></span>
                                            <h4>
                                                Saturday- Thursday <br />
                                                9:00 am - 6:00 pm
                                            </h4>
                                        </li>
                                        <li>
                                            <span><i class="fa fa-phone"></i></span>
                                            <h4>02-9833454<br />01711703279</h4>
                                        </li>
                                    </ul>
                                </div>
                                <!--contact_wd end-->
                                <div class="ht_form">
                                    <h3>Ask Question</h3>
                                    <form id="contactform" name="contactform" method="post" novalidate>
                                        <div id="success">
                                            <p>Your message was sent successfully!</p>
                                        </div>
                                        <div id="error">
                                            <p>
                                                Something went wrong, try refreshing and submitting
                                                the form again.
                                            </p>
                                        </div>
                                        <div class="input_field">
                                            <input type="text" name="name" placeholder="Your name" />
                                        </div>
                                        <div class="input_field">
                                            <input type="text" name="email" placeholder="Your e-mail" />
                                        </div>
                                        <div class="input_field">
                                            <textarea name="message" placeholder="Your question"></textarea>
                                        </div>
                                        <div class="submit_btn">
                                            <input type="submit" id="submit" name="submit" value="Ask Question" />
                                        </div>
                                    </form>
                                </div>
                                <!--ht_form end-->
                            </div>
                            <!--side_bar end-->
                        </div>
                    </div>
                </div>
                <!--service_single_page end-->
            </div>
        </section>
    </div>
    <!--page-content end-->
@endsection
