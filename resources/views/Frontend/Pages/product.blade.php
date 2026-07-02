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
                <li><a href="{{ route('home.index') }}" title="">Home</a></li>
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
                            @foreach ($all_product as $Item)
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                                    <a href="{{ url('product/details/'.$Item->id) }}">
                                        <div class="servies_details">
                                            <div class="servies_img">
                                                <img src="{{ asset('upload/product/'.$Item->Product_Image) }}"
                                                    alt="Water Cooled Screw Chiller" title="Water Cooled Screw Chiller" />
                                            </div>
                                            <h2>
                                                <a href="{{ url('product/details/'.$Item->id) }}"
                                                    title="Water Cooled Screw Chiller">{{$Item->product_name}}</a>
                                            </h2>
                                        </div>
                                    </a>
                                    <!--servies_details end-->
                                </div>
                            @endforeach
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
