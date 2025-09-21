<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GeneralDonation\ProgramController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Gateway\mcb\ProcessController;
Route::get("/clear", function () {
    \Illuminate\Support\Facades\Artisan::call("optimize:clear");
});

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::name("remote_checkout.")
    ->prefix("gdrc")
    ->group(function () {
        // Route::group(['prefix'=>'gdrc'],function(){
        Route::controller(
            App\Http\Controllers\API\RemoteCheckoutController::class
        )->group(function () {
            Route::post("{domain}/order_create", "OrderCreate")->name(
                "order_create"
            );
            Route::get("order_update", "orderUpdate")->name("order_update");
            Route::get("order_success/{trx}", "orderSuccess")->name(
                "order_success"
            );
            Route::get("order_fail", "orderFail")->name("order_fail");
            Route::get("{domain}", "index")->name("index");
        });
    });
Route::name("ipn.")
    ->prefix("ipn")
    ->group(function () {
        Route::any("mcb", [
            ProcessController::class,
            "ipn",
        ])->name("mcb");
    });

Route::any("invoice/{trx}", function ($trx) {
    $pdf = \App\Http\Controllers\Gateway\PaymentController::getPdf($trx);
    return $pdf->stream("invoice.pdf");
});

Route::any("gdrc/invoice/{trx}", function ($trx) {
    $generalDonationTransaction = \App\Models\GeneralDonationTransaction::where(
        "order_id",
        "=",
        $trx
    )->first();
    $pdf = \App\Http\Controllers\API\RemoteCheckoutController::getpdf(
        $generalDonationTransaction
    );
    return $pdf->stream("invoice.pdf");
});
Route::any("mail/invoice/{trx}", function ($trx) {
    $depositData = App\Models\Deposit::where("trx", $trx)->first();
    $pdf = \App\Http\Controllers\Gateway\PaymentController::getPdf($trx);
    send_email($depositData->donor, "DONATION_COMPLETE_SUCCESS", [
        "attachment" => $pdf->output(),
        "method_name" => $depositData->gateway_currency()->name,
        "method_currency" => $depositData->method_currency,
        "method_amount" => getAmount($depositData->final_amo),
        "amount" => getAmount($depositData->amount),
        "charge" => getAmount($depositData->charge),
        "rate" => getAmount($depositData->rate),
        "trx" => $depositData->trx,
    ]);
    return response("Mail sent to " . $depositData->donor->email);
});

/*
|--------------------------------------------------------------------------
| Start Admin Area
|--------------------------------------------------------------------------
*/

