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


    <div class="page-content p-0">
         <section class="block service-block">
            <div class="container">
                <div class="sec-title">
                    <h2>PHOTO GALLERY</h2>
                </div>

                <div class="servies_row active" id="cooling-services">
                    <div class="row">
                        @foreach ($files as $item)
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                                <a href="{{ asset('Frontend/PhotoGellary/HomePage/' . $item) }}" data-lightbox="gallery" data-title="Full Image">
                                    <div class="servies_details">
                                        <div class="servies_img">
                                            <img src="{{ asset('Frontend/PhotoGellary/HomePage/' . $item) }}" alt="Gallery Image" class="img-fluid" />
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach

                            @foreach ($photos as $item)
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-6 full_wdth">
                                    @if ($item['type'] === 'image')
                                        <!-- Image -->
                                        <a href="{{ asset($item['path']) }}" data-fancybox="gallery" data-caption="Image">
                                            <div class="servies_details">
                                                <div class="servies_img">
                                                    <img src="{{ asset($item['path']) }}" alt="Gallery Image" class="img-fluid" />
                                                </div>
                                            </div>
                                        </a>
                                    @else
                                        <!-- Video -->
                                        <a href="{{ asset($item['path']) }}" data-fancybox="gallery" data-caption="Video">
                                            <div class="servies_details">
                                                <div class="servies_img position-relative">
                                                    <!-- Thumbnail -->
                                                    <img src="https://leadercooling.com/Frontend/images/logo2.png" alt="Video Thumbnail" class="img-fluid" />

                                                    <!-- Play icon overlay -->
                                                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%, -50%);">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="white">
                                                            <circle cx="12" cy="12" r="10" fill="rgba(0,0,0,0.5)"/>
                                                            <polygon points="10,8 16,12 10,16" fill="white"/>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    @endif
                                </div>
                            @endforeach

                    </div>
                </div>
            </div>
        </section>

    </div>
    <!--page-content end-->
@endsection
