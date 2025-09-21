<?php

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Mail;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Str;


function sidebarVariation(){

    /// for sidebar
    $variation['sidebar'] = 'bg_img';

    //for selector
    $variation['selector'] = 'capsule--rounded';

     //for overlay
    $variation['overlay'] = 'overlay--indigo';

    //Opacity
    $variation['opacity'] = 'overlay--opacity-8'; // 1-10

    return $variation;

}

function systemDetails()
{
    $system['name'] = 'AKF Campaign Manager';
    $system['version'] = '1';
    return $system;
}


function get_image($image, $clean = '')
{
    return file_exists($image) && is_file($image) ? asset($image) . $clean : asset('assets/images/default.png');
}


function slug($string)
{
    return Illuminate\Support\Str::slug($string);
}


function shortDescription($string, $length = 120)
{
    return Illuminate\Support\Str::limit($string, $length);
}


function shortCodeReplacer($shortCode, $replace_with, $template_string)
{
    return str_ireplace($shortCode, $replace_with, $template_string);
}


function verificationCode($length)
{
    if ($length == 0) return 0;
    $min = pow(10, $length - 1);
    $max = 0;
    while ($length > 0 && $length--) {
        $max = ($max * 10) + 9;
    }
    return random_int($min, $max);
}

function getNumber($length = 8)
{
    $characters = '1234567890';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}



//moveable
function uploadImage($file, $location, $size = null, $old = null, $thumb = null)
{
    $path = makeDirectory($location);
    if (!$path) throw new Exception('File could not been created.');

    if (!empty($old)) {
        removeFile($location . '/' . $old);
        removeFile($location . '/thumb_' . $old);
    }


    $filename = uniqid() . time() . '.' . $file->getClientOriginalExtension();


    $image = Image::make($file);

    /*
    if (!empty($size)) {
        $size = explode('x', strtolower($size));
        $image->resize($size[0], $size[1]);
    }*/
    $image->save($location . '/' . $filename);
    /*
    if (!empty($thumb)) {

        $thumb = explode('x', $thumb);
        Image::make($file)->resize($thumb[0], $thumb[1])->save($location . '/thumb_' . $filename);
    }
    */
    return $filename;
}

function makeDirectory($path)
{
    if (file_exists($path)) return true;
    return mkdir($path, 0755, true);
}


function removeFile($path)
{
    return file_exists($path) && is_file($path) ? @unlink($path) : false;
}


function activeTemplate($asset = false)
{

    $gs = GeneralSetting::first(['active_template']);
    // dd($gs);
    $template = $gs->active_template;

    $sess = session()->get('template');

    if (trim($sess) != null) {
        $template = $sess;
    }
    if ($asset) return 'assets/templates/' . $template . '/';
    return 'templates.' . $template . '.';
}

function activeTemplateName()
{
    $gs = GeneralSetting::first(['active_template']);
    $template = $gs->active_template;
    $sess = session()->get('template');
    if (trim($sess) != null) {
        $template = $sess;
    }
    return $template;
}


function reCaptcha()
{
    $reCaptcha = \App\Models\Extension::where('act', 'google-recaptcha2')->where('status', 1)->first();
    return $reCaptcha ? $reCaptcha->generateScript() : '';
}


function analytics()
{
    $reCaptcha = \App\Models\Extension::where('act', 'google-analytics')->where('status', 1)->first();
    return $reCaptcha ? $reCaptcha->generateScript() : '';
}

function tawkto()
{
    $reCaptcha = \App\Models\Extension::where('act', 'tawk-chat')->where('status', 1)->first();
    return $reCaptcha ? $reCaptcha->generateScript() : '';
}

function fbcomment()
{
    $comment = \App\Models\Extension::where('act', 'fb-comment')->where('status',1)->first();
    return  $comment ? $comment->generateScript() : '';
}

