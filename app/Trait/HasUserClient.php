<?php
namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait HasUserClient
{
    public function createClient($name, $redirect = '', $personalAccess = false, $password = false)
    {
        $clientId = DB::table('oauth_clients')->insertGetId([
            'name' => $name,
            'secret' => $password ? bcrypt(str_random(40)) : null,
            'redirect' => $redirect,
            'personal_access_client' => $personalAccess,
            'password_client' => $password,
            'revoked' => false,
            'user_id' => $this->id
        ]);

        return DB::table('oauth_clients')->where('id', $clientId)->first();
    }
}
