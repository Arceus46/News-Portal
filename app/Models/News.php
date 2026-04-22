<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class News extends Model
{
    protected $table = 'tb_news';
    protected $primaryKey = 'ID';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'judul',
        'detail',
        'gambar',
        'category_id'
    ];
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $last = static::orderByDesc('ID')->first();

            if ($last) {
                $number = (int) substr($last->ID, 1) + 1;
            } else {
                $number = 1;
            }
            $model->ID = 'N' . str_pad($number, 3, '0', STR_PAD_LEFT);
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}