function getCustomCaptcha($height = 46, $width = '300px', $bgcolor = '#003', $textcolor = '#abc')
{
    $textcolor = '#'.App\Models\GeneralSetting::first()->base_color;
    $captcha = \App\Models\Extension::where('act', 'custom-captcha')->where('status', 1)->first();

    $code = rand(100000, 999999);
    $char = str_split($code);
    $ret = '<link href="https://fonts.googleapis.com/css?family=Henny+Penny&display=swap" rel="stylesheet">';
    $ret .= '<div style="height: ' . $height . 'px; line-height: ' . $height . 'px; width:' . $width . '; text-align: center; background-color: ' . $bgcolor . '; color: ' . $textcolor . '; font-size: ' . ($height - 20) . 'px; font-weight: bold; letter-spacing: 20px; font-family: \'Henny Penny\', cursive;  -webkit-user-select: none; -moz-user-select: none;-ms-user-select: none;user-select: none;  display: flex; justify-content: center;">';
    foreach ($char as $value) {
        $ret .= '<span style=" font-size:25px; padding-top:5px;color:#fff;    float:left;     -webkit-transform: rotate(' . rand(-60, 60) . 'deg);">' . $value . '</span>';
    }
    $ret .= '</div>';
    $captchaSecret = hash_hmac('sha256', $code, $captcha->shortcode->random_key->value);
    $ret .= '<input type="hidden" name="captcha_secret" value="' . $captchaSecret . '">';
    return $ret;
}


function captchaVerify($code, $secret)
{
    $captcha = \App\Models\Extension::where('act', 'custom-captcha')->where('status', 1)->first();
    $captchaSecret = hash_hmac('sha256', $code, $captcha->shortcode->random_key->value);
    if ($captchaSecret == $secret) {
        return true;
    }
    return false;
}

function getTrx($length = 12)
{
    $characters = 'ABCDEFGHJKMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}


function currency(){
    $data['crypto'] = 8;
    $data['fiat'] = 2;
    return $data;
}


function getAmount($amount, $length = 0)
{
    return number_format( $amount + 0, $length);
}

function removeElement($array, $value)
{
    return array_diff($array, (is_array($value) ? $value : array($value)));
}

function cryptoQR($wallet, $amount, $crypto = null)
{

    $varb = $wallet . "?amount=" . $amount;
    return "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=$varb&choe=UTF-8";
}

//moveable
function curlContent($url)
{
    //open connection
    $ch = curl_init();
    //set the url, number of POST vars, POST data

    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //execute post
    $result = curl_exec($ch);

    //close connection
    curl_close($ch);

    return $result;
}

//moveable
function curlPostContent($url, $arr = null)
{
    if ($arr) {
        $params = http_build_query($arr);
    } else {
        $params = '';
    }
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);
    return $result;
}


function inputTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}


function str_slug($title = null)
{
    return \Illuminate\Support\Str::slug($title);
}

function str_limit($title = null, $length = 10)
{
    return \Illuminate\Support\Str::limit($title, $length);
}

//moveable
// function getIpInfo()
// {
//     $ip = null;
//     $deep_detect = TRUE;

//     if (filter_var($ip, FILTER_VALIDATE_IP) === FALSE) {
//         $ip = $_SERVER["REMOTE_ADDR"];
//         if ($deep_detect) {
//             if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP))
//                 $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
//             if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP))
//                 $ip = $_SERVER['HTTP_CLIENT_IP'];
//         }
//     }


//     if($ip == '127.0.0.1'){
//         $data['country'] = 'Pakistan';
//         $data['city'] = 'Lahore';
//         $data['area'] = '';
//         $data['code'] = 'PK';
//         $data['long'] = '74.3686';
//         $data['lat'] = '31.4888';
//         $data['ip'] = request()->ip();
//         $data['time'] = date('d-m-Y h:i:s A');
//     } else {
//         $ipData = json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip),true);
//         $data['country'] = $ipData['geoplugin_countryName'];
//         $data['city'] = $ipData['geoplugin_city'];
//         $data['area'] = $ipData['geoplugin_areaCode'];
//         $data['code'] = $ipData['geoplugin_countryCode'];
//         $data['long'] = $ipData['geoplugin_longitude'];
//         $data['lat'] = $ipData['geoplugin_latitude'];
//         $data['ip'] = request()->ip();
//         $data['time'] = date('d-m-Y h:i:s A');
//     }

