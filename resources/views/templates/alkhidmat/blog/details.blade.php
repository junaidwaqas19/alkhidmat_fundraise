@extends($activeTemplate.'layouts.frontend')

@section('content')
<!--My Template-->
 <section class="blog-details-area grey-bg pt-130 pb-100">
     <div class="container">
         <div class="row">
             <div class="col-xl-8 col-lg-8 col-md-12 mb-40">
                 <div class="blogs__thumb--img blogs__detail--img white-bg">
                     <img src="{{asset(imagePath()['blogPost']['path'].'/'.$blog->image)}}" alt="">
                 </div>
                 <div class="blogs-details-content-area white-bg pb-50">
                     <div class="blogs blogs-03 white-bg wow fadeInUp2 animated" data-wow-delay='.1s'>
                         <div class="blogs__thumb pos-rel d-inline-block w-100 mb-35">
                             <a class="blog-tag" href="{{route('blog.post.index',['category'=>$blog->category->name])}}">{{__($blog->category->name)}}</a>
                         </div>
                         <div class="blogs__content blogs-03__content">
                             <h3 class="mb-20">{{__($blog->title)}}</h3>
                             <div class="blogs__content--meta">
                                 <span><i class="far fa-user-circle"></i> By {{ $blog->blogger->fullname }}</span>
                                 <span><i class="far fa-calendar-alt"></i> {{Carbon\Carbon::parse($blog->created_at)->toDateString()}}</span>
                                 {{--<span><i class="far fa-comment"></i> Comment (03)</span>
                                 <span><i class="far fa-heart"></i> Like (1K)</span>--}}
                             </div>
                             <p class="text-justify">{!! $blog->details !!}</p>
                         </div>
                     </div>
                     <div class="blog-post-tag wow fadeInUp2 animated" data-wow-delay='.1s'>
                         <div class="row">
                             {{--<div class="col-xl-6 col-lg-6 col-md-7">
                                 <div class="post-tag-list mb-50">
                                     <span>Tags : </span>
                                     <a href="#">Business Cart, </a>
                                     <a href="#">Design & Branding</a>
                                 </div>
                             </div>--}}
                             <div class="col-xl-6 col-lg-6 col-md-5">
                                 <div class="post-share-icon mb-50">
                                     <span>Share :</span>
                                     <a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(url()->current()) }}" target="_blank" title="@lang('Facebook')"><i class="fab fa-facebook-f"></i></a>
                                     <a href="https://twitter.com/intent/tweet?text=Post and Share &amp;url={{urlencode(url()->current()) }}" target="_blank" title="@lang('Twitter')"><i class="fab fa-twitter"></i></a>
                                     <a href="https://www.linkedin.com/shareArticle?mini=true&amp;url={{urlencode(url()->current()) }}" target="_blank" title="@lang('Linkedin')"><i class="fab fa-linkedin-in"></i></a>
                                     <a href="https://api.whatsapp.com/send?text={{urlencode(url()->current()) }}"  target="_blank" title="@lang('WhatsApp')"><i class="fab fa-whatsapp"></i></a>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <div class="author grey-bg wow fadeInUp2 animated" data-wow-delay='.1s'>
                         <div class="author__avatar">
                             <img src="{{asset(imagePath()['prof']['path'].'/'.$blog->blogger->image)}}" alt="">
                         </div>
                         <div class="author__text">
                             <h4>{{ $blog->blogger->fullname }}</h4>
                             <p>{{ $blog->blogger->about }}</p>
                             <a href="{{ route('blog.post.byuser',['username'=>$blog->blogger->username]) }}" class="btn btn-sm btn-info theme_btn">@lang('View All Posts')</a>
                         </div>
                     </div>
                 </div>
             </div>

             <div class="col-lg-4 col-md-12">
                 <div class="blog-standard-right">
                     <a href="{{ route('user.register')}}" class="theme_btn theme_btn_bg text-center d-block mb-3">@lang('Join Us as Blogger')</a>
                     <div class="widget white-bg mb-30 pb-10 wow fadeInUp2 animated" data-wow-delay='.1s'>
                         <h4 class="recent-widget-title p-4 mb-0">@lang('Category')</h4>
                         <div class="widget wow fadeInUp2 animated" data-wow-delay='.1s'>
                             <ul class="post-list">
                                 @foreach($category as $cat)
                                     <li class="mb-2 mx-4"><a class="pb-2 d-inline-block w-100" href="{{route('blog.post.index',['category'=>$cat->name])}}"><i class="far fa-chevron-right mr-1"></i> {{__($cat->name)}}</a></li>
                                 @endforeach
                             </ul>
                         </div>
                     </div>
                     <div class="widget white-bg mb-30 pb-10 wow fadeInUp2 animated" data-wow-delay='.1s'>
                         <h4 class="recent-widget-title pt-40 mb-20 pl-35">@lang('Recent Articles')</h4>
                         <ul class="post-list">
                             @foreach($recent as $re)
                             <li>
                                 <div class="post d-sm-flex align-items-center mb-20">
                                     <div class="post__img mr-20">
                                         <img src="{{asset(imagePath()['blogPost']['path'].'/'.$re->image)}}" alt="@lang('Blog Image')">
                                     </div>
                                     <div class="post__text">
                                         <h5><a href="{{route('blog.post.details',['slug'=>$re->slug,'id'=>$re->id])}}">{{shortDescription($re->title,30)}}</a></h5>
                                         <a href="{{ route('blog.post.byuser',['username'=>$blog->blogger->username]) }}">By {{ $blog->blogger->fullname }}</a>
                                     </div>
                                 </div>
                             </li>
                             @endforeach
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </section>


  @endsection


  @push('style')


    <style>

      .post__date_right{
        position: absolute;
        top: 0;
        right: 0;
        width: 75px;
        text-align: center;
      }

      .blog-details__thumb .post__date_right .date{
        font-size: 22px;
        font-weight: 700;
        color: #ffffff;
        background-color: #13c366;
        padding: 10px 5px;
        width: 100%;
        line-height: 1;
      }

      .blog-details__thumb .post__date_right .month{
        background: #fff;
        padding: 3px 5px;
        width: 100%;
        font-size: 22px;
        font-weight: 700;
      }
      .widget-title{
            padding: 10px;
            background: #13c366;
            line-height: 1.5;
        }

        .widget-title h5{
            color:#fff;
        }
        .widget-body{
            padding: 30px;
        }


      .single-comment__thumb i{
        color: #13c366;
        font-size: 65px;
        margin-left:auto;
      }

      code{
        display: block;
        padding-top: 10px;
      }
       .show-read-more .more-text{
        display: none;
    }
      .social-links {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-wrap: wrap;
        flex-wrap: wrap;
        margin: -5px -5px;
    }

    .social-links li {
        margin: 5px 5px;
        width: 45px;
        height: 45px;
        background-color: #13c366;
        text-align: center;
        line-height: 45px;
        border-radius: 3px;
        -webkit-border-radius: 3px;
        -moz-border-radius: 3px;
        -ms-border-radius: 3px;
        -o-border-radius: 3px;
  }

  .social-links li a {
    color: #ffffff;
    font-size: 18px;
}