Route::namespace("Admin")
    ->prefix("admin")
    ->name("admin.")
    ->group(function () {
        Route::namespace("Auth")->group(function () {
            Route::controller(
                App\Http\Controllers\Admin\Auth\LoginController::class
            )->group(function () {
                Route::get("/", "showLoginForm")->name("loginForm");
                Route::post("/", "login")->name("login");
                Route::get("logout", "logout")->name("logout");
            });

            // Admin Password Reset
            Route::controller(
                App\Http\Controllers\Admin\Auth\ForgotPasswordController::class
            )->group(function () {
                Route::get("password/reset", "showLinkRequestForm")->name(
                    "password.reset"
                );
                Route::post("password/reset", "sendResetLinkEmail");
                Route::post("password/verify-code", "verifyCode")->name(
                    "password.verify-code"
                );
            });

            Route::controller(
                App\Http\Controllers\Admin\Auth\ResetPasswordController::class
            )->group(function () {
                Route::get("password/reset/{token}", "showResetForm")->name(
                    "password.change-link"
                );
                Route::post("password/reset/change", "reset")->name(
                    "password.change"
                );
            });
        });

        Route::middleware("admin")->group(function () {
            Route::controller(
                App\Http\Controllers\Admin\AdminController::class
            )->group(function () {
                Route::get("dashboard", "dashboard")->name("dashboard");
                Route::get("profile", "profile")->name("profile");
                Route::post("profile", "profileUpdate")->name("profile.update");
                Route::get("password", "password")->name("password");
                Route::post("password", "passwordUpdate")->name(
                    "password.update"
                );
            });

            // Bloggers Manager Start
            Route::controller(
                App\Http\Controllers\Admin\ManageBloggersController::class
            )->group(function () {
                Route::get("bloggers", "allBloggers")->name("bloggers.all");
                Route::get("bloggers/active", "activeBloggers")->name(
                    "bloggers.active"
                );
                Route::get("bloggers/banned", "bannedBloggers")->name(
                    "bloggers.banned"
                );
                Route::get(
                    "bloggers/email-verified",
                    "emailVerifiedBloggers"
                )->name("bloggers.emailVerified");
                Route::get(
                    "bloggers/email-unverified",
                    "emailUnverifiedBloggers"
                )->name("bloggers.emailUnverified");
                Route::get(
                    "bloggers/sms-unverified",
                    "smsUnverifiedBloggers"
                )->name("bloggers.smsUnverified");
                Route::get(
                    "bloggers/sms-verified",
                    "smsVerifiedBloggers"
                )->name("bloggers.smsVerified");

                Route::get("bloggers/{scope}/search", "search")->name(
                    "bloggers.search"
                );
                Route::get("blogger/detail/{id}", "detail")->name(
                    "bloggers.detail"
                );
                Route::post("blogger/update/{id}", "update")->name(
                    "bloggers.update"
                );
                Route::get("blogger/create", "create")->name("bloggers.create");
                Route::post("blogger/store", "store")->name("bloggers.store");

                //*** change Temporary in laravel */
                Route::get(
                    "bloggers/send-email/{id}",
                    "showEmailSingleForm"
                )->name("bloggers.email.single");
                Route::post("blogger/send-email/{id}", "sendEmailSingle")->name(
                    "bloggers.emails.single"
                );

                // Login History
                Route::get(
                    "bloggers/login/history/{id}",
                    "bloggerLoginHistory"
                )->name("bloggers.login.history.single");

                Route::get("bloggers/send-email", "showEmailAllForm")->name(
                    "bloggers.email.all"
                );
                Route::post("bloggers/send-email", "sendEmailAll")->name(
                    "bloggers.email.send"
                );
                // Bloggers Manager End
            });

            // Rmds Start

            Route::controller(
                App\Http\Controllers\Admin\ManageRmdsController::class
            )->group(function () {
                Route::get("rmds", "allRmds")->name("rmds.all");
                Route::get("rmds/active", "activeRmds")->name("rmds.active");
                Route::get("rmds/banned", "bannedRmds")->name("rmds.banned");
                Route::get("rmds/email-verified", "emailVerifiedRmds")->name(
                    "rmds.emailVerified"
                );
                Route::get(
                    "rmds/email-unverified",
                    "emailUnverifiedRmds"
                )->name("rmds.emailUnverified");
                Route::get("rmds/sms-unverified", "smsUnverifiedRmds")->name(
                    "rmds.smsUnverified"
                );
                Route::get("rmds/sms-verified", "smsVerifiedRmds")->name(
                    "rmds.smsVerified"
                );

                Route::get("rmds/{scope}/search", "search")->name(
                    "rmds.search"
                );
                Route::get("rmd/detail/{id}", "detail")->name("rmds.detail");
                Route::post("rmd/update/{id}", "update")->name("rmds.update");
                Route::get("rmd/create", "create")->name("rmds.create");
                Route::post("rmd/store", "store")->name("rmds.store");

                // temporary Change in laravel 9
                Route::get("rmd/send-email/{id}", "showEmailSingleForm")->name(
                    "rmds.email.single"
                );
                Route::post("rmd/send-emails/{id}", "sendEmailSingle")->name(
                    "rmds.emails.single"
                );

                // Login History
                Route::get("rmds/login/history/{id}", "rmdLoginHistory")->name(
                    "rmds.login.history.single"
                );

                Route::get("rmds/send-email", "showEmailAllForm")->name(
                    "rmds.email.all"
                );
                Route::post("rmds/send-email", "sendEmailAll")->name(
                    "rmds.email.send"
                );
            });

            // Rmds Manager End

            // Users Manager Start

            Route::controller(
                App\Http\Controllers\Admin\ManageManagersController::class
            )->group(function () {
                Route::get("managers", "allManagers")->name("managers.all");
                Route::get("managers/active", "activeManagers")->name(
                    "managers.active"
                );
                Route::get("managers/banned", "bannedManagers")->name(
                    "managers.banned"
                );
                Route::get(
                    "managers/email-verified",
                    "emailVerifiedManagers"
                )->name("managers.emailVerified");
                Route::get(
                    "managers/email-unverified",
                    "emailUnverifiedManagers"
                )->name("managers.emailUnverified");
                Route::get(
                    "managers/sms-unverified",
                    "smsUnverifiedManagers"
                )->name("managers.smsUnverified");
                Route::get(
                    "managers/sms-verified",
                    "smsVerifiedManagers"
                )->name("managers.smsVerified");

                Route::get("managers/{scope}/search", "search")->name(
                    "managers.search"
                );
                Route::get("manager/detail/{id}", "detail")->name(
                    "managers.detail"
                );
                Route::post("manager/update/{id}", "update")->name(
                    "managers.update"
                );
                Route::get("manager/create", "create")->name("managers.create");
                Route::post("manager/store", "store")->name("managers.store");
                Route::post(
                    "manager/add-sub-balance/{id}",
                    "addSubBalance"
                )->name("managers.addSubBalance");
                /**Temporary Change in laravel 9 */
                Route::get(
                    "manager/send-emails/{id}",
                    "showEmailSingleForm"
                )->name("managers.emails.single");
                Route::post("manager/send-email/{id}", "sendEmailSingle")->name(
                    "managers.email.single"
                );
                Route::get("manager/transactions/{id}", "transactions")->name(
                    "managers.transactions"
                );
                Route::get("manager/deposits/{id}", "deposits")->name(
                    "managers.deposits"
                );
                Route::get(
                    "manager/deposits/via/{method}/{type?}/{managerId}",
                    "depViaMethod"
                )->name("managers.deposits.method");
                Route::get("manager/withdrawals/{id}", "withdrawals")->name(
                    "managers.withdrawals"
                );
                Route::get(
                    "manager/withdrawals/via/{method}/{type?}/{managerId}",
                    "withdrawalsViaMethod"
                )->name("managers.withdrawals.method");
                Route::get("manager/campaigns/{id}", "campaigns")->name(
                    "managers.campaigns"
                );
                // Login History
                Route::get(
                    "managers/login/history/{id}",
                    "managerLoginHistory"
                )->name("managers.login.history.single");

                Route::get("managers/send-email", "showEmailAllForm")->name(
                    "managers.email.all"
                );
                Route::post("managers/send-email", "sendEmailAll")->name(
                    "managers.email.send"
                );
            });
            // Users Manager End

            // Donors Manager Start

            Route::controller(
                App\Http\Controllers\Admin\ManageDonorsController::class
            )->group(function () {
                Route::get("donors", "allDonors")->name("donors.all");
                Route::get("donors/active", "activeDonors")->name(
                    "donors.active"
                );
                Route::get("donors/banned", "bannedDonors")->name(
                    "donors.banned"
                );
                Route::get(
                    "donors/email-verified",
                    "emailVerifiedDonors"
                )->name("donors.emailVerified");
                Route::get(
                    "donors/email-unverified",
                    "emailUnverifiedDonors"
                )->name("donors.emailUnverified");
                Route::get(
                    "donors/sms-unverified",
                    "smsUnverifiedDonors"
                )->name("donors.smsUnverified");
                Route::get("donors/sms-verified", "smsVerifiedDonors")->name(
                    "donors.smsVerified"
                );

                Route::get("donors/{scope}/search", "search")->name(
                    "donors.search"
                );
                Route::get("donor/detail/{id}", "detail")->name(
                    "donors.detail"
                );
                Route::post("donor/update/{id}", "update")->name(
                    "donors.update"
                );
                Route::get(
                    "donor/send-emails/{id}",
                    "showEmailSingleForm"
                )->name("donors.emails.single");
                Route::post("donor/send-email/{id}", "sendEmailSingle")->name(
                    "donors.email.single"
                );
                Route::get("donor/transactions/{id}", "transactions")->name(
                    "donors.transactions"
                );
                Route::get("donor/deposits/{id}", "deposits")->name(
                    "donors.deposits"
                );
                Route::get(
                    "donor/deposits/via/{method}/{type?}/{userId}",
                    "depViaMethod"
                )->name("donors.deposits.method");
                // Login History
                Route::get(
                    "donors/login/history/{id}",
                    "donorLoginHistory"
                )->name("donors.login.history.single");

                Route::get("donors/send-email", "showEmailAllForm")->name(
                    "donors.email.all"
                );
                Route::post("donors/send-email", "sendEmailAll")->name(
                    "donors.email.send"
                );
            });

            // Donors Manager End
            // category
            Route::controller(
                App\Http\Controllers\Admin\CategoryController::class
            )->group(function () {
                Route::get("category", "index")->name("category");
                Route::post("category", "store");

                Route::put("category/{slug}", "updateCategory")->name(
                    "category.update"
                );
            });

            // region
            Route::controller(
                App\Http\Controllers\Admin\RegionController::class
            )->group(function () {
                Route::get("region", "index")->name("region");
                Route::post("region", "store");

                Route::put("region/{slug}", "updateRegion")->name(
                    "region.update"
                );
            });
            // Fundrise

            Route::controller(
                App\Http\Controllers\Admin\FundriseController::class
            )->group(function () {
                Route::get("fundrise/create", "create")->name(
                    "fundrise.create"
                );
                Route::post("fundrise/store", "storeCampaign")->name(
                    "fundrise.store"
                );
                Route::get("fundrise", "showAllFundReq")->name("fundrise");
                Route::get("fundrise/{scope}/search", "search")->name(
                    "fundrise.search"
                );
                Route::get("fundrise/delete/{slug}/{id}", "delete")->name(
                    "fundrise.delete"
                );
                Route::get("fundrise/approve/{slug}/{id}", "editApprove")->name(
                    "fundrise.editApprove"
                );
                Route::post("fundrise/approve/{slug}/{id}", "approve")->name(
                    "fundrise.approve"
                );
                Route::put("fundrise/approve/{slug}/{id}", "reject")->name(
                    "fundrise.reject"
                );

                Route::get("fundrise/edit/{slug}/{id}", "edit")->name(
                    "fundrise.edit"
                );
                Route::post("fundrise/edit/{slug}/{id}", "update")->name(
                    "fundrise.update"
                );

                Route::post("fundrise/featured", "featured")->name(
                    "make.featured"
                );

                Route::get("fudrise/success", "success")->name(
                    "fundrise.success"
                );
                Route::get("fundrise/approved", "approved")->name(
                    "fundrise.approved"
                );
                Route::get("fundrise/pending", "pending")->name(
                    "fundrise.pending"
                );
                Route::get("fundrise/rejected", "rejected")->name(
                    "fundrise.rejected"
                );
                //Route::get('fundrise/running','FundriseController@running')->name('fundrise.running');
                Route::get("fundrise/request", "fundRequest")->name(
                    "fundrise.request"
                );
                Route::get(
                    "fundrise/request/edit/{slug}/{id}",
                    "fundRequestEdit"
                )->name("fundrise.request.edit");
                Route::post(
                    "fundrise/request/edit/{slug}/{id}",
                    "fundRequestEditApproved"
                );
                Route::put(
                    "fundrise/request/edit/{slug}/{id}",
                    "fundRequestEditrejected"
                );
                Route::get(
                    "fundrise/request/delete/{slug}/{id}",
                    "fundRequestDelete"
                )->name("fundrise.request.delete");
                Route::get("fundrise/review", "fundReview")->name(
                    "fundrise.review"
                );
                Route::post("fundrise/review", "fundReviewPublished");
            });

            // Blog Post

            Route::controller(
                App\Http\Controllers\Admin\BlogCategoryController::class
            )->group(function () {
                Route::get("blog/category", "index")->name("blog.category");
                Route::post("blog/category", "store")->name("blog.store");
                Route::put("blog/category/{slug}", "updateCategory")->name(
                    "blog.category.update"
                );
            });

            Route::controller(
                App\Http\Controllers\Admin\BlogController::class
            )->group(function () {
                Route::get("blog/posts/all", "index")->name("blog.posts.all");
                Route::get("blog/posts/approved", "approved")->name(
                    "blog.posts.approved"
                );
                Route::get("blog/posts/pending", "pending")->name(
                    "blog.posts.pending"
                );
                Route::get("blog/posts/rejected", "rejected")->name(
                    "blog.posts.rejected"
                );
                Route::get("blog/post/create", "create")->name(
                    "blog.post.create"
                );
                Route::post("blog/post/store", "store")->name(
                    "blog.post.store"
                );

                Route::get("blog/post/details/{slug}/{id}", "details")->name(
                    "blog.post.details"
                );

                Route::get("blog/post/edit/{slug}/{id}", "edit")->name(
                    "blog.post.edit"
                );
                Route::post("blog/post/edit/{slug}/{id}", "update")->name(
                    "blog.post.update"
                );
                Route::get("blog/post/delete/{slug}", "delete")->name(
                    "blog.post.delete"
                );
                Route::get("blog/post/review", "review")->name(
                    "blog.post.review"
                );
                Route::post("blog/post/review", "reviewUpdate")->name(
                    "blog.post.review.update"
                );
            });

            // Donation

            //Route::get('donation/all','FundriseController@allDonor')->name('donor');

            // Subscriber
            Route::controller(
                App\Http\Controllers\Admin\SubscriberController::class
            )->group(function () {
                Route::get("subscriber", "index")->name("subscriber.index");
                Route::get("subscriber/send-emails", "sendEmailForm")->name(
                    "subscriber.sendEmail"
                );
                Route::post("subscriber/remove", "remove")->name(
                    "subscriber.remove"
                );
                Route::post("subscriber/send-email", "sendEmail")->name(
                    "subscriber.sendEmails"
                );
            });

            // Deposit Gateway
            Route::name("gateway.")
                ->prefix("gateway")
                ->group(function () {
                    // Automatic Gateway

                    Route::controller(
                        App\Http\Controllers\Admin\GatewayController::class
                    )->group(function () {
                        Route::get("automatic", "index")->name(
                            "automatic.index"
                        );
                        Route::get("automatic/edit/{alias}", "edit")->name(
                            "automatic.edit"
                        );
                        Route::post("automatic/update/{code}", "update")->name(
                            "automatic.update"
                        );
                        Route::post("automatic/remove/{code}", "remove")->name(
                            "automatic.remove"
                        );
                        Route::post("automatic/activate", "activate")->name(
                            "automatic.activate"
                        );
                        Route::post("automatic/deactivate", "deactivate")->name(
                            "automatic.deactivate"
                        );
                    });
                    Route::controller(
                        App\Http\Controllers\Admin\ManualGatewayController::class
                    )->group(function () {
                        Route::get("manual", "index")->name("manual.index");
                        Route::get("manual/new", "create")->name(
                            "manual.create"
                        );
                        Route::post("manual/new", "store")->name(
                            "manual.store"
                        );
                        Route::get("manual/edit/{alias}", "edit")->name(
                            "manual.edit"
                        );
                        Route::post("manual/update/{id}", "update")->name(
                            "manual.update"
                        );
                        Route::post("manual/activate", "activate")->name(
                            "manual.activate"
                        );
                        Route::post("manual/deactivate", "deactivate")->name(
                            "manual.deactivate"
                        );
                    });
                    // Manual Methods
                });

            Route::name("deposit.")
                ->prefix("deposit")
                ->group(function () {
                    Route::controller(
                        App\Http\Controllers\Admin\DepositController::class
                    )->group(function () {
                        Route::get("/", "deposit")->name("list");
                        Route::get("pending", "pending")->name("pending");
                        Route::get("rejected", "rejected")->name("rejected");
                        Route::get("approved", "approved")->name("approved");
                        Route::get("successful", "successful")->name(
                            "successful"
                        );
                        Route::get("details/{id}", "details")->name("details");

                        Route::post("reject", "reject")->name("reject");
                        Route::post("approve", "approve")->name("approve");
                        Route::get("/{scope}/search", "search")->name("search");
                    });
                });

            // Managers Report

            Route::controller(
                App\Http\Controllers\Admin\ManagersReportController::class
            )->group(function () {
                Route::get("report/manager/transaction", "transaction")->name(
                    "report.manager.transaction"
                );
                Route::get(
                    "report/manager/transaction/search",
                    "transactionSearch"
                )->name("report.manager.transaction.search");
                Route::get(
                    "report/manager/login/history",
                    "loginHistory"
                )->name("report.manager.login.history");
                Route::get(
                    "report/manager/login/history/{scope}/search",
                    "loginHistorySearch"
                )->name("report.manager.login.history.search");
                Route::get(
                    "report/manager/login/ipHistory/{ip}",
                    "loginIpHistory"
                )->name("report.manager.login.ipHistory");
            });

            // Bloggers Report
            Route::controller(
                App\Http\Controllers\Admin\BloggersReportController::class
            )->group(function () {
                Route::get(
                    "report/blogger/login/history",
                    "loginHistory"
                )->name("report.blogger.login.history");
                Route::get(
                    "report/blogger/login/ipHistory/{ip}",
                    "loginIpHistory"
                )->name("report.blogger.login.ipHistory");
                Route::get(
                    "report/blogger/login/history/{scope}/search",
                    "loginHistorySearch"
                )->name("report.blogger.login.history.search");
            });

            /*
                // Rmds Report
                Route::get('report/rmd/login/history', 'RmdsReportController@loginHistory')->name('report.rmd.login.history');
                Route::get('report/rmd/login/ipHistory/{ip}', 'RmdsReportController@loginIpHistory')->name('report.rmd.login.ipHistory');
                Route::get('report/rmd/login/history/{scope}/search', 'RmdsReportController@loginHistorySearch')->name('report.rmd.login.history.search');
                */
            // Donors Report

            Route::controller(
                App\Http\Controllers\Admin\DonorsReportController::class
            )->group(function () {
                Route::get("report/donor/transaction", "transaction")->name(
                    "report.donor.transaction"
                );
                Route::get(
                    "report/donor/transaction/search",
                    "transactionSearch"
                )->name("report.donor.transaction.search");
                Route::get("report/donor/login/history", "loginHistory")->name(
                    "report.donor.login.history"
                );
                Route::get(
                    "report/donor/login/history/{scope}/search",
                    "loginHistorySearch"
                )->name("report.donor.login.history.search");
                Route::get(
                    "report/donor/login/ipHistory/{ip}",
                    "loginIpHistory"
                )->name("report.donor.login.ipHistory");
            });

            // WITHDRAW SYSTEM
            Route::name("withdraw.")
                ->prefix("withdraw")
                ->group(function () {
                    Route::controller(
                        App\Http\Controllers\Admin\WithdrawalController::class
                    )->group(function () {
                        Route::get("pending", "pending")->name("pending");
                        Route::get("approved", "approved")->name("approved");
                        Route::get("rejected", "rejected")->name("rejected");
                        Route::get("processing", "processing")->name(
                            "processing"
                        );
                        Route::get("completed", "completed")->name("completed");
                        Route::get("log", "log")->name("log");
                        Route::get(
                            "via/{method_id}/{type?}",
                            "logViaMethod"
                        )->name("method");
                        Route::get("{scope}/search", "search")->name("search");
                        Route::get("date-search/{scope}", "dateSearch")->name(
                            "dateSearch"
                        );
                        Route::get("details/{id}", "details")->name("details");
                        Route::post("approve", "approve")->name("approve");
                        Route::post("reject", "reject")->name("reject");
                    });
                    // Withdraw Method
                    Route::controller(
                        App\Http\Controllers\Admin\WithdrawMethodController::class
                    )->group(function () {
                        Route::get("method/", "methods")->name("method.index");
                        Route::get("method/create", "create")->name(
                            "method.create"
                        );
                        Route::post("method/create", "store")->name(
                            "method.store"
                        );
                        Route::get("method/edit/{id}", "edit")->name(
                            "method.edit"
                        );
                        Route::post("method/edit/{id}", "update")->name(
                            "method.update"
                        );
                        Route::post("method/activate", "activate")->name(
                            "method.activate"
                        );
                        Route::post("method/deactivate", "deactivate")->name(
                            "method.deactivate"
                        );
                    });
                });

            Route::name("support.")
                ->prefix("support")
                ->group(function () {
                    Route::controller(
                        App\Http\Controllers\Admin\SupportTicketController::class
                    )->group(function () {
                        Route::get("tickets", "tickets")->name("ticket");
                        Route::get("tickets/pending", "pendingTicket")->name(
                            "ticket.pending"
                        );
                        Route::get("tickets/closed", "closedTicket")->name(
                            "ticket.closed"
                        );
                        Route::get("tickets/answered", "answeredTicket")->name(
                            "ticket.answered"
                        );
                        Route::get("tickets/view/{id}", "ticketReply")->name(
                            "ticket.view"
                        );
                        Route::put(
                            "ticket/reply/{id}",
                            "ticketReplySend"
                        )->name("ticket.reply");
                        Route::get(
                            "ticket/download/{ticket}",
                            "ticketDownload"
                        )->name("ticket.download");
                        Route::post("ticket/delete", "ticketDelete")->name(
                            "ticket.delete"
                        );
                    });
                });

            // Admin Support

            // Language Manager
            Route::controller(
                App\Http\Controllers\Admin\LanguageController::class
            )->group(function () {
                Route::get("/language", "langManage")->name("language-manage");
                Route::post("/language", "langStore")->name(
                    "language-manage-store"
                );
                Route::delete("/language/delete/{id}", "langDel")->name(
                    "language-manage-del"
                );
                Route::post("/language/update/{id}", "langUpdatepp")->name(
                    "language-manage-update"
                );
                Route::get("/language/edit/{id}", "langEdit")->name(
                    "language-key"
                );
                Route::put("/language/keyword-update/{id}", "langUpdate")->name(
                    "language.key-update"
                );
                Route::post("/language/import", "langImport")->name(
                    "language.import_lang"
                );

                Route::post("store-lang-key/{id}", "storeLanguageJson")->name(
                    "store-lang-key"
                );
                Route::post("delete-lang-key/{id}", "deleteLanguageJson")->name(
                    "delete-lang-key"
                );
                Route::post("update-lang-key/{id}", "updateLanguageJson")->name(
                    "update-lang-key"
                );
            });

            // General Setting
            Route::controller(
                App\Http\Controllers\Admin\GeneralSettingController::class
            )->group(function () {
                Route::get("general-setting", "index")->name("setting.index");
                Route::post("general-setting", "update")->name(
                    "setting.update"
                );

                // Logo-Icon
                Route::get("setting/logo-icons", "logoIcon")->name(
                    "setting.logo-icons"
                );
                Route::post("setting/logo-icon", "logoIconUpdate")->name(
                    "setting.logo-icon"
                );
            });
            // Plugin
            Route::controller(
                App\Http\Controllers\Admin\ExtensionController::class
            )->group(function () {
                Route::get("extensions", "index")->name("extensions.index");
                Route::post("extensions/update/{id}", "update")->name(
                    "extensions.update"
                );
                Route::post("extensions/activate", "activate")->name(
                    "extensions.activate"
                );
                Route::post("extensions/deactivate", "deactivate")->name(
                    "extensions.deactivate"
                );
            });

            Route::controller(
                App\Http\Controllers\Admin\EmailTemplateController::class
            )->group(function () {
                Route::get("email-template/globals", "emailTemplate")->name(
                    "email-template.globals"
                );
                Route::post(
                    "email-template/global",
                    "emailTemplateUpdate"
                )->name("email-template.global");
                Route::get("email-template/settings", "emailSetting")->name(
                    "email-template.settings"
                );
                Route::post(
                    "email-template/setting",
                    "emailSettingUpdate"
                )->name("email-template.setting");
                Route::get("email-template/index", "index")->name(
                    "email-template.index"
                );
                Route::get("email-template/{id}/edit", "edit")->name(
                    "email-template.edit"
                );
                Route::post("email-template/{id}/update", "update")->name(
                    "email-template.update"
                );
                Route::post(
                    "email-template/send-test-mail",
                    "sendTestMail"
                )->name("email-template.sendTestMail");
            });
            Route::controller(
                App\Http\Controllers\Admin\SmsTemplateController::class
            )->group(function () {
                Route::get("sms-template/globals", "smsSetting")->name(
                    "sms-template.globals"
                );
                Route::post("sms-template/global", "smsSettingUpdate")->name(
                    "sms-template.global"
                );
                Route::get("sms-template/index", "index")->name(
                    "sms-template.index"
                );
                Route::get("sms-template/edit/{id}", "edit")->name(
                    "sms-template.edit"
                );
                Route::post("sms-template/update/{id}", "update")->name(
                    "sms-template.update"
                );
                Route::post(
                    "email-template/send-test-sms",
                    "sendTestSMS"
                )->name("email-template.sendTestSMS");
            });
            // SEO

            // Frontend
            Route::name("frontend.")
                ->prefix("frontend")
                ->group(function () {
                    Route::controller(
                        App\Http\Controllers\Admin\FrontendController::class
                    )->group(function () {
                        Route::get("seo", "seoEdit")->name("seo");
                        Route::get("templates", "templates")->name("templates");
                        Route::post("templates", "templatesActive")->name(
                            "templates.active"
                        );

                        Route::get(
                            "frontend-sections/{key}",
                            "frontendSections"
                        )->name("sections");
                        Route::post(
                            "frontend-content/{key}",
                            "frontendContent"
                        )->name("sections.content");
                        Route::get(
                            "frontend-element/{key}/{id?}",
                            "frontendElement"
                        )->name("sections.element");
                        Route::post("remove", "remove")->name("remove");
                    });
                    // Page Builder
                    Route::controller(
                        App\Http\Controllers\Admin\PageBuilderController::class
                    )->group(function () {
                        Route::get("manage-pages", "managePages")->name(
                            "manage.pages"
                        );
                        Route::post("manage-pages", "managePagesSave")->name(
                            "manage.pages.save"
                        );
                        Route::patch("manage-pages", "managePagesUpdate")->name(
                            "manage.pages.update"
                        );
                        Route::delete(
                            "manage-pages",
                            "managePagesDelete"
                        )->name("manage.pages.delete");
                        Route::get(
                            "manage-section/{id}",
                            "manageSection"
                        )->name("manage.section");
                        Route::post(
                            "manage-section/{id}",
                            "manageSectionUpdate"
                        )->name("manage.section.update");
                    });
                });
        });
    });

