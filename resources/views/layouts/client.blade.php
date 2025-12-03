<!DOCTYPE html>
<html lang="en">

@include('layouts.partials.head')

<body>

    @include('layouts.partials.header')

    @yield('content')

    @include('layouts.partials.footer')
    
    @include('layouts.partials.scripts')

</body>

</html>
