@include('shared.open')
    @include('shared.nav')
    @include('shared.sidebar')
    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>
    @include('shared.footer')
@include('shared.close')
