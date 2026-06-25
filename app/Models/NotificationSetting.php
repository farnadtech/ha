<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class NotificationSetting extends Model
{
    protected $fillable = [
        'event_key', 'event_label', 'recipient',
        'via_database', 'via_sms', 'via_email',
        'sms_pattern_id', 'sms_template',
        'email_subject', 'email_body',
    ];

    protected $casts = [
        'via_database' => 'boolean',
        'via_sms'      => 'boolean',
        'via_email'    => 'boolean',
    ];

    /**
     * تعریف رویدادها با فرمت پترن برای هر دو درگاه
     *
     * melipayamak_pattern : متن با {0}, {1}, ... (ترتیب = ترتیب کلیدهای sms_vars)
     * smsir_pattern       : متن با #key# (کلید = کلیدهای sms_vars)
     * sms_vars            : ['key' => 'توضیح فارسی'] - ترتیب مهم است برای ملی‌پیامک
     */
    public static function getEvents(): array
    {
        return [
            'order_placed_buyer' => [
                'label'               => 'ثبت سفارش (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، سفارش شما با کد {0} برای {1} به مبلغ {2} تومان ثبت شد.',
                'smsir_pattern'       => 'کاربر گرامی، سفارش شما با کد #order_number# برای #listing_title# به مبلغ #amount# تومان ثبت شد.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'listing_title' => 'نام محصول', 'amount' => 'مبلغ'],
            ],
            'order_placed_seller' => [
                'label'               => 'سفارش جدید (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، سفارش جدید {0} از {1} برای {2} به مبلغ {3} تومان ثبت شد.',
                'smsir_pattern'       => 'فروشنده گرامی، سفارش جدید #order_number# از #buyer_name# برای #listing_title# به مبلغ #amount# تومان ثبت شد.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'buyer_name' => 'نام خریدار', 'listing_title' => 'نام محصول', 'amount' => 'مبلغ'],
            ],
            'order_ready_processing' => [
                'label'               => 'سفارش آماده پردازش (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، سفارش {0} برای {1} آماده پردازش است.',
                'smsir_pattern'       => 'فروشنده گرامی، سفارش #order_number# برای #listing_title# آماده پردازش است.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'listing_title' => 'نام محصول'],
            ],
            'order_shipped_buyer' => [
                'label'               => 'ارسال سفارش (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، سفارش {0} از فروشگاه {1} ارسال شد. کد رهگیری: {2}',
                'smsir_pattern'       => 'کاربر گرامی، سفارش #order_number# از فروشگاه #seller_name# ارسال شد. کد رهگیری: #tracking_number#',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'seller_name' => 'نام فروشنده', 'tracking_number' => 'کد رهگیری'],
            ],
            'order_delivered_buyer' => [
                'label'               => 'تحویل سفارش (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، سفارش {0} برای {1} تحویل داده شد.',
                'smsir_pattern'       => 'کاربر گرامی، سفارش #order_number# برای #listing_title# تحویل داده شد.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'listing_title' => 'نام محصول'],
            ],
            'order_cancelled_buyer' => [
                'label'               => 'لغو سفارش (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، سفارش {0} برای {1} لغو شد. مبلغ {2} تومان به کیف پول شما بازگشت.',
                'smsir_pattern'       => 'کاربر گرامی، سفارش #order_number# برای #listing_title# لغو شد. مبلغ #amount# تومان به کیف پول شما بازگشت.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'listing_title' => 'نام محصول', 'amount' => 'مبلغ'],
            ],
            'order_cancelled_seller' => [
                'label'               => 'لغو سفارش (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، سفارش {0} برای {1} توسط خریدار لغو شد.',
                'smsir_pattern'       => 'فروشنده گرامی، سفارش #order_number# برای #listing_title# توسط خریدار لغو شد.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'listing_title' => 'نام محصول'],
            ],
            'new_bid_seller' => [
                'label'               => 'پیشنهاد جدید (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، پیشنهاد جدید {0} تومان برای حراجی {1} ثبت شد.',
                'smsir_pattern'       => 'فروشنده گرامی، پیشنهاد جدید #amount# تومان برای حراجی #listing_title# ثبت شد.',
                'sms_vars'            => ['amount' => 'مبلغ پیشنهاد', 'listing_title' => 'نام محصول'],
            ],
            'outbid_buyer' => [
                'label'               => 'پیشنهاد بالاتر (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، پیشنهاد شما در حراجی {0} پیشی گرفته شد. پیشنهاد جدید {1} تومان.',
                'smsir_pattern'       => 'کاربر گرامی، پیشنهاد شما در حراجی #listing_title# پیشی گرفته شد. پیشنهاد جدید #amount# تومان.',
                'sms_vars'            => ['listing_title' => 'نام محصول', 'amount' => 'مبلغ پیشنهاد جدید'],
            ],
            'auction_won_buyer' => [
                'label'               => 'برنده مزایده (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، تبریک! شما برنده حراجی {0} با مبلغ {1} تومان شدید.',
                'smsir_pattern'       => 'کاربر گرامی، تبریک! شما برنده حراجی #listing_title# با مبلغ #amount# تومان شدید.',
                'sms_vars'            => ['listing_title' => 'نام محصول', 'amount' => 'مبلغ نهایی'],
            ],
            'auction_ended_seller' => [
                'label'               => 'پایان مزایده (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، حراجی {0} به پایان رسید. برنده با مبلغ {1} تومان مشخص شد.',
                'smsir_pattern'       => 'فروشنده گرامی، حراجی #listing_title# به پایان رسید. برنده با مبلغ #amount# تومان مشخص شد.',
                'sms_vars'            => ['listing_title' => 'نام محصول', 'amount' => 'مبلغ نهایی'],
            ],
            'listing_approved_seller' => [
                'label'               => 'تایید آگهی (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، آگهی {0} شما تایید و در سایت منتشر شد.',
                'smsir_pattern'       => 'فروشنده گرامی، آگهی #listing_title# شما تایید و در سایت منتشر شد.',
                'sms_vars'            => ['listing_title' => 'نام محصول'],
            ],
            'listing_rejected_seller' => [
                'label'               => 'رد آگهی (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، آگهی {0} شما رد شد.',
                'smsir_pattern'       => 'فروشنده گرامی، آگهی #listing_title# شما رد شد.',
                'sms_vars'            => ['listing_title' => 'نام محصول'],
            ],
            'withdrawal_approved' => [
                'label'               => 'تایید درخواست برداشت (کاربر)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، درخواست برداشت {0} تومان شما تایید شد.',
                'smsir_pattern'       => 'کاربر گرامی، درخواست برداشت #amount# تومان شما تایید شد.',
                'sms_vars'            => ['amount' => 'مبلغ'],
            ],
            'withdrawal_rejected' => [
                'label'               => 'رد درخواست برداشت (کاربر)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، درخواست برداشت {0} تومان شما رد شد.',
                'smsir_pattern'       => 'کاربر گرامی، درخواست برداشت #amount# تومان شما رد شد.',
                'sms_vars'            => ['amount' => 'مبلغ'],
            ],
            'withdrawal_requested_admin' => [
                'label'               => 'درخواست برداشت جدید (ادمین)',
                'recipient'           => 'admin',
                'melipayamak_pattern' => 'ادمین گرامی، درخواست برداشت جدید {0} تومان از کاربر {1} ثبت شد.',
                'smsir_pattern'       => 'ادمین گرامی، درخواست برداشت جدید #amount# تومان از کاربر #user_name# ثبت شد.',
                'sms_vars'            => ['amount' => 'مبلغ', 'user_name' => 'نام کاربر'],
            ],
            'new_order_admin' => [
                'label'               => 'سفارش جدید (ادمین)',
                'recipient'           => 'admin',
                'melipayamak_pattern' => 'ادمین گرامی، سفارش جدید {0} به مبلغ {1} تومان ثبت شد.',
                'smsir_pattern'       => 'ادمین گرامی، سفارش جدید #order_number# به مبلغ #amount# تومان ثبت شد.',
                'sms_vars'            => ['order_number' => 'شماره سفارش', 'amount' => 'مبلغ'],
            ],
            'new_bid_admin' => [
                'label'               => 'پیشنهاد جدید (ادمین)',
                'recipient'           => 'admin',
                'melipayamak_pattern' => 'ادمین گرامی، پیشنهاد جدید {0} تومان برای حراجی {1} ثبت شد.',
                'smsir_pattern'       => 'ادمین گرامی، پیشنهاد جدید #amount# تومان برای حراجی #listing_title# ثبت شد.',
                'sms_vars'            => ['amount' => 'مبلغ', 'listing_title' => 'نام محصول'],
            ],
            'new_listing_admin' => [
                'label'               => 'آگهی جدید (ادمین)',
                'recipient'           => 'admin',
                'melipayamak_pattern' => 'ادمین گرامی، آگهی جدید {0} توسط {1} ثبت شد.',
                'smsir_pattern'       => 'ادمین گرامی، آگهی جدید #listing_title# توسط #seller_name# ثبت شد.',
                'sms_vars'            => ['listing_title' => 'نام محصول', 'seller_name' => 'نام فروشنده'],
            ],
            'new_user_admin' => [
                'label'               => 'کاربر جدید (ادمین)',
                'recipient'           => 'admin',
                'melipayamak_pattern' => 'ادمین گرامی، کاربر جدید {0} ثبت نام کرد.',
                'smsir_pattern'       => 'ادمین گرامی، کاربر جدید #user_name# ثبت نام کرد.',
                'sms_vars'            => ['user_name' => 'نام کاربر'],
            ],
            'seller_request_admin' => [
                'label'               => 'درخواست فروشندگی جدید (ادمین)',
                'recipient'           => 'admin',
                'melipayamak_pattern' => 'ادمین گرامی، درخواست فروشندگی جدید از کاربر {0} ثبت شد.',
                'smsir_pattern'       => 'ادمین گرامی، درخواست فروشندگی جدید از کاربر #user_name# ثبت شد.',
                'sms_vars'            => ['user_name' => 'نام کاربر'],
            ],
            'seller_approved' => [
                'label'               => 'تایید درخواست فروشندگی (کاربر)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، درخواست فروشندگی شما تایید شد.',
                'smsir_pattern'       => 'کاربر گرامی، درخواست فروشندگی شما تایید شد.',
                'sms_vars'            => [],
            ],
            'seller_rejected' => [
                'label'               => 'رد درخواست فروشندگی (کاربر)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، درخواست فروشندگی شما رد شد.',
                'smsir_pattern'       => 'کاربر گرامی، درخواست فروشندگی شما رد شد.',
                'sms_vars'            => [],
            ],
            'auction_deposit_forfeited_buyer' => [
                'label'               => 'ضبط سپرده حراجی (خریدار)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، به دلیل عدم تکمیل پرداخت حراجی {0}، سپرده {1} تومان شما ضبط شد.',
                'smsir_pattern'       => 'کاربر گرامی، به دلیل عدم تکمیل پرداخت حراجی #listing_title#، سپرده #amount# تومان شما ضبط شد.',
                'sms_vars'            => ['listing_title' => 'نام محصول', 'amount' => 'مبلغ سپرده'],
            ],
            'auction_deposit_forfeited_seller' => [
                'label'               => 'ضبط سپرده حراجی (فروشنده)',
                'recipient'           => 'seller',
                'melipayamak_pattern' => 'فروشنده گرامی، خریدار حراجی {0} پرداخت را تکمیل نکرد و سپرده {1} تومان ضبط شد.',
                'smsir_pattern'       => 'فروشنده گرامی، خریدار حراجی #listing_title# پرداخت را تکمیل نکرد و سپرده #amount# تومان ضبط شد.',
                'sms_vars'            => ['listing_title' => 'نام محصول', 'amount' => 'مبلغ سپرده'],
            ],
            'seller_contract_verification' => [
                'label'               => 'تایید قرارداد فروشندگی (کاربر)',
                'recipient'           => 'buyer',
                'melipayamak_pattern' => 'کاربر گرامی، کد تایید قرارداد فروشندگی شما: {0}. اعتبار: {1} دقیقه.',
                'smsir_pattern'       => 'کاربر گرامی، کد تایید قرارداد فروشندگی شما: #code#. اعتبار: #expiration_minutes# دقیقه.',
                'sms_vars'            => ['code' => 'کد تایید', 'expiration_minutes' => 'مدت اعتبار (دقیقه)'],
            ],
        ];
    }

    public static function forEvent(string $key): ?self
    {
        return Cache::remember("notif_setting_{$key}", 300, fn() =>
            static::where('event_key', $key)->first()
        );
    }

    public static function seedDefaults(): void
    {
        foreach (static::getEvents() as $key => $info) {
            static::firstOrCreate(
                ['event_key' => $key],
                [
                    'event_label'  => $info['label'],
                    'recipient'    => $info['recipient'],
                    'via_database' => true,
                    'via_sms'      => false,
                    'via_email'    => false,
                ]
            );
        }
    }
}
