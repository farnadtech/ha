<?php

namespace App\Console\Commands;

use App\Models\NotificationQueue;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Services\NotificationDispatcher;
use Illuminate\Console\Command;

class ProcessNotificationQueue extends Command
{
    protected $signature = 'notifications:process-queue';
    protected $description = 'پردازش صف نوتیفیکیشن‌های SMS و Email';

    public function handle()
    {
        $this->info('شروع پردازش صف نوتیفیکیشن‌ها...');

        // دریافت نوتیفیکیشن‌های pending (حداکثر 50 تا در هر اجرا)
        $notifications = NotificationQueue::where('status', 'pending')
            ->where('attempts', '<', 3) // حداکثر 3 بار تلاش
            ->orderBy('created_at', 'asc')
            ->limit(50)
            ->get();

        if ($notifications->isEmpty()) {
            $this->info('هیچ نوتیفیکیشنی در صف نیست.');
            return 0;
        }

        $this->info("تعداد {$notifications->count()} نوتیفیکیشن در صف...");

        $dispatcher = app(NotificationDispatcher::class);
        $successCount = 0;
        $failCount = 0;

        foreach ($notifications as $notification) {
            try {
                $setting = NotificationSetting::forEvent($notification->event_key);
                
                if (!$setting) {
                    $notification->markAsFailed('تنظیمات نوتیفیکیشن یافت نشد');
                    $failCount++;
                    continue;
                }

                // ایجاد یک user object موقت با اطلاعات تماس
                $user = new User();
                $user->id = $notification->user_id;
                $user->phone = $notification->phone;
                $user->email = $notification->email;
                
                // بارگذاری نام کاربر از دیتابیس
                $realUser = User::find($notification->user_id);
                $user->name = $realUser ? $realUser->name : 'کاربر';

                if ($notification->type === 'sms') {
                    $dispatcher->sendSms($setting, $user, $notification->data);
                    $this->line("✓ SMS ارسال شد به {$user->phone}");
                } elseif ($notification->type === 'email') {
                    $dispatcher->sendEmail($setting, $user, $notification->data);
                    $this->line("✓ Email ارسال شد به {$user->email}");
                }

                $notification->markAsSent();
                $successCount++;

            } catch (\Throwable $e) {
                $this->error("✗ خطا در ارسال نوتیفیکیشن #{$notification->id}: {$e->getMessage()}");
                $notification->markAsFailed($e->getMessage());
                $failCount++;
            }
        }

        $this->info("پردازش تکمیل شد: {$successCount} موفق، {$failCount} ناموفق");

        // پاکسازی نوتیفیکیشن‌های قدیمی (بیش از 7 روز)
        $deleted = NotificationQueue::where('status', 'sent')
            ->where('sent_at', '<', now()->subDays(7))
            ->delete();

        if ($deleted > 0) {
            $this->info("تعداد {$deleted} نوتیفیکیشن قدیمی پاک شد.");
        }

        return 0;
    }
}