//     return $data;
// }

function getIpInfo()
{
    $ip = $_SERVER["REMOTE_ADDR"];

    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }

    $data['ip'] = $ip;

    if($ip == '127.0.0.1'){
        $data['country'] = 'Pakistan';
        $data['city'] = 'Lahore';
        $data['area'] = '';
        $data['code'] = 'PK';
        $data['long'] = '74.3686';
        $data['lat'] = '31.4888';
    } else {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://www.geoplugin.net/json.gp?ip=" . $ip);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $output = curl_exec($ch);
        curl_close($ch);

        $ipData = json_decode($output, true);

        $data['country'] = $ipData['geoplugin_countryName'];
        $data['city'] = $ipData['geoplugin_city'];
        $data['area'] = $ipData['geoplugin_areaCode'];
        $data['code'] = $ipData['geoplugin_countryCode'];
        $data['long'] = $ipData['geoplugin_longitude'];
        $data['lat'] = $ipData['geoplugin_latitude'];
    }

    $data['time'] = date('d-m-Y h:i:s A');

    return $data;
}


//moveable
function osBrowser(){
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $os_platform = "Unknown OS Platform";
    $os_array = array(
        '/windows nt 10/i' => 'Windows 10',
        '/windows nt 6.3/i' => 'Windows 8.1',
        '/windows nt 6.2/i' => 'Windows 8',
        '/windows nt 6.1/i' => 'Windows 7',
        '/windows nt 6.0/i' => 'Windows Vista',
        '/windows nt 5.2/i' => 'Windows Server 2003/XP x64',
        '/windows nt 5.1/i' => 'Windows XP',
        '/windows xp/i' => 'Windows XP',
        '/windows nt 5.0/i' => 'Windows 2000',
        '/windows me/i' => 'Windows ME',
        '/win98/i' => 'Windows 98',
        '/win95/i' => 'Windows 95',
        '/win16/i' => 'Windows 3.11',
        '/macintosh|mac os x/i' => 'Mac OS X',
        '/mac_powerpc/i' => 'Mac OS 9',
        '/linux/i' => 'Linux',
        '/ubuntu/i' => 'Ubuntu',
        '/iphone/i' => 'iPhone',
        '/ipod/i' => 'iPod',
        '/ipad/i' => 'iPad',
        '/android/i' => 'Android',
        '/blackberry/i' => 'BlackBerry',
        '/webos/i' => 'Mobile'
    );
    foreach ($os_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $os_platform = $value;
        }
    }
    $browser = "Unknown Browser";
    $browser_array = array(
        '/msie/i' => 'Internet Explorer',
        '/firefox/i' => 'Firefox',
        '/safari/i' => 'Safari',
        '/chrome/i' => 'Chrome',
        '/edge/i' => 'Edge',
        '/opera/i' => 'Opera',
        '/netscape/i' => 'Netscape',
        '/maxthon/i' => 'Maxthon',
        '/konqueror/i' => 'Konqueror',
        '/mobile/i' => 'Handheld Browser'
    );
    foreach ($browser_array as $regex => $value) {
        if (preg_match($regex, $user_agent)) {
            $browser = $value;
        }
    }

    $data['os_platform'] = $os_platform;
    $data['browser'] = $browser;

    return $data;
}

function site_name()
{
    $general = GeneralSetting::first();
    $sitname = str_word_count($general->sitename);
    $sitnameArr = explode(' ', $general->sitename);
    if ($sitname > 1) {
        $title = "<span>$sitnameArr[0] </span> " . str_replace($sitnameArr[0], '', $general->sitename);
    } else {
        $title = "<span>$general->sitename</span>";
    }

    return $title;
}


//moveable
function getTemplates()
{
    return null;
}


function getPageSections($arr = false)
{

    $jsonUrl = resource_path('views/') . str_replace('.', '/', activeTemplate()) . 'sections.json';
    $sections = json_decode(file_get_contents($jsonUrl));
    if ($arr) {
        $sections = json_decode(file_get_contents($jsonUrl), true);
        ksort($sections);
    }
    return $sections;
}


