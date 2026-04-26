<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;

class EmailSettingsController extends Controller
{
    public function index()
    {
        // خواندن تنظیمات فعلی از .env
        $settings = [
            'mailer'       => env('MAIL_MAILER', 'smtp'),
            'host'         => env('MAIL_HOST', ''),
            'port'         => env('MAIL_PORT', 465),
            'username'     => env('MAIL_USERNAME', ''),
            'password'     => env('MAIL_PASSWORD', ''),
            'encryption'   => env('MAIL_ENCRYPTION', 'ssl'),
            'from_address' => env('MAIL_FROM_ADDRESS', ''),
            'from_name'    => env('MAIL_FROM_NAME', config('app.name')),
        ];

        // پیشنهاد خودکار بر اساس دامنه هاست
        $suggestion = $this->autoDetectSettings();

        $isConfigured = !empty($settings['host']) && !empty($settings['username']);

        return view('admin.email-settings.index', compact('settings', 'suggestion', 'isConfigured'));
    }

    public function save(Request $request)
    {
        $request->validate([
            'mailer'       => 'required|in:smtp,sendmail,log',
            'host'         => 'required_if:mailer,smtp|nullable|string|max:200',
            'port'         => 'required_if:mailer,smtp|nullable|integer',
            'username'     => 'required_if:mailer,smtp|nullable|string|max:200',
            'encryption'   => 'nullable|in:ssl,tls,starttls,',
            'from_address' => 'required|email|max:200',
            'from_name'    => 'required|string|max:100',
        ], [
            'from_address.required' => 'آدرس ایمیل فرستنده الزامی است.',
            'from_address.email'    => 'آدرس ایمیل فرستنده معتبر نیست.',
        ]);

        $envPath = base_path('.env');
        $env = file_get_contents($envPath);

        $updates = [
            'MAIL_MAILER'       => $request->mailer,
            'MAIL_HOST'         => $request->host ?? '',
            'MAIL_PORT'         => $request->port ?? 465,
            'MAIL_USERNAME'     => $request->username ?? '',
            'MAIL_ENCRYPTION'   => $request->encryption ?? 'ssl',
            'MAIL_FROM_ADDRESS' => '"' . $request->from_address . '"',
            'MAIL_FROM_NAME'    => '"' . $request->from_name . '"',
        ];

        // رمز عبور فقط اگه وارد شده آپدیت کن
        if ($request->filled('password')) {
            $updates['MAIL_PASSWORD'] = '"' . $request->password . '"';
        }

        foreach ($updates as $key => $value) {
            if (preg_match("/^{$key}=.*/m", $env)) {
                $env = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $env);
            } else {
                $env .= "\n{$key}={$value}";
            }
        }

        file_put_contents($envPath, $env);

        // پاک کردن config cache
        try { \Illuminate\Support\Facades\Artisan::call('config:clear'); } catch (\Throwable $e) {}

        return back()->with('success', 'تنظیمات ایمیل با موفقیت ذخیره شد.');
    }

    public function test(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email',
        ], [
            'test_email.required' => 'آدرس ایمیل تست الزامی است.',
            'test_email.email'    => 'آدرس ایمیل معتبر نیست.',
        ]);

        try {
            // اعمال تنظیمات موقت
            Config::set('mail.mailers.smtp.host', env('MAIL_HOST'));
            Config::set('mail.mailers.smtp.port', env('MAIL_PORT'));
            Config::set('mail.mailers.smtp.username', env('MAIL_USERNAME'));
            Config::set('mail.mailers.smtp.password', env('MAIL_PASSWORD'));
            Config::set('mail.mailers.smtp.encryption', env('MAIL_ENCRYPTION'));
            Config::set('mail.from.address', env('MAIL_FROM_ADDRESS'));
            Config::set('mail.from.name', env('MAIL_FROM_NAME'));

            Mail::raw('این یک ایمیل تست از پنل مدیریت است. اگر این ایمیل را دریافت کردید، تنظیمات ایمیل شما صحیح است.', function ($message) use ($request) {
                $message->to($request->test_email)
                        ->subject('تست ایمیل - ' . config('app.name'));
            });

            return back()->with('test_success', 'ایمیل تست با موفقیت ارسال شد به ' . $request->test_email);
        } catch (\Throwable $e) {
            Log::error('Email test failed: ' . $e->getMessage());
            return back()->with('test_error', 'خطا در ارسال: ' . $e->getMessage());
        }
    }

    private function autoDetectSettings(): array
    {
        $host = request()->getHost();
        // حذف www
        $domain = preg_replace('/^www\./', '', $host);

        return [
            'host'         => 'mail.' . $domain,
            'port'         => 465,
            'encryption'   => 'ssl',
            'username'     => 'noreply@' . $domain,
            'from_address' => 'noreply@' . $domain,
            'from_name'    => config('app.name', 'سایت'),
            'note'         => "بر اساس دامنه <strong>{$domain}</strong> پیشنهاد شده. اگر هاستینگ شما cPanel دارد، این تنظیمات معمولاً صحیح است.",
        ];
    }
}