/*
|--------------------------------------------------------------------------
| Start User Area
|--------------------------------------------------------------------------
*/
//Managers routes start
Route::name("user.")->group(function () {
    // Route::namespace('Auth')->group(function(){
    Route::controller(App\Http\Controllers\Auth\LoginController::class)->group(
        function () {
            Route::get("/login", "showLoginForm")->name("login");
            Route::post("/login", "login")->name("Login");
            Route::get("logout", "logoutGet")->name("logout");
        }
    );



    Route::controller(
        App\Http\Controllers\Auth\RegisterController::class
    )->group(function () {
        Route::get("register", "showRegistrationForm")->name("register");
        Route::post("register", "register")
            ->middleware("regStatus")
            ->name("register.store");
    });

    // });

    Route::controller(App\Http\Controllers\CampaignController::class)->group(
        function () {
            Route::get("campaign/details/{slug}/{id}", "details")->name(
                "campaign.details"
            );
            Route::get("campaign/{id}", "filterCampaign")->name(
                "campaign.filter"
            );
            Route::get("price/filter", "filterCampaignByPrice")->name(
                "price.filter"
            );
            Route::get("date/filter", "filterCampaignByDate")->name(
                "date.filter"
            );
            Route::get("search/filter", "searchFilter")->name("search.filter");
            Route::get(
                "campaign/checkbox/filter",
                "campaignFilterByCheckbox"
            )->name("checkbox.filter");
        }
    );

    //"temporay Subscribe
    Route::post("subscribe", [SiteController::class, "subscribe"])->name(
        "subscribe"
    );
    // // About
    Route::get("about", [
        App\Http\Controllers\UserController::class,
        "about",
    ])->name("about");

    // Comment
    Route::post("campaign/comments", [
        App\Http\Controllers\CommentController::class,
        "comment",
    ])->name("campaign.comment");

    // policy
    Route::get("site/{slug}", [SiteController::class, "policy"])->name("site");
    Route::controller(
        App\Http\Controllers\Auth\ForgotPasswordController::class
    )->group(function () {
        Route::get("password/reset", "showLinkRequestForm")->name(
            "password.request"
        );
        Route::post("password/email", "sendResetLinkEmail")->name(
            "password.email"
        );
        Route::get("password/code-verify", "codeVerify")->name(
            "password.code_verify"
        );
        Route::post("password/verify-code", "verifyCode")->name(
            "password.verify-code"
        );
    });
    Route::controller(
        App\Http\Controllers\Auth\ResetPasswordController::class
    )->group(function () {
        Route::post("password/reset", "reset")->name("password.update");
        Route::get("password/reset/{token}", "showResetForm")->name(
            "password.reset"
        );
    });

});

