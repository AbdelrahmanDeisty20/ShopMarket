<?php

namespace App\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable=[
        'name',
        'email',
        'message'
    ];
    protected static function booted()
    {

        static::created(function ($contact) {
            $admins = User::where('is_admin',true)->get();
            Notification::make()
                ->title(__('🎉 رسالة جديدة '))
                ->body(__('تم ارسال رسالة لك من قبل هذا الشخص').$contact->name)
                ->success()
                ->sendToDatabase($admins); // بيروح كـ Dashboard notification
        });
    }
}
