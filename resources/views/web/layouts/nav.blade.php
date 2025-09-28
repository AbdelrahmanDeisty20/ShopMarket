<style>
    .site-header {
        background: linear-gradient(180deg, #bdc3c7 0%, #95a5a6 100%);
        /* رمادي فاتح مع عمق */
        color: #2c3e50;
        /* نص داكن مناسب للرمادي */
        padding: 12px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        /* ظل خفيف لإحساس العمق */
    }

    .brand a {
        font-size: 1.5rem;
        font-weight: bold;
        color: #34495e;
        /* لون متناسق مع الخلفية */
        text-decoration: none;
    }

    .main-nav a {
        color: #2c3e50;
        margin: 0 8px;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s;
    }

    .main-nav a:hover {
        color: #27ae60;
        /* أخضر متناسق مع الرمادي */
    }

    .cart-btn {
        font-size: 1.2rem;
        color: #2c3e50;
        text-decoration: none;
        position: relative;
        transition: color 0.3s;
    }

    .cart-btn:hover {
        color: #27ae60;
    }

    #cart-count {
        position: absolute;
        top: -6px;
        right: -10px;
        background: #e74c3c;
        color: #fff;
        border-radius: 50%;
        padding: 2px 6px;
        font-size: 12px;
    }

    .btn-outline {
        padding: 6px 12px;
        border: 1px solid #2c3e50;
        color: #2c3e50;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.3s;
    }

    .btn-outline:hover {
        background: #2c3e50;
        color: #fff;
    }

    .btn-primary {
        padding: 6px 12px;
        border-radius: 6px;
        background: #27ae60;
        /* أخضر متناسق مع الهوفر */
        color: #fff;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-primary:hover {
        background: #229954;
    }

    .btn-danger {
        padding: 6px 12px;
        border-radius: 6px;
        background: #e74c3c;
        color: #fff;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-danger:hover {
        background: #c0392b;
    }

    .lang-switch .dropbtn {
        background: #95a5a6;
        color: #2c3e50;
        border: none;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .lang-switch .dropbtn:hover {
        background: #27ae60;
        color: #fff;
    }

    .lang-switch .dropdown-content {
        display: none;
        position: absolute;
        background: #95a5a6;
        min-width: 60px;
        top: 100%;
        right: 0;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .lang-switch .dropdown-content a {
        display: block;
        padding: 6px 12px;
        color: #2c3e50;
        text-decoration: none;
        transition: background 0.3s;
    }

    .lang-switch .dropdown-content a:hover {
        background: #27ae60;
        color: #fff;
    }
</style>
<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <a href="{{ route('web.home') }}">{{ __('MegaShop') }}</a>
        </div>

        <nav class="main-nav" aria-label="main navigation">
            <a href="{{ route('web.home') }}">{{ __('Home') }}</a>
            <a href="{{ route('web.shop') }}">{{ __('shop now') }}</a>
            <a href="{{ route('web.service') }}">{{ __('Services') }}</a>
            <a href="{{ route('web.about') }}">{{ __('About Us') }}</a>
            <a href="{{ route('web.faq') }}">{{ __('FAQ') }}</a>
            <a href="{{ route('web.contact') }}">{{ __('Contact Us') }}</a>
        </nav>

        <div class="actions">
            <div class="lang-switch dropdown">
                <button class="dropbtn">
                    {{ app()->getLocale() == 'ar' ? 'AR' : 'EN' }}
                    <i class="fa-solid fa-angle-down"></i>
                </button>
                <div class="dropdown-content">
                    @if (app()->getLocale() == 'ar')
                        <a href="{{ url('/lang/en') }}">{{ __('english') }}</a>
                    @else
                        <a href="{{ url('/lang/ar') }}">{{ __('arabic') }}</a>
                    @endif
                </div>
            </div>

            @php
                $cartCount = auth()->check()
                    ? (auth()->user()->cart
                        ? auth()->user()->cart->products()->count()
                        : 0)
                    : 0;
            @endphp

            <a href="{{ route('web.cart') }}" class="cart-btn">
                🛒 <span id="cart-count">{{ $cartCount }}</span>
            </a>

            @guest
                <a href="{{ route('web.login') }}" class="btn-outline">{{ __('تسجيل الدخول') }}</a>
                <a href="{{ route('web.register') }}" class="btn-primary">{{ __('Register Now') }}</a>
            @endguest

            @auth
                <a href="{{ route('web.profile') }}" class="btn-outline">{{ __('profile') }}</a>
                <a href="{{ route('web.logout') }}" class="btn-danger">{{ __('logout') }}</a>
            @endauth
        </div>
    </div>
</header>
@push('js')
    <script>
        document.querySelectorAll('.lang-switch').forEach(drop => {
            const btn = drop.querySelector('.dropbtn');
            const menu = drop.querySelector('.dropdown-content');
            btn.addEventListener('click', e => {
                e.stopPropagation();
                menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
            });
        });
        document.addEventListener('click', () => {
            document.querySelectorAll('.dropdown-content').forEach(menu => menu.style.display = 'none');
        });
    </script>
@endpush