Route::name("user.")
    ->prefix("user")
    ->group(function () {



        Route::middleware("auth")->group(function () {

            Route::controller(
                App\Http\Controllers\TicketController::class
            )->group(function (){
                Route::get('/support/ticket','supportTicket')->name('support.ticket');
                Route::get('/ticket/open','openSupportTicket')->name('ticket.open');
                Route::post('/ticket/store','storeSupportTicket')->name('ticket.store');
                Route::get('/ticket/view/{ticket}','viewTicket')->name('ticket.view');
                Route::put('/ticket/reply/{ticket}','replyTicket')->name('ticket.reply');
                Route::get('/ticket/download/{ticket}','ticketDownload')->name('ticket.download');

            });

            Route::prefix("general_donation")
                ->name("general_donation.")
                ->namespace("GeneralDonation")
                ->group(function () {
                    Route::resource("program", "ProgramController");
                    Route::get("logs", [
                        ProgramController::class,
                        "logs",
                    ])->name("logs");
                    Route::get("log/details/{id}", [
                        ProgramController::class,
                        "logDetails",
                    ])->name("log.details");
                });
            Route::controller(
                App\Http\Controllers\AuthorizationController::class
            )->group(function () {
                Route::get("authorization", "authorizeForm")->name(
                    "authorization"
                );
                Route::get("resend-verify", "sendVerifyCode")->name(
                    "send_verify_code"
                );
                Route::post("verify-email", "emailVerification")->name(
                    "verify_email"
                );
                Route::post("verify-sms", "smsVerification")->name(
                    "verify_sms"
                );
                Route::post("verify-g2fa", "g2faVerification")->name(
                    "go2fa.verify"
                );
            });

            Route::middleware(["isManager", "checkStatus"])->group(function () {
                Route::get("dashboard", [
                    App\Http\Controllers\UserController::class,
                    "home",
                ])->name("home");

                Route::controller(
                    App\Http\Controllers\DonationController::class
                )->group(function () {
                    Route::get("donation/log", "donationLog")->name(
                        "donation.log"
                    );
                    Route::get(
                        "donation/details/{id}",
                        "donationDetails"
                    )->name("donation.details");
                });

                // Fundrise
                Route::controller(
                    App\Http\Controllers\CampaignController::class
                )->group(function () {
                    Route::get("campaign", "create")->name("fundrise.create");
                    Route::get("campaign/edit/{slug}/{id}", "edit")->name(
                        "fundrise.edit"
                    );
                    Route::post("campaign/edit/{slug}/{id}", "update")->name(
                        "fundrise.update"
                    );
                    Route::post("campaign", "store")->name("fundrise.store");
                    Route::get("campaign/all", "showAllFundrise")->name(
                        "fundrise.all"
                    );
                    //Route::get('campaign/edit/{slug?}/{id?}','CampaignController@editRequest')->name('fundrise.edit');
                    //Route::post('campaign/edit/{slug?}/{id?}','CampaignController@sendRequest');
                    Route::get("campaign/stop/{id}", "campaignStop")->name(
                        "fundrise.stop"
                    );
                    Route::get(
                        "campaign/complete/{id}",
                        "campaignComplete"
                    )->name("fundrise.makeComplete");

                    Route::get("campaign/delete/{slug}/{id}", "delete")->name(
                        "fundrise.delete"
                    );
                    Route::get("campaign/{scope}/search", "search")->name(
                        "fundrise.search"
                    );
                    Route::get("campaign/approved", "approvedCampaign")->name(
                        "fundrise.approved"
                    );
                    Route::get("campaign/paused", "paused")->name(
                        "fundrise.paused"
                    );
                    Route::get("campaign/rejected", "rejectedCampaign")->name(
                        "fundrise.rejected"
                    );
                    Route::get("campaign/pending", "pending")->name(
                        "fundrise.pending"
                    );
                    Route::get("campaign/success", "complete")->name(
                        "fundrise.complete"
                    );
                    Route::get("campaign/expired", "expired")->name(
                        "fundrise.expired"
                    );

                    Route::get(
                        "campaign/details/{slug}/{id}",
                        "detailsSingleCampaign"
                    )->name("campaign.view");
                });
                Route::controller(
                    App\Http\Controllers\UserController::class
                )->group(function () {
                    //profile settings
                    Route::get("profile-setting", "profile")->name(
                        "profile-setting"
                    );
                    Route::post("profile-setting", "submitProfile");

                    Route::get("change-password", "changePassword")->name(
                        "change-password"
                    );
                    Route::post("change-password", "submitPassword");

                    //2FA
                    Route::get("twofactor", "show2faForm")->name("twofactor");
                    Route::post("twofactor/enable", "create2fa")->name(
                        "twofactor.enable"
                    );
                    Route::post("twofactor/disable", "disable2fa")->name(
                        "twofactor.disable"
                    );

                    // Deposit
                    Route::get("donation/history", "depositHistory")
                        ->name("deposit.history")
                        ->withoutMiddleware(["auth", "checkStatus"]);

                    // Withdraw
                    //Withdraw bank account settings
                    Route::get("withdraw/settings", "withdrawalSettings")->name(
                        "withdraw.settings"
                    );
                    Route::post(
                        "withdraw/settings",
                        "storeWithdrawalSettings"
                    )->name("withdraw.settings.submit");

                    Route::get(
                        "/withdraw/{campaign_id}",
                        "withdrawMoney"
                    )->name("withdraw.method");
                    Route::post(
                        "/withdraw/{campaign_id}",
                        "withdrawStore"
                    )->name("withdraw.request");
                    Route::get(
                        "/withdraw/preview/{campaign_id}",
                        "withdrawPreview"
                    )->name("withdraw.preview");
                    Route::post(
                        "/withdraw/preview/{campaign_id}",
                        "withdrawSubmit"
                    )->name("withdraw.submit");
                    Route::get("/withdraw/history/all", "withdrawLogAll")->name(
                        "withdraw.history.all"
                    );
                    Route::get(
                        "/withdraw/history/{campaign_id}",
                        "withdrawLog"
                    )->name("withdraw.history");
                });
            });
        });
    });
