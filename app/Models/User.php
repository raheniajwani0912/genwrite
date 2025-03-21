<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_token'
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getUserProfileAttribute(){
        $url = "https://ui-avatars.com/api/?name={$this->name}&rounded=true&bold=true";
        return $this->prfoile_pic ? "storage/{$this->profile_pic}" : $url;
    }

    public function setNameAttribute($value) {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function subscriptions(){
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscription(){
        return $this->subscriptions()->where('status','active')->first();
    }

    public function canGenerateArticle(){
        if(!$this->activeSubscription()){
            return $this->articles_generated < 3;
        }
        return $this->activeSubscription()->articles_remaining > 0;
    }

}
