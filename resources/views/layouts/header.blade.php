<header>
        <nav>
            <ul>
                <a href="/">

                    <li><img src="/assets/img/logo_no_backgroud.png" style="width: 100px;" alt="">
                </a>
                 
            </li>
            </ul>
            <ul class="header-profile">
                <li class="avatar-item"><img src="{{ asset('assets/img/testimonial3.jpeg') }}" alt="" class="avatar-img"></li>
                @php
                    $user = Auth::user();
                @endphp
                <li><span>{{ $user->name }}</span></li>
            </ul>
        </nav>
        <span class="header-profile-nav">
            <span> <i class="fa fa-sort-up"></i></span>
            <ul>
                <li><a href="profile.html">Profile</a></li>
                <hr class="hr">
                <li><a href="#">Message</a></li>
                <hr class="hr">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="border: none;">Logout</button>
                    </form>
                </li>
                
            </ul>
        </span>
    </header>