<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['post_id','is_approved','reply_id','name','body'];

    public function posts(){
        return $this->belongsTo(Post::class);
    }

    public function replies(){
        return $this->hasMany(Comment::class,'reply_id');
    }

    public function getCommentorProfileAttribute(){
        $url = "https://ui-avatars.com/api/?name={$this->name}&rounded=true&bold=true";
        return $this->prfoile_pic ? "storage/{$this->profile_pic}" : $url;
    }
}