function getImage($image,$size = null)
{
    $clean = '';
    $size = $size ? $size : 'undefined';
    if (file_exists($image) && is_file($image)) {
        return asset($image) . $clean;
    }else{
        return route('placeholderImage',$size);
    }
}

function notify($user, $type, $shortCodes = null)
{
    send_email($user, $type, $shortCodes);
    send_sms($user, $type, $shortCodes);
}


/*SMS EMIL moveable*/

function send_sms($user, $type, $shortCodes = [])
{
    $general = GeneralSetting::first(['sn', 'sms_api']);
    $sms_template = \App\Models\SmsTemplate::where('act', $type)->where('sms_status', 1)->first();
    if ($general->sn == 1 && $sms_template) {

        $template = $sms_template->sms_body;

        foreach ($shortCodes as $code => $value) {
            $template = shortCodeReplacer('{{' . $code . '}}', $value, $template);
        }
        $template = urlencode($template);

        $message = shortCodeReplacer("{{number}}", $user->mobile, $general->sms_api);
        $message = shortCodeReplacer("{{message}}", $template, $message);
        $result = @file_get_contents($message);
    }
}

function send_email($user, $type = null, $shortCodes = [])
{

    // dd($type);1
    $email_type=$type;
    $general = GeneralSetting::first();

    $email_template = \App\Models\EmailTemplate::where('act', $type)->where('email_status', 1)->first();
    if ($general->en != 1 || !$email_template) {
        return;
    }
        /**Testing Mode */
        // // dd($email_template->email_body);

        // $message = shortCodeReplacer("{{name}}", $user->username, $general->email_template); // add recevier name in message body

        //  // dd($message);

        //   $message = shortCodeReplacer("{{message}}", $email_template->email_body, $message); // add message body  in  email message

    //   if($email_template->email_body==$type){
    //     $message = shortCodeReplacer("{{name}}", $user->username, $general->email_template);
    //   }else{
    //     $message = shortCodeReplacer("{{message}}", $email_template->email_body, $message);
    //   }
   $gm = shortCodeReplacer("{{name}}", $user->username, $general->email_template);
   $tm = shortCodeReplacer("{{name}}", $user->username, $email_template->email_body);

   $message=($email_template->act==$type)? $tm:$gm;

  /** End Testing Mode */
    // dd($message);
    if (empty($message)) {
        $message = $email_template->email_body;
    }

    foreach ($shortCodes as $code => $value) {


        if($code == 'attachment')
        {

            $message = shortCodeReplacer('{{' . $code . '}}', '', $message);


        }else{
            $message = shortCodeReplacer('{{' . $code . '}}', $value, $message);
        }

    }
       $config = $general->mail_config;

    //$attachment = isset($shortCodes['attachment']) ? $shortCodes['attachment'] : null;
    $attachment = isset($shortCodes) ? $shortCodes : null;


    //   if($shortCodes){
    //     return $attachment =$shortCodes;
    //     dd($shortCodes);
    //   }
    //   else{
    //     return $attachment=null;
    //   }



  //send_smtp_mail($config, $user->email, $user->username, $general->email_from, $general->sitetitle, $email_template->subj, $message, $attachment, $email_type);
  send_php_mail($config, $user->email, $user->username, $general->email_from, $general->sitetitle, $email_template->subj, $message, $attachment, $email_type);

}

