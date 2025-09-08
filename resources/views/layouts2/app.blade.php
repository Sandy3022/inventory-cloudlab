<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

@include('layouts2.assets.link')
<!-- END: Head-->


<body class="">
    <div class="main-wrapper">
        @include('layouts2.assets.header')
        {{-- @include('layouts2.assets.aside') --}}
            @yield('content')
    </div>
        @include('layouts2.assets.script')

</body>
</html>
