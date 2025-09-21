<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $general->sitename($page_title ?? '404 | page not found') }}</title>
  <link rel="shortcut icon" type="image/png" href="{{getImage(imagePath()['logoIcon']['path'] .'/favicon.png')}}">
  <!-- bootstrap 4  -->
  <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'/css/vendor/bootstrap.min.css') }}">
  <!-- dashdoard main css -->
  <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/main.css') }}">
</head>
  <body style="text-align: center">

      <!-- error-404 start -->
      <div class="error">
          <img src="{{ asset('assets/images/404.svg') }}" alt="404 Error" style="height: calc(100vh - 300px);max-width: 100%;width: auto;">
          <h2>@lang('404') @lang('Page not found')</h2>
          <p>@lang("page you are looking for doesn't exit or an other error occured") <br> @lang('or temporarily unavailable.')</p>
          <a class="btn btn-primary" href="{{ route('home') }}" class="cmn-btn mt-4">@lang('Go to Home')</a>
      </div>
      <!-- error-404 end -->

  </body>
</html>
