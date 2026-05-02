<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent que representa una nota personal.
 *
 * @property int         $id
 * @property int|null    $user_id
 * @property string      $title
 * @property string      $author
 * @property string      $body
 * @property string      $classification
 * @property \Carbon\Carbon $note_date
 */
class Note extends Model
{
    /**
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'title',
        'author',
        'body',
        'classification',
        'note_date',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'note_date'  => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con el usuario autor de la nota.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
