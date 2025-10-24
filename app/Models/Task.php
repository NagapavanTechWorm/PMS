<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'status',
        'priority',
        'due_date',
        'assigned_user_id',
        'project_id',
        'created_by',
        'updated_by',
        'category_id',
    ];

    public function creator():BelongsTo{
        return $this->belongsTo(User::class, 'created_by');
    }

    public function category():BelongsTo{
        return $this->belongsTo(Category::class);
    }

    public function assignee():BelongsTo{
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function updater():BelongsTo{
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function project():BelongsTo{
        return $this->belongsTo(Project::class);
    }
}
