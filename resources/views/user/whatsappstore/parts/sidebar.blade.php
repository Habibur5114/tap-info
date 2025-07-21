<div class="col-md-3 col-lg-2 sidebar">
    <h4 class="ps-3 mb-4">Whatsapp Stores</h4>
    <nav class="nav flex-column">
<a class="nav-link {{ request()->routeIs('user.whatsappstore.basic') ? 'active' : '' }}" href="{{ route('user.whatsappstore.basic') }}">
    Basic Details
</a>
        <a class="nav-link" href="{{ route('user.whatsappstore.category') }}">Whatsapp Templates</a>
        <a class="nav-link {{ request()->routeIs('user.whatsappstore.category') ? 'active' : '' }}" href="{{ route('user.whatsappstore.category') }}">Products Categories</a>
        <a class="nav-link {{ request()->routeIs('user.whatsappstore.product') ? 'active' : '' }}" href="{{ route('user.whatsappstore.product') }}">Products</a>
        <a class="nav-link {{ request()->routeIs('user.whatsappstore.product.order') ? 'active' : '' }}" href="{{ route('user.whatsappstore.product.order') }}">Product Orders</a>
        <a class="nav-link" href="#">Advanced</a>
        <a class="nav-link" href="#">Fonts</a>
        <a class="nav-link {{ request()->routeIs('user.whatsappstore.store.seo') ? 'active' : '' }}" href="{{ route('user.whatsappstore.store.seo') }}">SEO</a>
    </nav>
</div>
