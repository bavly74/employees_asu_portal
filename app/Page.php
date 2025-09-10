<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class Page extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    function list(int $type) {
        return $this->where('type', $type)->get();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getActivePage(int $id, $type)
    {
        return $this->where('is_published', 1)
            ->where('id', $id)
            ->where('type', $type)
            ->first();
    }

    public function searchResult($lang, $term)
    {
        return $this->query()
            ->select(DB::raw("title_en , title_ar , id , 'page' AS type , created_at"))
            ->where('is_published', 1)
            ->where('title_' . $lang, 'like', '%' . $term . '%')
            ->orWhere('tags_' . $lang, 'like', '%' . $term . '%');
    }
}
