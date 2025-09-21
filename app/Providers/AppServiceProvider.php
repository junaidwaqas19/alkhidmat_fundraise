<?php

namespace App\Providers;


use App\Models\Campaign;
use App\Models\Category;
use App\Models\GeneralSetting;
use App\Models\Language;
use App\Models\Page;
use App\Models\Extension;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        Paginator::useBootstrap();
        \App::singleton('general', function(){
            return GeneralSetting::first();
        });
        $activeTemplate = activeTemplate();
        $completedCampaigns = Campaign::finished();

        if($completedCampaigns){
            foreach($completedCampaigns as $completedCampaign){
                if($completedCampaign->complete_deposit->sum('amount') >= $completedCampaign->goal){
                    $completedCampaign->complete_status = 1;
                    $completedCampaign->save();
                } else {
                    $completedCampaign->expired = 1;
                    $completedCampaign->save();
                }
            }
        }
        $viewShare['general'] = app('general');
        $viewShare['activeTemplate'] = $activeTemplate;
        $viewShare['activeTemplateTrue'] = activeTemplate(true);
        $viewShare['language'] = Language::all();
        $viewShare['allRegions'] = Region::where('mode',1)->get();
        $viewShare['allCategories'] = Category::where('mode',1)->get();
        $viewShare['pages'] = Page::where('tempname',$activeTemplate)->where('slug','!=','home')->get();
        view()->share($viewShare);


        view()->composer('admin.partials.sidenav', function ($view) {
            $view->with([
                'banned_donors_count'           => \App\Models\User::donor()->banned()->count(),
                'email_unverified_donors_count' => \App\Models\User::donor()->emailUnverified()->count(),
                'sms_unverified_donors_count'   => \App\Models\User::donor()->smsUnverified()->count(),
                'banned_managers_count'           => \App\Models\User::manager()->banned()->count(),
                'email_unverified_managers_count' => \App\Models\User::manager()->emailUnverified()->count(),
                'sms_unverified_managers_count'   => \App\Models\User::manager()->smsUnverified()->count(),
                'banned_bloggers_count'           => \App\Models\User::blogger()->banned()->count(),
                'email_unverified_bloggers_count' => \App\Models\User::blogger()->emailUnverified()->count(),
                'sms_unverified_bloggers_count'   => \App\Models\User::blogger()->smsUnverified()->count(),
                'banned_rmds_count'           => \App\Models\User::rmd()->banned()->count(),
                'email_unverified_rmds_count' => \App\Models\User::rmd()->emailUnverified()->count(),
                'sms_unverified_rmds_count'   => \App\Models\User::rmd()->smsUnverified()->count(),
                'pending_ticket_count'         => \App\Models\SupportTicket::whereIN('status', [0,2])->count(),
                'pending_deposits_count'    => \App\Models\Deposit::pending()->count(),
                'pending_withdraw_count'    => \App\Models\Withdrawal::pending()->count(),
                'inactive_category'             => \App\Models\Category::where('mode', 0)->count(),
                'inactive_blog_category'             => \App\Models\BlogCategory::where('mode', 0)->count(),
                'inactive_region'             => \App\Models\Region::where('mode', 0)->count(),
                'pending_campaigns'                  => \App\Models\Campaign::where('approval', 0)->where('rejected', 0)->count(),
                'update_fund_request'           => \App\Models\ExtendCampaign::where('approval', 0)->where('rejected', 0)->count(),
                'blog_pending'                   => \App\Models\BlogPost::pending()->count(),
                'campaign_review'                   => \App\Models\Comment::where('published',0)->count(),
                'pending_volunteer'                   => \App\Models\Volunteer::where('status',0)->count()
            ]);
        });

        view()->composer('partials.seo', function ($view) {
            $seo = \App\Models\Frontend::where('data_keys', 'seo.data')->first();
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });


    }
}
