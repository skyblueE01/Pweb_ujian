<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Contact extends Model
{
    /**
     * Kolom yang boleh di-fill menggunakan mass-assignment.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    /**
     * Cast otomatis untuk kolom tertentu (opsional).
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Scope search untuk mencari berdasarkan nama atau email.
     *
     * Usage:
     *   Contact::search($keyword)->get();
     */
    public function scopeSearch(Builder $query, $keyword)
    {
        if (!$keyword) return;

        $term = "%{$keyword}%";

        $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', $term)
              ->orWhere('email', 'like', $term);
        });
    }

    /**
     * Scope sorting yang aman untuk menghindari injection.
     *
     * Usage:
     *   Contact::sortBy('name', 'asc')->get();
     */
    public function scopeSortBy(Builder $query, $column = 'id', $direction = 'desc')
    {
        $allowedColumns = [
            'id',
            'name',
            'email',
            'phone',
            'created_at',
            'updated_at',
        ];

        // Validasi kolom
        if (!in_array($column, $allowedColumns)) {
            $column = 'id';
        }

        // Validasi direction
        $direction = strtolower($direction) === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($column, $direction);
    }
}
