<footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Tinubu Support Group</span>
             </a>
             <p>To build a united and progressive Nigeria through<br>
                the leadership and governance principles of <br>
                President Bola Ahmed Tinubu.</p>
        
          <div class="footer-contact pt-3">
          <p><h4>Office Address</h4></p>
            <p>NO 2, Kainji Crescent off lake chad. Maitama, FCT Abuja</p>
            <p>FCT Abuja</p>
            <p class="mt-3"><strong>Phone:</strong> <span>08132555542. 08121395792 </span></p>
            <p> <span>08120448249, 08069655861</span></p>
            <p><strong>Email:</strong> <span>info@tinubusupportgroup.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->is('about') ? 'active' : '' }}">About us</a></li>
            <li><a href="{{ route('faq') }}" class="{{ request()->is('faq') ? 'active' : '' }}">Faq</a></li>
            <li><a href="{{ route('home.pbat') }}" class="{{ request()->is('pbat') ? 'active' : '' }}">PBAT Archievements</a></li>
            <li><a href="{{ route('home.blog') }}" class="{{ request()->is('blog') ? 'active' : '' }}">Blog</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Registrations</h4>
          <ul>
            <li><a href="{{ route('individual.register') }}" class="{{ request()->is('individual') ? 'active' : '' }}">Individual Registration</a></li>
            <li><a href="{{ url('nationals') }}" class="{{ request()->is('nationals') ? 'active' : '' }}">National</a></li>
            <li><a href="{{ url('sub-nationals') }}" class="{{ request()->is('sub-nationals') ? 'active' : '' }}">Sub-National</a></li>
            <li><a href="{{ url('region') }}" class="{{ request()->is('region') ? 'active' : '' }}">Regions</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Find Us On Map</h4>
          <div class="mapouter"><div class="gmap_canvas">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.6869809481586!2d7.501692009945584!3d9.092252987959295!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x104e0a153e7eaab1%3A0x86be9babdd787edd!2s2%20Kainji%20Cres%2C%20Maitama%2C%20Abuja%20904101%2C%20Federal%20Capital%20Territory!5e0!3m2!1sen!2sng!4v1745476544271!5m2!1sen!2sng" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>  
            <a href="https://embedgooglemap.net/124/"></a><br>
            <style>.mapouter{position:relative;text-align:right;height:477px;width:354px;}</style>



            <style>.gmap_canvas {overflow:hidden;background:none!important;height:477px;width:354px;}</style>
          </div>
        </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">TSG</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="#">JTech</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>
