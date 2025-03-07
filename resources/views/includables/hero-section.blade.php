<!-- Banner Section -->
<section class="banner-section" style="background-image:url({{asset('landing/images/background/1.jpg')}});">
    <div style="position: absolute;top: 0;left: 0;width: 100%;height: 100%;background-color: rgba(0, 0, 32, 0.5);z-index: -1;"></div>
    <div class="auto-container">
        <div class="row clearfix">

            <!-- Content Column -->
            <div class="content-column col-lg-7 col-md-12 col-sm-12">
                <div class="inner-column">
                    <div class="title">Real Estate</div>
                    <h1>Find homes <br> for sale or rent in your <br> area</h1>
                </div>
            </div>

            <!-- Form Column -->
            <div class="form-column col-lg-5 col-md-12 col-sm-12">
                <div class="inner-column wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <h4>Find Your Perfect Home</h4>
                    <div class="lower-box">

                        <!-- Default Form -->
                        <div class="default-form">
                            <form method="post" action="">
                                @csrf
                                <!-- Form Group -->
                                <div class="form-group">
                                    <input type="text" name="query" placeholder="Search query..." required>
                                </div>

                                <div class="row clearfix">
                                    <div class="form-group col-lg-3 col-md-6 col-sm-12 ">
                                        <div class="radio-box">
                                            <input type="radio" name="shipping-option" id="service-1">
                                            <label for="service-1">Buy</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-12 ">
                                        <div class="radio-box">
                                            <input type="radio" name="shipping-option" id="service-2">
                                            <label for="service-2">Rent</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-3 col-md-6 col-sm-12 ">
                                        <div class="radio-box">
                                            <input type="radio" name="shipping-option" id="service-3">
                                            <label for="service-3">Sold</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Group -->
                                <div class="form-group">
                                    <select class="custom-select-box">
                                        <option>Location</option>
                                        <option selected>Nigeria</option>
                                        <option>Sydney</option>
                                        <option>France</option>
                                        <option>Dubai</option>
                                    </select>
                                </div>

                                <div class="clearfix text-center">
                                    <button type="submit" class="theme-btn btn-style-one"><span
                                            class="txt">Search Property</span></button>
                                </div>

                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--End Banner Slider-->