//Managers routes end
//Donors routes start
Route::middleware(["isDonor", "checkStatus"])
    ->prefix("donor")
    ->name("donor.")
    ->group(function () {
        Route::controller(
            App\Http\Controllers\DonationController::class
        )->group(function () {
            Route::get("donate", "donation")->name("donate");
            Route::post("donate/insert", "donationInsert")->name(
                "donation.insert"
            );
            Route::get("donate/preview", "preview")->name("donation.preview");
            Route::get("/invoice/{trx}", "invoice")->name("donation.invoice");
        });

        // Deposit
        Route::controller(
            App\Http\Controllers\Gateway\PaymentController::class
        )->group(function () {
            Route::any("donate/deposit", "deposit")->name("deposit");

            Route::post("donate/deposit/insert", "depositInsert")->name(
                "deposit.insert"
            );
            Route::get("donate/deposit/preview", "depositPreview")->name(
                "deposit.preview"
            );
            Route::get("donate/deposit/confirm", "depositConfirm")
                ->name("deposit.confirm")
                ->withoutMiddleware(["auth", "checkStatus", "isDonor"]);

            Route::get("donate/deposit/manual", "manualDepositConfirm")
                ->name("deposit.manual.confirm")
                ->withoutMiddleware(["auth", "checkStatus", "isDonor"]);
            Route::post("donate/deposit/manual", "manualDepositUpdate")
                ->name("deposit.manual.update")
                ->withoutMiddleware(["auth", "checkStatus", "isDonor"]);
        });
    });

