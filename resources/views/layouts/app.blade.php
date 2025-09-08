<!DOCTYPE html>
<html lang="en">
<!-- BEGIN: Head-->

@include('layouts.assets.link')
<!-- END: Head-->


<body>
	<div id="global-loader">
		<div class="whirly-loader"> </div>
	</div>
	<!-- Main Wrapper -->
	<div class="main-wrapper">


        @include('layouts.assets.header')
        @include('layouts.assets.aside')

            @yield('content')
    </div>
        @include('layouts.assets.script')

</body>
</html>
