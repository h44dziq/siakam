<?php

namespace App\Models;

use App\Support\FacilityLayout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    protected $fillable = ['name'];

    public function rooms()
    {
        return $this->hasMany(Room::class)->orderBy('floor')->orderBy('name');
    }

    public function reports()
    {
        return $this->hasManyThrough(Report::class, Room::class);
    }

    /** Hanya dua gedung resmi yang sudah punya data lantai. Nama adalah penandanya; mengganti nama gedung resmi akan mengeluarkannya dari pilihan. */
    public function scopeSelectable(Builder $query): Builder
    {
        return $query
            ->whereIn('name', array_keys(FacilityLayout::BUILDINGS))
            ->whereHas('rooms', fn (Builder $rooms) => $rooms->whereNotNull('floor'));
    }
}
