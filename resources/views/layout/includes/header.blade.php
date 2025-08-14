
   <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="{{asset('images/main.png')}}" alt="Logo" width="110px" />
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav gap-4">
            <li class="nav-item">
            <a class="nav-link" href="{{url('/')}}">Home <span class="square-indicator"></span></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{url('/about')}}">About <span class="square-indicator"></span></a>
          </li>
          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle"  role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Services <i class="fas fa-caret-down dropdown-arrow"></i>
            <span class="square-indicator"></span>
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{url('/web-service')}}">Web Design & Development</a></li>
            <li><a class="dropdown-item" href="{{url('/seo')}}">SEO</a></li>
            <li><a class="dropdown-item" href="{{url('/google-ads')}}">Google Ads</a></li>
            <li><a class="dropdown-item" href="{{url('/social-media')}}">Social Media Marketing</a></li>
            <li><a class="dropdown-item" href="{{url('/lead')}}">Lead Generation</a></li>
            <li><a class="dropdown-item" href="{{url('/personal')}}">Personal Branding</a></li>
            <li><a class="dropdown-item" href="{{url('/brand')}}">Brand Activation</a></li>
            <li><a class="dropdown-item" href="{{url('/influencer-marketing')}}">Influencer Marketing</a></li>
            <li><a class="dropdown-item" href="{{url('/animation')}}">2D 3D Animation</a></li>
            <li><a class="dropdown-item" href="{{url('/explainer-video')}}">Explainer Video</a></li>
          </ul>
        </li>

          <li class="nav-item">
            <a class="nav-link" href="{{url('/clients')}}">Clients</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{url('/blog')}}">Blog</a>
          </li>

          <li class="nav-item ms-3">
            <a class="btn cont px-4" href="{{url('/contact')}}">Contact Us</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
