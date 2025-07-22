<div class="card">
    <div class="card-body p-0">
        <nav class="settings-menu">
            <div class="card-header">
                <h3 class="card-title">{{ $title ?? '' }}</h3>
            </div>
            <ul>
<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Basic" class="nav-link d-flex align-items-center @yield('wp_Basic')">
    <i class="fas fa-cog me-2"></i>
    <span>{{ __('main.Basic') }}</span>
  </a>
</li>

                @if (request()->is('user.whatsappstore.edit'))
           <li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Templates" class="nav-link d-flex align-items-center @yield('wp_Templates') disabled">
    <i class="fas fa-layer-group me-2"></i>
    <span>{{ __('main.Templates') }}</span>
  </a>
</li>

<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Categories" class="nav-link d-flex align-items-center @yield('wp_Categories')">
    <i class="fas fa-th-large me-2"></i>
    <span>{{ __('main.Categories') }}</span>
  </a>
</li>

<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Products" class="nav-link d-flex align-items-center @yield('wp_Products')">
    <i class="fas fa-box-open me-2"></i>
    <span>{{ __('main.Products') }}</span>
  </a>
</li>

<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Orders" class="nav-link d-flex align-items-center @yield('wp_Orders')">
    <i class="fas fa-shopping-cart me-2"></i>
    <span>{{ __('main.Orders') }}</span>
  </a>
</li>

<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Advance" class="nav-link d-flex align-items-center @yield('wp_Advance')">
    <i class="fas fa-sliders-h me-2"></i>
    <span>{{ __('main.Advance') }}</span>
  </a>
</li>

<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=Fonts" class="nav-link d-flex align-items-center @yield('wp_Fonts')">
    <i class="fas fa-font me-2"></i>
    <span>{{ __('main.Fonts') }}</span>
  </a>
</li>

<li>
  <a href="{{ route('user.whatsappstore.settings') }}?part=SEO" class="nav-link d-flex align-items-center @yield('wp_SEO')">
    <i class="fas fa-search me-2"></i>
    <span>{{ __('main.SEO') }}</span>
  </a>
</li>

                @else 

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-layer-group me-2"></i>
    <span> {{ __('main.Templates') }}</span>
  </a>
</li>

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-th-large me-2"></i>
    <span> {{ __('main.Categories') }}</span>
  </a>
</li>

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-box-open me-2"></i>
    <span> {{ __('main.Products') }}</span>
  </a>
</li>

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-shopping-cart me-2"></i>
    <span> {{ __('main.Orders') }}</span>
  </a>
</li>

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-sliders-h me-2"></i>
    <span> {{ __('main.Advance') }}</span>
  </a>
</li>

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-font me-2"></i>
    <span> {{ __('main.Fonts') }}</span>
  </a>
</li>

<li>
  <a href="#" class="nav-link d-flex align-items-center disabled">
    <i class="fas fa-search me-2"></i>
    <span> {{ __('main.SEO') }}</span>
  </a>
</li>

                @endif
                
               

            </ul>
        </nav>

    </div>
</div>

