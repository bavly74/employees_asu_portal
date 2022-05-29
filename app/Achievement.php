<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Achievement extends Model
{
    use LogsActivity;
    protected $guarded = [];
    protected static $logUnguarded = true;

    public static function getGalleryIds()
    {
        return self::select('id')->get();
    }

    public static function getGalleryImages()
    {
        return self::select('id', DB::raw('image AS src'))
            ->get();
    }
}