// Route::middleware(['isDonor','checkStatus'])->namespace('Donor')->prefix('donor')->name('donor.')->group(function () {

Route::middleware(["isDonor", "checkStatus"])
    ->prefix("donor")
    ->name("donor.")
    ->group(function () {
        Route::controller(
            App\Http\Controllers\Donor\DonorController::class
        )->group(function () {
            Route::any("/checkout", "checkout")
                ->name("checkout")
                ->withoutMiddleware(["auth", "checkStatus", "isDonor"]);
            Route::get("/deposit/history", "depositHistory")->name(
                "deposit.history"
            );
            Route::any("/invoice/{campaign_id}", "invoice")->name("invoice");

            Route::get("dashboard", "home")->name("home");

            Route::get("profile-setting", "profile")->name("profile-setting");
            Route::post("profile-setting", "submitProfile");
            Route::get("change-password", "changePassword")->name(
                "change-password"
            );
            Route::post("change-password", "submitPassword");

            //2FA
            Route::get("twofactor", "show2faForm")->name("twofactor");
            Route::post("twofactor/enable", "create2fa")->name(
                "twofactor.enable"
            );
            Route::post("twofactor/disable", "disable2fa")->name(
                "twofactor.disable"
            );
        });
        Route::controller(
            App\Http\Controllers\TicketController::class
        )->group(function (){
            Route::get('/support/ticket','supportTicket')->name('support.ticket');
            Route::get('/ticket/open','openSupportTicket')->name('ticket.open');
            Route::post('/ticket/store','storeSupportTicket')->name('ticket.store');
            Route::get('/ticket/view/{ticket}','viewTicket')->name('ticket.view');
            Route::put('/ticket/reply/{ticket}','replyTicket')->name('ticket.reply');
            Route::get('/ticket/download/{ticket}','ticketDownload')->name('ticket.download');

        });
    });