function send_php_mail($config, $receiver_email, $receiver_name, $sender_email, $sender_name, $subject, $message, $attachment=null, $type=null)
{

    $credentials = GeneralSetting::first(['mail_config'])->mail_config;
    $mail = new PHPMailer();

    try {
        //Server settings
        $mail->isSendmail(true);
        // $mail->setFrom($sender_email, $sender_name);
        $mail->setFrom('donations@fundraise.alkhidmat.org', 'Alkhidmat');
        $mail->addAddress($receiver_email, $receiver_name);
        $mail->addReplyTo(env('MAIL_FROM_NAME'), $receiver_name);        // Content
        $mail->isHTML(true);
        if ($type !== null && in_array($type, ["DONATION_COMPLETE_SUCCESS", "GENERAL_DONATION_COMPLETE_SUCCESS"]) && $attachment !== null) {
            $attachment_data = implode("", $attachment);
            $mail->AddStringAttachment($attachment_data, 'invoice.pdf');
        }


        $mail->send();
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->send();
    } catch (Exception $e) {
        dd($e);
    }
    
    
}
function send_smtp_mail($config, $receiver_email, $receiver_name, $sender_email, $sender_name, $subject, $message, $attachment = null, $type = null)
{
    $credentials = GeneralSetting::first(['mail_config'])->mail_config;
//   dd($credentials->host);
    $mail = new PHPMailer(true);

    try {
        
        $mail->isSMTP();
        $mail->Host = $credentials->host;
        $mail->SMTPAuth = true;
        $mail->Username = $credentials->username;
        $mail->Password = $credentials->password;
        // dd( PHPMailer::ENCRYPTION_STARTTLS);
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $credentials->port;
        $mail->setFrom($sender_email, $sender_name);
        $mail->addAddress($receiver_email, $receiver_name);
        $mail->addReplyTo($credentials->username, $receiver_name);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->SMTPDebug = 3;
        if ($type !== null && in_array($type, ["DONATION_COMPLETE_SUCCESS", "GENERAL_DONATION_COMPLETE_SUCCESS"]) && $attachment !== null) {
            $attachment_data = implode("", $attachment);
            $mail->AddStringAttachment($attachment_data, 'invoice.pdf');
        }


        $mail->send();
    } catch (Exception $e) {
        dd($e->getMessage());
        return back()->with('error', 'Message could not be sent.');
    }
}

// function send_smtp_mail($config, $receiver_email, $receiver_name, $sender_email, $sender_name, $subject, $message, $attachment=null,$type)
// {
//     // dd($type);
//     //  dd($message);
//     // dd($receiver_email);
//     $credentials = GeneralSetting::first(['mail_config'])->mail_config;
//     // dd($credentials);
//     $mail = new PHPMailer(true);
//     try {
//         //Server settings
//         $mail->isSMTP();
//         $mail->Host =$credentials->host;
//         $mail->SMTPAuth = true;
//         $mail->Username =  $credentials->username;
//         $mail->Password =$credentials->password;
//         $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//         $mail->Port = $credentials->port;        //Recipients
//         $mail->setFrom($sender_email, $sender_name);
//         //$mail->setFrom('junaidwaqas509@gmail.com', 'admin');
//         $mail->addAddress($receiver_email, $receiver_name);
//         $mail->addReplyTo($sender_email, $receiver_name);        // Content
//         //$mail->addReplyTo('junaidwaqas509@gmail.com', $receiver_name);
//         $mail->isHTML(true);
//         // if ($attachment !== null){
//         //     $mail->AddStringAttachment($attachment, 'invoice.pdf');
//         // }
//        if(($type!=null && ($type=="DONATION_COMPLETE_SUCCESS" ||$type=="GENERAL_DONATION_COMPLETE_SUCCESS") ) && $attachment !== null) {

//                 $attachment_data = implode("", $attachment); // convert array to string
//                 $mail->AddStringAttachment($attachment_data, 'invoice.pdf');

//        }


//         $mail->Subject = $subject;
//         $mail->Body    = $message;
//         $mail->send();
//     } catch (Exception $e) {
//         dd($e->getMessage());
//         return back()->with('error','Message could not be sent.');
//     }
// }

function getPaginate($paginate = 20)
{
    return $paginate;
}


function menuActive($routeName, $type = null)
{
    if ($type == 3) {
        $class = 'side-menu--open';
    } elseif ($type == 2) {
        $class = 'sidebar-submenu__open';
    } else {
        $class = 'active';
    }
    if (is_array($routeName)) {
        foreach ($routeName as $key => $value) {
            if (request()->routeIs($value)) {
                return $class;
            }
        }
    } elseif (request()->routeIs($routeName)) {
        return $class;
    }
}


