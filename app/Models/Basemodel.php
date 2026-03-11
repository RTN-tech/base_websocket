<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Basemodel extends Model
{
    use SoftDeletes, LogsActivity;

    protected $guarded = ["id", "create_at", "update_at", "delete_at"];
}