.social-links li.facebook {
    background-color: #3b5998;
}
.social-links li.twitter {
    background-color: #55acee;
}
.social-links li.linkedin {
    background-color: #0077b5;
}


    .link-copy form{
          display: flex;
    }

    .link-copy form input{
          border-radius: 0;
    }

    .link-copy form button{
      background:#13c366;
      color: #ffffff;
      padding: 0px 10px;
    }


    </style>

  @endpush



  @push('script')

        <script>
          'use strict';

              $(document).ready(function(){


                  var maxLength = 800;
                  $(".show-read-more").each(function(){
                      var myStr = $(this).text();
                      if($.trim(myStr).length > maxLength){
                          var newStr = myStr.substring(0, maxLength);
                          var removedStr = myStr.substring(maxLength, $.trim(myStr).length);
                          $(this).empty().html(newStr);
                          $(this).append(' <a href="javascript:void(0);" class="read-more">read more...</a>');
                          $(this).append('<span class="more-text">' + removedStr + '</span>');
                      }
                  });
                  $(".read-more").click(function(){
                      $(this).siblings(".more-text").contents().unwrap();
                      $(this).remove();
                  });

                  $('#message').on('keyup paste',function(){
                    var text = $(this).val();

                    $('#limit').text(400-text.length);

                    if(text.length >= 400){
                      var newStr = text.substring(0, 400);
                      $(this).val(newStr);
                      $('#limit').text(0);
                    }
                  })
              });



                var copyButton = document.querySelector('.copy button');
                var copyInput = document.querySelector('.copy input');
                copyButton.addEventListener('click', function(e) {
                  e.preventDefault();
                  var text = copyInput.select();
                  document.execCommand('copy');
                });
                copyInput.addEventListener('click', function() {
                  this.select();
                });


        </script>

  @endpush