function imagePath()
{
    $data['gateway'] = [
        'path' => 'assets/images/gateway',
        'size' => '800x800',
    ];
    $data['verify'] = [
        'withdraw'=>[
            'path'=>'assets/images/verify/withdraw'
        ],
        'deposit'=>[
            'path'=>'assets/images/verify/deposit'
        ]
    ];
    $data['image'] = [
        'default' => 'assets/images/default.png',
    ];
    $data['withdraw'] = [
        'method' => [
            'path' => 'assets/images/withdraw/method',
            'size' => '800x800',
        ]
    ];
    $data['ticket'] = [
        'path' => 'assets/images/support',
    ];
    $data['language'] = [
        'path' => 'assets/images/lang',
        'size' => '64x64'
    ];
    $data['logoIcon'] = [
        'path' => 'assets/images/logoIcon',
    ];
    $data['favicon'] = [
        'size' => '128x128',
    ];
    $data['extensions'] = [
        'path' => 'assets/images/extensions',
    ];
    $data['seo'] = [
        'path' => 'assets/images/seo',
        'size' => '600x315'
    ];

    $data['category'] = [
        'path' => 'assets/images/category',
        'size' => '374x250'
    ];
    $data['region'] = [
        'path' => 'assets/images/region',
        'size' => '374x250'
    ];


    $data['campaign'] = [
        'path' => 'assets/images/campaign',
        'size' => '1024x720'
    ];

    $data['prof'] = [
        'path' => 'assets/images/prof',
        'size' => '720x600'
    ];

    $data['success'] = [
        'path' => 'assets/images/blog',
        'size' => '720x600'
    ];

    $data['blogPost'] = [
        'path' => 'assets/images/blog',
        'size' => '720x600'
    ];
    $data['generalDonationProgram'] = [
        'path' => 'assets/images/general_donation/program',
        'size' => '100x100'
    ];
    $data['generalDonationCategory'] = [
        'path' => 'assets/images/general_donation/category',
        'size' => '120x120'
    ];

    $data['extendImage'] = [
        'path' => 'assets/images/prof',
        'size' => '720x600'
    ];
    $data['volunteer'] = [
        'path' => 'assets/images/volunteer',
        'size' => '720x600'
    ];
    $data['user_profile'] = [
        'path' => 'assets/images/user/profile',
        'size' => '800x800',
    ];
    return $data;
}

function diffForHumans($date)
{
    $lang = session()->get('lang');
    \Carbon\Carbon::setlocale($lang);
    return \Carbon\Carbon::parse($date)->diffForHumans();
}

function showDateTime($date, $format = 'd M, Y h:i A')
{
    $lang = session()->get('lang');
    \Carbon\Carbon::setlocale($lang);
    return \Carbon\Carbon::parse($date)->translatedFormat($format);
}

//moveable
function send_general_email($email, $subject, $message, $receiver_name = '')
{
    // dd($email);
    $general = GeneralSetting::first();


    if ($general->en != 1 || !$general->email_from) {
        return;
    }
    // dd($general);

    $message = messageTemplate($receiver_name,$message) ;
    // dd($message);
    // $message =  Str::replace('{{message}}', $test, $general->email_template);


    $config = $general->mail_config;



    if ($config->name == 'php') {
        send_php_mail($config,$email, $receiver_name, $general->email_from,$general->sitename, $subject, $message);
    } else if ($config->name == 'smtp') {
        send_smtp_mail($config, $email, $receiver_name, $general->email_from, $general->sitename, $subject, $message);
    
    } else if ($config->name == 'sendgrid') {
        send_sendgrid_mail($config, $email, $receiver_name, $general->email_from, $general->sitename, $subject, $message);
    } else if ($config->name == 'mailjet') {
        send_mailjet_mail($config, $email, $receiver_name, $general->email_from, $general->sitename, $subject, $message);
    }
}
if (!function_exists('putPermanentEnv')) {
    function putPermanentEnv($key, $value)
    {
        $path = app()->environmentFilePath();

        $escaped = preg_quote('=' . env($key), '/');

        file_put_contents($path, preg_replace(
            "/^{$key}{$escaped}/m",
            "{$key}={$value}",
            file_get_contents($path)
        ));
    }
}