//Donors routes end

//Bloggers routes start
// Route::middleware(['isBlogger','checkStatus'])->namespace('Blogger')->prefix('blogger')->name('blogger.')->group(function () {
Route::middleware(["isBlogger", "checkStatus"])
    ->prefix("blogger")
    ->name("blogger.")
    ->group(function () {
        Route::controller(
            App\Http\Controllers\Blogger\BlogController::class
        )->group(function () {
            Route::get("dashboard", "index")->name("home");
            Route::get("blog/posts", "index")->name("blog.index");
            Route::get("blog/post/create", "create")->name("blog.post.create");
            Route::post("blog/post/store", "store")->name("blog.post.store");

            Route::get("blog/post/details/{slug}/{id}", "details")->name(
                "blog.post.details"
            );

            Route::get("blog/post/edit/{slug}/{id}", "edit")->name(
                "blog.post.edit"
            );
            Route::post("blog/post/edit/{slug}/{id}", "update")->name(
                "blog.post.update"
            );
            Route::get("blog/post/delete/{id}", "delete")->name(
                "blog.post.delete"
            );
            Route::get("blog/post/review", "review")->name("blog.post.review");
            Route::post("blog/post/review", "reviewUpdate")->name(
                "blog.post.review.update"
            );
        });

        Route::controller(
            App\Http\Controllers\Blogger\BloggerController::class
        )->group(function () {
            Route::get("profile-setting", "profile")->name("profile-setting");
            Route::post("profile-setting", "submitProfile");
            Route::get("change-password", "changePassword")->name(
                "change-password"
            );
            Route::post("change-password", "submitPassword");

            //2FA
            Route::get("twofactor", "show2faForm")->name("twofactor");
            Route::post("twofactor/enable", "create2fa")->name(
                "twofactor.enable"
            );
            Route::post("twofactor/disable", "disable2fa")->name(
                "twofactor.disable"
            );
        });
    });
