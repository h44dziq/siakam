<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['building_id', 'name', 'floor'];

    /** Batasi pilihan ruangan ke dua gedung resmi. */
    public function scopeInOfficialBuildings(Builder $query): Builder
    {
        return $query->whereIn('building_id', Building::selectable()->select('id'));
    }

    public function label(): string
    {
        return $this->floor ? "Lantai {$this->floor} · {$this->name}" : $this->name;
    }

    public function building()
    {
        return $this->belongsTo(Building::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
