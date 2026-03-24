<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Prompts\Table;

class Author extends Model

{

    protected $primaryKey = 'author_id';
    protected $table = 'authors';

protected $fillable = [
        'author_firstname',
        'author_lastname',
        'author_birth_year',
        'author_nationality',
    ];

    public $timestamps = false;










}