//Bloggers routes end

//Rmds routes start
Route::middleware(["isRmd", "checkStatus"])
    ->prefix("rmd")
    ->name("rmd.")
    ->group(function () {
        Route::controller(App\Http\Controllers\Rmd\RmdController::class)->group(
            function () {
                Route::get("dashboard", "index")->name("home");

                Route::get("profile-setting", "profile")->name(
                    "profile-setting"
                );
                Route::post("profile-setting", "submitProfile");
                Route::get("change-password", "changePassword")->name(
                    "change-password"
                );
                Route::post("change-password", "submitPassword");

                Route::get("withdrawals/{scope}/search", "search")->name(
                    "withdraw.search"
                );
                Route::post("withdrawals/setStatus/{id}", "setStatus")->name(
                    "withdraw.setStatus"
                );
                Route::get(
                    "withdrawals/date-search/{scope}",
                    "dateSearch"
                )->name("withdraw.dateSearch");
                Route::get("withdrawals/all", "all")->name("withdraw.all");
                Route::get("withdrawals/approved", "approved")->name(
                    "withdraw.approved"
                );
                Route::get("withdrawals/processing", "processing")->name(
                    "withdraw.processing"
                );
                Route::get("withdrawals/completed", "completed")->name(
                    "withdraw.completed"
                );
                Route::get("withdrawals/details/{id}", "details")->name(
                    "withdraw.details"
                );

                //2FA
                Route::get("twofactor", "show2faForm")->name("twofactor");
                Route::post("twofactor/enable", "create2fa")->name(
                    "twofactor.enable"
                );
                Route::post("twofactor/disable", "disable2fa")->name(
                    "twofactor.disable"
                );
            }
        );
    });
//Rmds routes end
Route::controller(App\Http\Controllers\SiteController::class)->group(
    function () {
        Route::get("/contact", "contact")->name("contact");
        Route::post("/contact", "contactSubmit")->name("contact.send");
        Route::get("/change/{lang?}", "changeLanguage")->name("lang");

        Route::get("blog/details/{id}/{slug}", "blogDetails")->name(
            "blog.details"
        );

        Route::get("placeholder-image/{size}", "placeholderImage")->name(
            "placeholderImage"
        );

        Route::get("/", "index")->name("home");
        Route::get("/", "index")->name("home");
    }
);
Route::controller(App\Http\Controllers\VolunteerController::class)->group(
    function () {
        Route::get("join-as/volunteers", "index")->name("volunteers");
        Route::post("join-as/volunteer", "volunteerStore")->name("volunteer");
        Route::get("volunteer/list", "volunteerList")->name("volunteer.list");
        Route::get("volunteer/search/filter", "volunteerSearch")->name(
            "volunteer.search.filter"
        );
        Route::get(
            "volunteer/search/country",
            "volunteerSearchByCountry"
        )->name("volunteer.search.country");
    }
);

//Campaign
Route::get("campaigns", [
    App\Http\Controllers\CampaignController::class,
    "showAll",
])->name("campaigns");
Route::get("regions", [RegionController::class, "index"])->name("regions");
Route::get("region/{slug}/{id}", [
    RegionController::class,
    "regionCampaigns",
])->name("region.campaigns");
Route::get("region/{region_slug}/{region_id}/{username}/{user_id}", [
    RegionController::class,
    "userCampaigns",
])->name("region.user.campaigns");
Route::get("category/{name}", [
    CategoryController::class,
    "categoryCampaigns",
])->name("category.campaigns");
Route::get("/{slug}", [SiteController::class, "pages"])->name("pages");

//Cart
Route::controller(App\Http\Controllers\CartController::class)->group(
    function () {
        Route::post("/cart/{id}", "add")->name("cart.add");
        Route::patch("/cart/update", "update")->name("cart.update");
        Route::delete("/cart/remove", "remove")->name("cart.delete");
    }
);

// Blog Post
Route::get("blogger/pendingApproval", [
    App\Http\Controllers\Blogger\BloggerController::class,
    "pendingApproval",
])->name("blogger.pendingApproval");

Route::controller(App\Http\Controllers\BlogPostController::class)->group(
    function () {
        Route::get("blog/posts", "index")->name("blog.post.index");
        Route::get("blog/user/{username}", "userPosts")->name(
            "blog.post.byuser"
        );
        Route::get("blog//post/{slug}", "search")->name("blog.post.search");
        Route::get("blog/post/details/{slug}/{id}", "showBlog")->name(
            "blog.post.details"
        );
        Route::post("blog/post/details/{slug}/{id}", "leaveComment")->name(
            "blog.post.comment"
        );
        Route::get("blog/post/search", "ajax")->name("blog.post.ajax");
    }
);
