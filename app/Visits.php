<?php

namespace App;

use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Model;

class Visits extends Model
{
    protected $guarded = [];
    public static function IsNewvisitor()
    {
        $country = self::dispatchHttpRequest();
        if (!Visits::VisitorIsUnique(request()->ip())) {
            $country = self::dispatchHttpRequest();

            Visits::create([
                'ip' => request()->ip(),
                'country' => $country,
            ]);
        } else {
            $country = self::dispatchHttpRequest();
            if (!Visits::VisitorIsUnique(request()->ip())->country) {
                $country = self::dispatchHttpRequest();

                Visits::where('ip', request()->ip())->update([
                    'country' => $country,
                ]);
            }
        }

        return Self::count();
    }

    public static function dispatchHttpRequest()
    {
        try {
            $client = new Client(['base_uri' => 'http://ip-api.com/']);

            $response = $client->request('GET', '/json/' . request()->ip());

            $data = $response->getBody()->getContents();

            $dataToJSON = json_decode($data);

            if ($dataToJSON->status == 'success') {
                $country = $dataToJSON->country;
            } else {
                $country = null;
            }

            return $country;
        } catch (\Throwable $th) {
            // throw $th;
        }
    }

    public static function VisitorIsUnique($ip)
    {
        return self::where('ip', $ip)->first();
    }
}
