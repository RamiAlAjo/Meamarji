<style>
/* ==============================================================
   FOOTER – SOCIAL ICONS CENTERED + ULTRA ENHANCED
   ============================================================== */

.footer-section {
  background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
  border-top: 4px solid #a6ce39;
  padding: 4rem 0 2rem;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  position: relative;
  overflow: hidden;
}

.footer-section::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  background: linear-gradient(90deg, #a6ce39, #8fb32f);
}

/* Logo */
.footer-logo {
  display: inline-block;
  text-decoration: none;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 8px 25px rgba(166,206,57,0.15);
  transition: all 0.4s ease;
}
.footer-logo:hover {
  transform: translateY(-5px);
  box-shadow: 0 15px 35px rgba(166,206,57,0.25);
}
.footer-logo img {
  width: 250px;
  height: auto;
  display: block;
  transition: transform 0.4s ease;
}
.footer-logo:hover img {
  transform: scale(1.12);
}

/* Menu Links */
.footer-menu {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-menu li {
  margin-bottom: 1rem;
}
.footer-menu a {
  color: #333;
  text-decoration: none;
  font-weight: 700;
  font-size: 1.3rem;
  letter-spacing: 0.5px;
  position: relative;
  padding-left: 2px;
  transition: all 0.3s ease;
}
.footer-menu a::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  width: 6px;
  height: 6px;
  background: #a6ce39;
  border-radius: 50%;
  transform: translateY(-50%);
  opacity: 0;
  transition: all 0.3s ease;
}
.footer-menu a::after {
  content: '';
  position: absolute;
  bottom: -6px;
  left: 0;
  width: 0;
  height: 3px;
  background: linear-gradient(90deg, #a6ce39, #8fb32f);
  border-radius: 2px;
  transition: width 0.4s ease;
}
.footer-menu a:hover {
  color: #a6ce39;
  padding-left: 18px;
}
.footer-menu a:hover::before {
  opacity: 1;
}
.footer-menu a:hover::after {
  width: 40px;
}

/* SOCIAL ICONS – CENTERED */
.social-icons {
  display: flex;
  gap: 1rem;
  /* justify-content: center; */
  margin-top: 2rem;
}
.social-icons a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 48px;
  height: 48px;
  background: #fff;
  color: #a6ce39;
  border: 2px solid #a6ce39;
  border-radius: 50%;
  font-size: 1.3rem;
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(166,206,57,0.2);
}
.social-icons a::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: #a6ce39;
  border-radius: 50%;
  transform: scale(0);
  transition: transform 0.4s ease;
  z-index: 0;
}
.social-icons a i {
  position: relative;
  z-index: 1;
  transition: color 0.4s ease;
}
.social-icons a:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(166,206,57,0.35);
}
.social-icons a:hover::before {
  transform: scale(1);
}
.social-icons a:hover i {
  color: white;
  animation: pulse 1s infinite;
}

/* Pulse */
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.2); }
  100% { transform: scale(1); }
}

/* Copyright */
.footer-copyright {
  font-size: 0.9rem;
  color: #666;
  margin-top: 3rem;
  padding-top: 2rem;
  border-top: 1px dashed #ddd;
  position: relative;
}
.footer-copyright::before {
  content: '';
  position: absolute;
  top: -1px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 2px;
  background: #a6ce39;
  border-radius: 1px;
}

/* Responsive */
@media (max-width: 992px) {
  .footer-section {
    padding: 3rem 0 2rem;
  }
  .footer-section .col-lg-3 {
    text-align: center !important;
    margin-bottom: 3rem;
  }
  .footer-logo {
    margin: 0 auto;
  }
  .footer-menu a {
    font-size: 1.15rem;
  }
  .social-icons {
    margin-top: 1.5rem;
  }
}
@media (max-width: 576px) {
  .footer-logo img {
    width: 180px;
  }
}
</style>

{{-- FOOTER – SOCIAL CENTERED --}}
<footer class="footer-section">
  <div class="container">
    <div class="row g-5">

      {{-- Logo Column --}}
      <div class="col-lg-3 text-center text-lg-start">
        <a href="{{ url('/') }}" class="footer-logo d-inline-block">
          <img src="{{ asset('Logo-Mamrji-removebg.png') }}" alt="Structural Contracting" class="img-fluid">
        </a>
      </div>

      {{-- Menu Column 1 --}}
      <div class="col-lg-3">
        <ul class="footer-menu">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ url('/about') }}">About Us</a></li>
          <li><a href="{{ url('/project') }}">Project</a></li>
        </ul>
      </div>

      {{-- Menu Column 2 --}}
      <div class="col-lg-3">
        <ul class="footer-menu">
          <li><a href="{{ url('/clients') }}">Our Client</a></li>
          <li><a href="{{ url('/portfolio') }}">Portfolio</a></li>
          <li><a href="{{ url('/media') }}">Media</a></li>
          <li><a href="{{ url('/contact') }}">Contact Us</a></li>
        </ul>
      </div>

      {{-- Social Column – CENTERED --}}
      <div class="col-lg-3 d-flex justify-content-center">
        <div class="social-icons">
                  @if($globalsettings?->facebook)
                        <a href="{{ $globalsettings->facebook }}" target="_blank" rel="noopener" 
                           class="social-icon" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif

                    @if($globalsettings?->linkedin)
                        <a href="{{ $globalsettings->linkedin }}" target="_blank" rel="noopener" 
                           class="social-icon" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif

                    @if($globalsettings?->instagram)
                        <a href="{{ $globalsettings->instagram }}" target="_blank" rel="noopener" 
                           class="social-icon" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif

                    {{-- @if($globalsettings?->twitter)
                        <a href="{{ $globalsettings->twitter }}" target="_blank" rel="noopener" 
                           class="social-icon" aria-label="Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                    @endif

                    @if($globalsettings?->youtube)
                        <a href="{{ $globalsettings->youtube }}" target="_blank" rel="noopener" 
                           class="social-icon" aria-label="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    @endif

                    @if($globalsettings?->tiktok)
                        <a href="{{ $globalsettings->tiktok }}" target="_blank" rel="noopener" 
                           class="social-icon" aria-label="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    @endif --}}
        </div>
      </div>

    </div>

    {{-- Copyright --}}
    <div class="footer-copyright text-center">
      &copy; {{ date('Y') }} <strong class="text-success">Structural Contracting</strong>. All rights reserved.
    </div>
  </div>
</footer>