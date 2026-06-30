<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'source_type',
    'source_id',
    'title',
    'content',
    'searchable_text'
])]
class KnowledgeIndex extends Model
{
    use HasFactory;

    protected $table = 'knowledge_indices';
}
