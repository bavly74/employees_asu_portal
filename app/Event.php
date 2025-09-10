<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class Event extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;

    protected $guarded = [];

    const published = 1;

    const not_published = 0;

    public function getHomeEvents()
    {

        return $this->where('is_published', self::published)->orderBy('created_at', 'DESC')->take(4);
    }

    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->locale('en')->isoFormat('LL');
    }

    public function createdBy()
    {

        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getEvents()
    {
        return $this->where('is_published', self::published)->orderBy('created_at', 'DESC')->paginate(10);
    }

    public function getEvent(int $id)
    {
        return $this->where('id', $id)->where('is_published', self::published)->first();
    }

    public function getLatestEvents()
    {
        return $this->where('is_published', self::published)->orderBy('created_at', 'DESC')->take(3);
    }

    public function searchResult($lang, $term)
    {
        return $this->query()
            ->select(DB::raw("title_en , title_ar , id , 'event' AS type , created_at"))
            ->where('is_published', 1)
            ->where('title_' . $lang, 'like', '%' . $term . '%')
            ->orWhere('tags_' . $lang, 'like', '%' . $term . '%');
    }
}
