<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $general->sitename($page_title ?? '500 | Internal Server Error') }}</title>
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
      <h2>@lang('500') @lang('Internal Server Error')</h2>
      <p>@lang("The server has been deserted for a while.") <br> @lang('Please be patient or try again later.')</p>
      <a class="btn btn-primary" href="{{ route('home') }}" class="cmn-btn mt-4">@lang('Go to Home')</a>
  </div>
  <!-- error-404 end -->


  <!-- error-404 start -->
  {{--<div class="error">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-7 text-center">
           <img class="error-page" src="{{ asset('assets/images/404.svg') }}" alt="image">
          <h2 class="title"><b>@lang('500')</b> @lang('Internal Server Error')</h2>
          <p>@lang('The server has been deserted for a while.')</p>
          <p>@lang('Please be patient or try again later.')</p>
          <a href="{{ route('home') }}" class="cmn-btn mt-4">@lang('Go to Home')</a>
        </div>
      </div>
    </div>
  </div>--}}
  <!-- error-404 end -->


  </body>
</html>