function getContent($data_keys, $singleQuery = false, $limit = null)
{
    if ($singleQuery) {
        $content = \App\Models\Frontend::where('data_keys', $data_keys)->latest()->first();
    } else {
        $article = \App\Models\Frontend::query();
        $article->when($limit != null, function ($q) use ($limit) {
            return $q->limit($limit);
        });
        $content = $article->where('data_keys', $data_keys)->orderBy('id','desc')->get();
    }
    return $content;
}


function gatewayRedirectUrl(){
    return 'user.campaign.details';
}
function getItemTotal($item){
    if((bool)$item['enable_monthly'])
        $itemPrice =  (int)$item['price'] * (float)$item['factor'] * (int)$item['qty'] * (int)$item['months'];
    elseif((int)$item['price'] > 0)
        $itemPrice =  (int)$item['price'] * (float)$item['factor'] * (int)$item['qty'];
    else
        $itemPrice = (int)($item['qty']) * (float)($item['factor']);
    return $itemPrice;
}

function messageTemplate($recname,$message){
 return   ' <br>
<table width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#001736" style="width: 1562px; font-size: medium; color: rgb(0, 0, 0); font-family: &quot;Times New Roman&quot;; text-indent: 0px; background-color: rgb(0, 23, 54);">
  <tbody>
    <tr>
      <td valign="top" align="center">
        <table class="mobile-shell" width="650" cellspacing="0" cellpadding="0" border="0" style="width: 1562px;">
          <tbody>
            <tr>
              <td class="td container" style="width: 650px; padding: 55px 0px; margin: 0px; min-width: 650px; font-size: 0pt; line-height: 0pt;">
                <table cellspacing="0" cellpadding="0" border="0" style="width: 1562px;">
                  <tbody>
                    <tr>
                      <td class="p30-15" style="padding: 0px 30px 30px;">
                        <div style="text-align: center;">
                          <img src="https://alkhidmat.org/assets/img/AKFP_Logo_118x102.png" alt="Alkhidmat Foundation Pakistan" align="none" style="font-size: 0pt;">
                        </div>
                        <br>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <table cellspacing="0" cellpadding="0" border="0" style="width: 650px; margin: 0px auto;">
                  <tbody>
                    <tr>
                      <td style="padding-bottom: 10px;">
                        <table width="100%" cellspacing="0" cellpadding="0" border="0" style="width: 650px;">
                          <tbody>
                            <tr>
                              <td class="tbrr p30-15" bgcolor="#000036" style="padding: 60px 30px; border-radius: 26px 26px 0px 0px;">
                                <table width="100%" cellspacing="0" cellpadding="0" border="0" style="width: 590px;">
                                  <tbody>
                                    <tr>
                                      <td style="color: rgb(255, 255, 255); font-family: Muli, Arial, sans-serif; font-size: 20px; line-height: 46px; padding-bottom: 25px; font-weight: bold;">Hi '.$recname.' ,</td>
                                    </tr>
                                    <tr>
                                      <td style="text-align: justify; color: rgb(193, 205, 220); font-family: Muli, Arial, sans-serif; font-size: 20px; line-height: 30px; padding-bottom: 25px;">'.$message.'</td>
                                    </tr>
                                  </tbody>
                                </table>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <table cellspacing="0" cellpadding="0" border="0" style="width: 650px; margin: 0px auto;">
                  <tbody>
                    <tr>
                      <td class="p30-15 bbrr" bgcolor="#000036" style="padding: 50px 30px; border-radius: 0px 0px 26px 26px;">
                        <table width="100%" cellspacing="0" cellpadding="0" border="0" style="width: 590px;">
                          <tbody>
                            <tr>
                              <td class="text-footer1 pb10" style="text-align: center; color: rgb(0, 153, 255); font-family: Muli, Arial, sans-serif; font-size: 18px; line-height: 30px; padding-bottom: 10px;">© 2022 AlKhidmat. All Rights Reserved.</td>
                            </tr>
                          </tbody>
                        </table>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table>
<table class="layout layout--no-gutter" style="border-spacing: 0px; color: rgb(52, 73, 94); table-layout: fixed; margin-left: auto; margin-right: auto; overflow-wrap: break-word; word-break: break-word;" align="center">
  <tbody></tbody>
</table>';
}
