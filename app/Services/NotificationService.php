<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\Listing;
use App\Models\Bid;
use App\Models\Order;

class NotificationService
{
    private function normalizePath(string $link): string
    {
        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://')) {
            $parsed = parse_url($link);
            return ($parsed['path'] ?? '/') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
        }
        return $link;
    }

    private function listingPath(Listing $listing): string
    {
        return url('/listings/' . $listing->slug);
    }

    private function orderPath(int|string $orderId): string
    {
        return url('/orders/' . $orderId);
    }

    private function adminListingPath(int|string $listingId): string
    {
        try {
            $listing = \App\Models\Listing::find($listingId);
            if ($listing) {
                return route('admin.listings.manage', $listing->slug);
            }
        } catch (\Throwable $e) {}
        return route('admin.listings.index');
    }

    private function adminOrderPath(int|string $orderId): string
    {
        return url('/admin/orders/' . $orderId);
    }

    private function adminUserPath(int|string $userId): string
    {
        return url('/admin/users/' . $userId);
    }

    private function adminSellerPath(int|string $userId): string
    {
        return url('/admin/sellers/' . $userId);
    }

    private function adminWithdrawalPath(): string
    {
        return url('/admin/withdrawals');
    }

    public function notifyNewBid(Bid $bid): void
    {
        $listing = $bid->listing;
        $seller = $listing->seller;

        Notification::create([
            'user_id' => $seller->id,
            'type' => 'bid',
            'title' => 'پیشنهاد جدید در مزایده',
            'message' => sprintf('کاربر %s پیشنهاد %s تومان برای "%s" ثبت کرد', $bid->user->name, number_format($bid->amount), $listing->title),
            'icon' => 'gavel',
            'color' => 'blue',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to seller
        app(\App\Services\NotificationDispatcher::class)->dispatch('new_bid_seller', $seller, [
            'amount' => number_format($bid->amount),
            'listing_title' => $listing->title,
        ]);

        $this->notifyAdmins('bid', 'پیشنهاد جدید', sprintf('پیشنهاد %s تومان برای "%s" ثبت شد', number_format($bid->amount), $listing->title), 'gavel', 'blue', $this->adminListingPath($listing->id), [
            'amount' => number_format($bid->amount),
            'listing_title' => $listing->title,
        ]);
    }

    public function notifyOutbid(Bid $newBid, User $previousBidder): void
    {
        $listing = $newBid->listing;

        Notification::create([
            'user_id' => $previousBidder->id,
            'type' => 'outbid',
            'title' => 'پیشنهاد بالاتری ثبت شد',
            'message' => sprintf('پیشنهاد %s تومان برای "%s" ثبت شد. پیشنهاد شما دیگر بالاترین پیشنهاد نیست', number_format($newBid->amount), $listing->title),
            'icon' => 'trending_up',
            'color' => 'orange',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to previous bidder
        app(\App\Services\NotificationDispatcher::class)->dispatch('outbid_buyer', $previousBidder, [
            'listing_title' => $listing->title,
            'amount' => number_format($newBid->amount),
        ]);
    }

    public function notifyAuctionEndingSoon(Listing $listing, int $hoursRemaining): void
    {
        $seller = $listing->seller;

        Notification::create([
            'user_id' => $seller->id,
            'type' => 'auction_ending',
            'title' => 'مزایده در حال پایان',
            'message' => sprintf('مزایده "%s" %d ساعت دیگر پایان می‌یابد', $listing->title, $hoursRemaining),
            'icon' => 'warning',
            'color' => 'yellow',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);

        foreach ($listing->participations as $participation) {
            Notification::create([
                'user_id' => $participation->user_id,
                'type' => 'auction_ending',
                'title' => 'مزایده در حال پایان',
                'message' => sprintf('مزایده "%s" که در آن شرکت کرده‌اید %d ساعت دیگر پایان می‌یابد', $listing->title, $hoursRemaining),
                'icon' => 'warning',
                'color' => 'yellow',
                'link' => $this->listingPath($listing),
                'is_read' => false,
            ]);
        }
    }

    public function notifyNewOrder(Order $order): void
    {
        $seller = $order->seller;
        $listing = $order->items->first()?->listing;
        $isAuction = $listing && $listing->required_deposit > 0;

        if ($isAuction) {
            Notification::create([
                'user_id' => $seller->id,
                'type' => 'order',
                'title' => 'تکمیل پرداخت حراجی',
                'message' => sprintf('مبلغ حراجی "%s" توسط خریدار تکمیل شد و منتظر تایید و ارسال شما است', $listing->title),
                'icon' => 'shopping_bag',
                'color' => 'green',
                'link' => $this->orderPath($order->id),
                'is_read' => false,
            ]);
            
            // Send SMS/Email to seller
            app(\App\Services\NotificationDispatcher::class)->dispatch('order_placed_seller', $seller, [
                'order_number' => $order->order_number,
                'buyer_name' => $order->buyer->name,
                'listing_title' => $listing->title,
                'amount' => number_format($order->total),
            ]);
        } else {
            Notification::create([
                'user_id' => $seller->id,
                'type' => 'order',
                'title' => 'سفارش جدید',
                'message' => sprintf('سفارش #%s به مبلغ %s تومان ثبت شد', $order->order_number, number_format($order->total)),
                'icon' => 'shopping_bag',
                'color' => 'green',
                'link' => $this->orderPath($order->id),
                'is_read' => false,
            ]);
            
            // Send SMS/Email to seller
            app(\App\Services\NotificationDispatcher::class)->dispatch('order_placed_seller', $seller, [
                'order_number' => $order->order_number,
                'buyer_name' => $order->buyer->name,
                'listing_title' => $listing ? $listing->title : 'محصول',
                'amount' => number_format($order->total),
            ]);
        }

        Notification::create([
            'user_id' => $order->buyer_id,
            'type' => 'order',
            'title' => 'سفارش شما ثبت شد',
            'message' => sprintf('سفارش #%s به مبلغ %s تومان با موفقیت ثبت شد', $order->order_number, number_format($order->total)),
            'icon' => 'shopping_bag',
            'color' => 'green',
            'link' => $this->orderPath($order->id),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to buyer
        app(\App\Services\NotificationDispatcher::class)->dispatch('order_placed_buyer', $order->buyer, [
            'order_number' => $order->order_number,
            'listing_title' => $listing ? $listing->title : 'محصول',
            'amount' => number_format($order->total),
        ]);

        $this->notifyAdmins('order', 'سفارش جدید', sprintf('سفارش #%d به مبلغ %s تومان ثبت شد', $order->id, number_format($order->total_amount)), 'shopping_bag', 'green', $this->adminOrderPath($order->id), [
            'order_number' => $order->order_number,
            'amount' => number_format($order->total),
        ]);
    }

    public function notifyOrderCancelled(Order $order, string $cancelledBy, float $penalty): void
    {
        $penaltyFormatted = number_format($penalty);

        if ($cancelledBy === 'seller') {
            Notification::create([
                'user_id' => $order->buyer_id,
                'type' => 'order',
                'title' => 'لغو سفارش توسط فروشنده',
                'message' => sprintf('سفارش #%s توسط فروشنده لغو شد. مبلغ سفارش به کیف پول شما بازگشت داده شد.', $order->order_number),
                'icon' => 'cancel',
                'color' => 'red',
                'link' => $this->orderPath($order->id),
                'is_read' => false,
            ]);
            Notification::create([
                'user_id' => $order->seller_id,
                'type' => 'order',
                'title' => 'لغو سفارش',
                'message' => sprintf('سفارش #%s لغو شد. جریمه لغو: %s تومان از کیف پول شما کسر شد.', $order->order_number, $penaltyFormatted),
                'icon' => 'cancel',
                'color' => 'red',
                'link' => $this->orderPath($order->id),
                'is_read' => false,
            ]);
        } else {
            Notification::create([
                'user_id' => $order->seller_id,
                'type' => 'order',
                'title' => 'لغو سفارش توسط خریدار',
                'message' => sprintf('سفارش #%s توسط خریدار لغو شد.', $order->order_number),
                'icon' => 'cancel',
                'color' => 'red',
                'link' => $this->orderPath($order->id),
                'is_read' => false,
            ]);
            Notification::create([
                'user_id' => $order->buyer_id,
                'type' => 'order',
                'title' => 'لغو سفارش',
                'message' => sprintf('سفارش #%s لغو شد. جریمه لغو: %s تومان از کیف پول شما کسر شد.', $order->order_number, $penaltyFormatted),
                'icon' => 'cancel',
                'color' => 'red',
                'link' => $this->orderPath($order->id),
                'is_read' => false,
            ]);
        }

        $this->notifyAdmins('order', 'لغو سفارش', sprintf('سفارش #%s توسط %s لغو شد. جریمه: %s تومان', $order->order_number, $cancelledBy === 'seller' ? 'فروشنده' : 'خریدار', $penaltyFormatted), 'cancel', 'red', $this->adminOrderPath($order->id), [
            'order_number' => $order->order_number,
            'amount' => $penaltyFormatted,
        ]);
    }

    public function notifyOrderShipped(Order $order): void
    {
        $testDays = (int) \App\Models\SiteSetting::get('order_test_period_days', 7);

        Notification::create([
            'user_id' => $order->buyer_id,
            'type' => 'order',
            'title' => 'سفارش ارسال شد',
            'message' => sprintf('سفارش #%s ارسال شد. کد رهگیری: %s - از الان تا %d روز وقت دارید کالا را دریافت و تست کنید.', $order->order_number, $order->tracking_number, $testDays),
            'icon' => 'local_shipping',
            'color' => 'blue',
            'link' => $this->orderPath($order->id),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to buyer
        $listing = $order->items->first()?->listing;
        app(\App\Services\NotificationDispatcher::class)->dispatch('order_shipped_buyer', $order->buyer, [
            'order_number' => $order->order_number,
            'seller_name' => $order->seller->name,
            'tracking_number' => $order->tracking_number,
        ]);

        $this->notifyAdmins('order', 'ارسال سفارش', sprintf('سفارش #%s ارسال شد. کد رهگیری: %s', $order->order_number, $order->tracking_number), 'local_shipping', 'blue', $this->adminOrderPath($order->id), [
            'order_number' => $order->order_number,
            'tracking_number' => $order->tracking_number,
        ]);
    }

    public function notifyAuctionWon(Listing $listing, User $winner, int $winningAmount): void
    {
        Notification::create([
            'user_id' => $winner->id,
            'type' => 'auction_won',
            'title' => 'برنده مزایده شدید! 🎉',
            'message' => sprintf('تبریک! شما برنده مزایده "%s" با مبلغ %s تومان شدید. برای تکمیل خرید و پرداخت مبلغ باقیمانده، به صفحه مزایده مراجعه کنید.', $listing->title, number_format($winningAmount)),
            'icon' => 'celebration',
            'color' => 'green',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to winner
        app(\App\Services\NotificationDispatcher::class)->dispatch('auction_won_buyer', $winner, [
            'listing_title' => $listing->title,
            'amount' => number_format($winningAmount),
        ]);
    }

    public function notifyDepositForfeited(Listing $listing, User $buyer, int $depositAmount): void
    {
        $formattedAmount = number_format($depositAmount);

        // اعلان به خریدار
        Notification::create([
            'user_id' => $buyer->id,
            'type'    => 'auction_deposit_forfeited',
            'title'   => 'سپرده حراجی ضبط شد',
            'message' => sprintf('به دلیل عدم تکمیل پرداخت حراجی "%s" در مهلت مقرر، سپرده %s تومان شما ضبط شد.', $listing->title, $formattedAmount),
            'icon'    => 'money_off',
            'color'   => 'red',
            'link'    => $this->listingPath($listing),
            'is_read' => false,
        ]);

        app(\App\Services\NotificationDispatcher::class)->dispatch('auction_deposit_forfeited_buyer', $buyer, [
            'listing_title' => $listing->title,
            'amount'        => $formattedAmount,
        ]);

        // اعلان به فروشنده
        Notification::create([
            'user_id' => $listing->seller_id,
            'type'    => 'auction_deposit_forfeited',
            'title'   => 'خریدار پرداخت را تکمیل نکرد',
            'message' => sprintf('خریدار حراجی "%s" پرداخت را در مهلت مقرر تکمیل نکرد و سپرده %s تومان ضبط شد.', $listing->title, $formattedAmount),
            'icon'    => 'money_off',
            'color'   => 'orange',
            'link'    => $this->listingPath($listing),
            'is_read' => false,
        ]);

        app(\App\Services\NotificationDispatcher::class)->dispatch('auction_deposit_forfeited_seller', $listing->seller, [
            'listing_title' => $listing->title,
            'amount'        => $formattedAmount,
        ]);
    }

    public function notifyPaymentReceived(User $user, float $amount): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'payment',
            'title' => 'پرداخت دریافت شد',
            'message' => sprintf('مبلغ %s تومان به کیف پول شما واریز شد', number_format($amount)),
            'icon' => 'payments',
            'color' => 'green',
            'link' => url('/wallet'),
            'is_read' => false,
        ]);
    }

    public function notifyNewUser(User $user): void
    {
        $this->notifyAdmins('user', 'کاربر جدید', sprintf('کاربر جدیدی با نام "%s" ثبت‌نام کرد', $user->name), 'person_add', 'blue', $this->adminUserPath($user->id), [
            'user_name' => $user->name,
        ]);
    }

    public function notifySellerApproved(User $user): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'seller_approved',
            'title' => 'درخواست فروشندگی تایید شد',
            'message' => 'تبریک! درخواست فروشندگی شما تایید شد و اکنون می‌توانید محصولات خود را اضافه کنید',
            'icon' => 'check_circle',
            'color' => 'green',
            'link' => url('/dashboard'),
            'is_read' => false,
        ]);

        $this->notifyAdmins('seller', 'فروشنده تایید شد', sprintf('درخواست فروشندگی کاربر "%s" تایید شد', $user->name), 'check_circle', 'green', $this->adminSellerPath($user->id), [
            'user_name' => $user->name,
        ]);
    }

    public function notifySellerRejected(User $user, string $reason): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'seller_rejected',
            'title' => 'درخواست فروشندگی رد شد',
            'message' => sprintf('درخواست فروشندگی شما رد شد. دلیل: %s', $reason),
            'icon' => 'cancel',
            'color' => 'red',
            'link' => url('/seller-request'),
            'is_read' => false,
        ]);

        $this->notifyAdmins('seller', 'فروشنده رد شد', sprintf('درخواست فروشندگی کاربر "%s" رد شد. دلیل: %s', $user->name, $reason), 'cancel', 'red', $this->adminSellerPath($user->id), [
            'user_name' => $user->name,
        ]);
    }

    public function notifySellerSuspended(User $user, string $reason): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'seller_suspended',
            'title' => 'حساب فروشندگی شما تعلیق شد',
            'message' => sprintf('حساب فروشندگی شما تعلیق شد. دلیل: %s', $reason),
            'icon' => 'block',
            'color' => 'orange',
            'link' => url('/dashboard'),
            'is_read' => false,
        ]);

        $this->notifyAdmins('seller', 'فروشنده تعلیق شد', sprintf('حساب فروشندگی کاربر "%s" تعلیق شد. دلیل: %s', $user->name, $reason), 'block', 'orange', $this->adminSellerPath($user->id), [
            'user_name' => $user->name,
        ]);
    }

    public function notifySellerReactivated(User $user): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'seller_reactivated',
            'title' => 'حساب فروشندگی شما فعال شد',
            'message' => 'حساب فروشندگی شما مجدداً فعال شد و می‌توانید محصولات خود را اضافه کنید',
            'icon' => 'check_circle',
            'color' => 'green',
            'link' => url('/dashboard'),
            'is_read' => false,
        ]);

        $this->notifyAdmins('seller', 'فروشنده فعال شد', sprintf('حساب فروشندگی کاربر "%s" فعال شد', $user->name), 'check_circle', 'green', $this->adminSellerPath($user->id), [
            'user_name' => $user->name,
        ]);
    }

    public function notifyWithdrawalRequested(User $user, int $amount): void
    {
        $this->notifyAdmins('withdrawal', 'درخواست برداشت جدید', sprintf('کاربر %s درخواست برداشت %s تومان ثبت کرد', $user->name, number_format($amount)), 'account_balance', 'orange', $this->adminWithdrawalPath(), [
            'amount' => number_format($amount),
            'user_name' => $user->name,
        ]);
    }

    public function notifySellerRequest(User $user): void
    {
        $this->notifyAdmins('seller_request', 'درخواست فروشندگی جدید', sprintf('کاربر %s درخواست فروشندگی ثبت کرد', $user->name), 'storefront', 'blue', $this->adminSellerPath($user->id), [
            'user_name' => $user->name,
        ]);
    }

    public function notifyNewListing(Listing $listing): void
    {
        $seller = $listing->seller;

        Notification::create([
            'user_id' => $seller->id,
            'type' => 'listing',
            'title' => 'آگهی جدید ایجاد شد',
            'message' => sprintf('آگهی "%s" با موفقیت ایجاد شد', $listing->title),
            'icon' => 'add',
            'color' => 'blue',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);

        $this->notifyAdmins('listing', 'آگهی جدید', sprintf('آگهی "%s" توسط "%s" ایجاد شد', $listing->title, $seller->name), 'add', 'blue', $this->adminListingPath($listing->id), [
            'listing_title' => $listing->title,
            'seller_name' => $seller->name,
        ]);
    }

    public function notifyListingApproved(Listing $listing): void
    {
        Notification::create([
            'user_id' => $listing->seller->id,
            'type' => 'listing_approved',
            'title' => 'آگهی تایید شد',
            'message' => sprintf('آگهی "%s" تایید شد و در سایت نمایش داده می‌شود', $listing->title),
            'icon' => 'check_circle',
            'color' => 'green',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to seller
        app(\App\Services\NotificationDispatcher::class)->dispatch('listing_approved_seller', $listing->seller, [
            'listing_title' => $listing->title,
        ]);
    }

    public function notifyListingRejected(Listing $listing, string $reason): void
    {
        Notification::create([
            'user_id' => $listing->seller->id,
            'type' => 'listing_rejected',
            'title' => 'آگهی رد شد',
            'message' => sprintf('آگهی "%s" رد شد. دلیل: %s', $listing->title, $reason),
            'icon' => 'cancel',
            'color' => 'red',
            'link' => $this->listingPath($listing),
            'is_read' => false,
        ]);
        
        // Send SMS/Email to seller
        app(\App\Services\NotificationDispatcher::class)->dispatch('listing_rejected_seller', $listing->seller, [
            'listing_title' => $listing->title,
        ]);
    }

    public function notifyOrderStatusUpdated(Order $order, string $oldStatus, string $newStatus): void
    {
        $labels = ['pending' => 'در انتظار پرداخت', 'paid' => 'پرداخت شده', 'processing' => 'در حال پردازش', 'shipped' => 'ارسال شده', 'delivered' => 'تحویل داده شده', 'cancelled' => 'لغو شده', 'refunded' => 'مرجوع شده'];
        $oldLabel = $labels[$oldStatus] ?? $oldStatus;
        $newLabel = $labels[$newStatus] ?? $newStatus;

        Notification::create([
            'user_id' => $order->buyer_id,
            'type' => 'order_status',
            'title' => 'تغییر وضعیت سفارش',
            'message' => sprintf('وضعیت سفارش #%d از "%s" به "%s" تغییر کرد', $order->id, $oldLabel, $newLabel),
            'icon' => 'update',
            'color' => 'blue',
            'link' => $this->orderPath($order->id),
            'is_read' => false,
        ]);

        Notification::create([
            'user_id' => $order->seller_id,
            'type' => 'order_status',
            'title' => 'تغییر وضعیت سفارش',
            'message' => sprintf('وضعیت سفارش #%d از "%s" به "%s" تغییر کرد', $order->id, $oldLabel, $newLabel),
            'icon' => 'update',
            'color' => 'blue',
            'link' => $this->orderPath($order->id),
            'is_read' => false,
        ]);
    }

    private function notifyAdmins(string $type, string $title, string $message, string $icon, string $color, ?string $link = null, array $smsData = []): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'icon' => $icon,
                'color' => $color,
                'link' => $link,
                'is_read' => false,
            ]);
        }
        
        // Send SMS/Email to admin test phone/email
        $testPhone = \App\Models\SiteSetting::get('admin_test_phone', '');
        $testEmail = \App\Models\SiteSetting::get('admin_test_email', '');
        
        if ($testPhone || $testEmail) {
            // Get first admin user ID for the queue record
            $firstAdmin = $admins->first();
            $adminId = $firstAdmin ? $firstAdmin->id : 0;
            
            // Create a fake admin user with test contact info for notification dispatcher
            $testAdmin = new User();
            $testAdmin->id = $adminId; // Use first admin's ID
            $testAdmin->phone = $testPhone;
            $testAdmin->email = $testEmail;
            $testAdmin->name = 'ادمین';
            
            // Map notification type to event key
            $eventKeyMap = [
                'order' => 'new_order_admin',
                'bid' => 'new_bid_admin',
                'listing' => 'new_listing_admin',
                'seller' => 'new_user_admin',
                'user' => 'new_user_admin',
                'withdrawal' => 'withdrawal_requested_admin',
                'seller_request' => 'seller_request_admin',
            ];
            
            $eventKey = $eventKeyMap[$type] ?? 'withdrawal_requested_admin';
            
            app(\App\Services\NotificationDispatcher::class)->dispatch($eventKey, $testAdmin, $smsData);
        }
    }
}
