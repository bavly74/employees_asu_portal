<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class News extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    // enums

    const published = 1;

    const not_published = 0;

    function list() {
        return $this->get();
    }

    public function getHomeNews()
    {
        return $this
            ->where('is_published', self::published)
            ->orderBy('created_at', 'DESC')
            ->take(4);
    }

    public function getCreatedAtAttribute($value)
    {

        return Carbon::parse($value)->locale(lang())->isoFormat('LL');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getLatestNews()
    {
        return $this
            ->where('is_published', self::published)
            ->orderBy('created_at', 'DESC')
            ->take(3);
    }

    public function getNews()
    {
        return $this
            ->where('is_published', self::published)
            ->orderBy('created_at', 'DESC')
            ->paginate(10)->setPath(replace_proxy());
    }

    public function getNewsById(int $id)
    {
        return $this->where('id', $id)->
            where('is_published', self::published)
            ->first();
    }

    public function searchResult($lang, $term)
    {
        return $this->query()
            ->select(DB::raw("title_en , title_ar , id , 'news' AS type , created_at"))
            ->where('is_published', 1)
            ->where('title_' . $lang, 'like', '%' . $term . '%')
            ->orWhere('tags_' . $lang, 'like', '%' . $term . '%');
    }
}
