<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Exceptions\Cart\CartEmptyException;
use App\Exceptions\Order\OrderNotFoundException;
use App\Exceptions\Order\InvalidOrderStatusException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class OrderService
{
    protected $walletService;
    protected $listingService;
    protected $cartService;

    public function __construct(
        WalletService $walletService,
        ListingService $listingService,
        CartService $cartService
    ) {
        $this->walletService = $walletService;
        $this->listingService = $listingService;
        $this->cartService = $cartService;
    }

    /**
     * Create order from buy now
     */
    public function createOrderFromBuyNow(\App\Models\Listing $listing, User $buyer): Order
    {
        return DB::transaction(function () use ($listing, $buyer) {
            // Validate listing is available for buy now
            if (!$listing->buy_now_price || $listing->buy_now_price <= 0) {
                throw new \InvalidArgumentException('خرید فوری برای این حراجی فعال نیست.');
            }

            if (!$listing->isActive()) {
                throw new \InvalidArgumentException('این حراجی فعال نیست.');
            }

            // Check wallet balance
            $wallet = $buyer->wallet;
            if (!$wallet || $wallet->balance < $listing->buy_now_price) {
                throw new \App\Exceptions\Wallet\InsufficientBalanceException(
                    $buyer->id,
                    $listing->buy_now_price,
                    $wallet ? $wallet->balance : 0
                );
            }

            // Create order with processing status (payment already done via wallet)
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'buyer_id' => $buyer->id,
                'seller_id' => $listing->seller_id,
                'status' => 'processing',
                'subtotal' => $listing->buy_now_price,
                'shipping_cost' => 0, // Will be set when shipping method is selected
                'total' => $listing->buy_now_price,
                'shipping_address' => null, // Will be set later
            ]);

            // Create order item
            OrderItem::create([
                'order_id' => $order->id,
                'listing_id' => $listing->id,
                'quantity' => 1,
                'price_snapshot' => $listing->buy_now_price,
                'subtotal' => $listing->buy_now_price,
            ]);

            // Process payment - deduct from buyer
            $this->walletService->deduct(
                $buyer,
                $listing->buy_now_price,
                'خرید فوری حراجی: ' . $listing->title,
                $order
            );

            // Add to seller (will be held until delivery confirmation)
            $this->walletService->addFunds(
                $listing->seller,
                $listing->buy_now_price,
                'فروش خرید فوری: ' . $listing->title
            );

            // End the auction
            $listing->status = 'completed';
            $listing->current_winner_id = null; // خریدار فوری برنده است، نه بیدر
            $listing->buy_now_buyer_id = $buyer->id;
            $listing->save();

            // Release deposits for ALL bidders who participated (including buyer if they had a deposit)
            $participations = \App\Models\AuctionParticipation::where('listing_id', $listing->id)
                ->whereIn('deposit_status', ['paid', 'frozen'])
                ->with('user')
                ->get();

            foreach ($participations as $participation) {
                if ($participation->user) {
                    try {
                        $depositAmt = $participation->deposit_amount > 0
                            ? $participation->deposit_amount
                            : ($listing->required_deposit ?? 0);

                        // اول status رو آپدیت کن تا scheduler دوباره پیداش نکنه
                        $participation->update(['deposit_status' => 'released']);

                        if ($depositAmt > 0) {
                            $this->walletService->releaseDeposit(
                                $participation->user,
                                $depositAmt,
                                $listing,
                                'آزادسازی سپرده برای خرید فوری: ' . $listing->title
                            );
                        }
                    } catch (\Exception $e) {
                        \Log::error("Failed to release deposit for user {$participation->user_id} on listing {$listing->id}: " . $e->getMessage());
                    }
                }
            }

            // Send notifications
            $buyer->notify(new \App\Notifications\OrderPlacedNotification($order, false));
            $listing->seller->notify(new \App\Notifications\OrderPlacedNotification($order, true));

            // Send SMS/Email notifications via NotificationService
            $notificationService = app(\App\Services\NotificationService::class);
            $notificationService->notifyOrderPlaced($order);

            return $order->fresh();
        });
    }

    /**
     * Create order from cart
     */
    public function createOrderFromCart(User $buyer, array $shippingData): Collection
    {
        return DB::transaction(function () use ($buyer, $shippingData) {
            $cart = Cart::where('user_id', $buyer->id)
                ->with('items.listing.seller')
                ->lockForUpdate()
                ->first();
            
            if (!$cart || $cart->items->isEmpty()) {
                throw new CartEmptyException('سبد خرید خالی است.');
            }
            
            // Group items by seller
            $itemsBySeller = $cart->items->groupBy('listing.seller_id');
            $orders = collect();
            
            foreach ($itemsBySeller as $sellerId => $items) {
                // Validate stock for all items
                foreach ($items as $item) {
                    if ($item->listing->stock < $item->quantity) {
                        throw new \App\Exceptions\DirectSale\OutOfStockException(
                            $item->listing->id,
                            $item->listing->title
                        );
                    }
                }
                
                // Calculate totals
                $subtotal = $items->sum(fn($item) => $item->price_snapshot * $item->quantity);
                $shippingCost = 0; // Simplified
                $total = $subtotal + $shippingCost;
                
                // Create order
                $order = Order::create([
                    'order_number' => $this->generateOrderNumber(),
                    'buyer_id' => $buyer->id,
                    'seller_id' => $sellerId,
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'total' => $total,
                    'shipping_address'     => $shippingData['shipping_address'] ?? $shippingData['address'] ?? null,
                    'shipping_city'        => $shippingData['shipping_city'] ?? null,
                    'shipping_postal_code' => $shippingData['shipping_postal_code'] ?? null,
                    'shipping_phone'       => $shippingData['shipping_phone'] ?? null,
                    'shipping_method_id'   => $shippingData['shipping_method_id'] ?? null,
                ]);
                
                // Create order items and decrement stock
                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'listing_id' => $item->listing_id,
                        'quantity' => $item->quantity,
                        'price_snapshot' => $item->price_snapshot,
                        'subtotal' => $item->price_snapshot * $item->quantity,
                    ]);
                    
                    $this->listingService->decrementStock($item->listing, $item->quantity);
                }
                
                // Process payment
                $this->walletService->deduct($buyer, $total, 'پرداخت سفارش ' . $order->order_number, $order);
                $this->walletService->addFunds(
                    User::find($sellerId),
                    $total,
                    'دریافت پرداخت سفارش ' . $order->order_number
                );
                
                // Send notifications
                $buyer->notify(new \App\Notifications\OrderPlacedNotification($order, false));
                $seller = \App\Models\User::find($sellerId);
                $seller->notify(new \App\Notifications\OrderPlacedNotification($order, true));
                // Notify seller that order is ready for processing (address provided)
                $seller->notify(new \App\Notifications\OrderReadyForProcessingNotification($order));

                // Dispatch SMS/Email via NotificationDispatcher
                $dispatcher = app(\App\Services\NotificationDispatcher::class);
                $notifData = ['order_number' => $order->order_number, 'amount' => number_format($order->total),
                    'buyer_name' => $buyer->name, 'seller_name' => $seller->name ?? ''];
                $dispatcher->dispatch('order_placed_buyer', $buyer, $notifData);
                $dispatcher->dispatch('order_placed_seller', $seller, $notifData);
                $dispatcher->dispatch('order_ready_processing', $seller, $notifData);
                
                // Send admin notification via NotificationService
                $notificationService = app(\App\Services\NotificationService::class);
                $notificationService->notifyOrderPlaced($order);
                
                $orders->push($order);
            }
            
            // Clear cart
            $this->cartService->clearCart($cart);
            
            return $orders;
        });
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Order $order, string $newStatus): Order
    {
        $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        
        if (!in_array($newStatus, $validStatuses)) {
            throw new InvalidOrderStatusException($order->status, $newStatus);
        }
        
        $oldStatus = $order->status;
        $order->status = $newStatus;
        $order->save();
        
        // If order is marked as delivered and payment not yet released, release it immediately
        if ($newStatus === 'delivered' && !$order->payment_released_at) {
            try {
                $auctionService = app(\App\Services\AuctionService::class);
                $auctionService->releasePaymentToSeller($order);
            } catch (\Exception $e) {
                // Log error but don't fail the status update
                \Log::error("Failed to release payment for order #{$order->order_number}: " . $e->getMessage());
            }
        }
        
        // Send notification using NotificationService
        $notificationService = app(\App\Services\NotificationService::class);
        $notificationService->notifyOrderStatusUpdated($order, $oldStatus, $newStatus);
        
        return $order->fresh();
    }

    /**
     * Cancel order (within 1 hour, status pending)
     */
    public function cancelOrder(Order $order, User $user): Order
    {
        // Validate cancellation eligibility
        if ($order->buyer_id !== $user->id) {
            throw new \InvalidArgumentException('فقط خریدار می‌تواند سفارش را لغو کند.');
        }
        
        if ($order->status !== 'pending') {
            throw new InvalidOrderStatusException($order->status, 'cancelled');
        }
        
        $oneHourAgo = Carbon::now()->subHour();
        if ($order->created_at->lt($oneHourAgo)) {
            throw new \InvalidArgumentException('زمان لغو سفارش (1 ساعت) گذشته است.');
        }
        
        return DB::transaction(function () use ($order) {
            // Refund buyer
            $this->walletService->refund(
                $order->buyer,
                $order->total,
                'بازگشت وجه سفارش لغو شده ' . $order->order_number,
                $order
            );
            
            // Deduct from seller
            $this->walletService->deduct(
                $order->seller,
                $order->total,
                'بازگشت وجه سفارش لغو شده ' . $order->order_number,
                $order
            );
            
            // Restore stock
            foreach ($order->items as $item) {
                $this->listingService->incrementStock($item->listing, $item->quantity);
            }
            
            // Update order status
            $order->status = 'cancelled';
            $order->save();
            
            return $order->fresh();
        });
    }

    /**
     * Get orders by user (buyer or seller)
     */
    public function getOrdersByUser(User $user, string $role = 'buyer', ?string $search = null, ?string $status = null): Collection
    {
        $query = Order::query();
        
        if ($role === 'buyer') {
            $query->where('buyer_id', $user->id);
        } else {
            $query->where('seller_id', $user->id);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('buyer', fn($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('items.listing', fn($q) => $q->where('title', 'like', "%{$search}%"));
            });
        }

        if ($status) {
            $query->where('status', $status);
        }
        
        return $query->with(['items.listing', 'buyer', 'seller'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Generate unique order number
     */
    protected function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . strtoupper(uniqid());
        } while (Order::where('order_number', $orderNumber)->exists());
        
        return $orderNumber;
    }

    /**
     * Confirm order preparation by seller (processing -> ready to ship)
     */
    public function confirmOrderPreparation(Order $order, User $seller): Order
    {
        if ($order->seller_id !== $seller->id) {
            throw new \InvalidArgumentException('فقط فروشنده می‌تواند تهیه اقلام را تایید کند.');
        }

        if ($order->status !== 'processing') {
            throw new InvalidOrderStatusException($order->status, 'ready');
        }

        return $this->updateOrderStatus($order, 'shipped');
    }

    /**
     * Add tracking number and mark as shipped
     */
    public function addTrackingNumber(Order $order, string $trackingNumber, User $seller): Order
    {
        if ($order->seller_id !== $seller->id) {
            throw new \InvalidArgumentException('فقط فروشنده می‌تواند کد رهگیری را ثبت کند.');
        }

        if ($order->status !== 'processing') {
            throw new InvalidOrderStatusException($order->status, 'shipped');
        }

        $order->tracking_number = $trackingNumber;
        $order->status = 'shipped';
        $order->shipped_at = now();
        $order->save();

        // Send notification
        $notificationService = app(\App\Services\NotificationService::class);
        $notificationService->notifyOrderShipped($order);

        return $order->fresh();
    }

    /**
     * Cancel order with penalty (for processing status)
     */
    public function cancelOrderWithPenalty(Order $order, User $user, string $cancelledBy): Order
    {
        if ($order->status !== 'processing') {
            throw new InvalidOrderStatusException($order->status, 'cancelled');
        }

        if ($cancelledBy === 'seller' && $order->seller_id !== $user->id) {
            throw new \InvalidArgumentException('فقط فروشنده می‌تواند سفارش را لغو کند.');
        }

        if ($cancelledBy === 'buyer' && $order->buyer_id !== $user->id) {
            throw new \InvalidArgumentException('فقط خریدار می‌تواند سفارش را لغو کند.');
        }

        return DB::transaction(function () use ($order, $user, $cancelledBy) {
            // Get penalty settings
            $penaltyType = \App\Models\SiteSetting::get('order_cancellation_penalty_type', 'percentage'); // 'percentage' or 'fixed'
            $penaltyValue = (float) \App\Models\SiteSetting::get('order_cancellation_penalty_value', 10);

            // Calculate penalty
            if ($penaltyType === 'percentage') {
                $penalty = ($order->total * $penaltyValue) / 100;
            } else {
                $penalty = $penaltyValue;
            }

            // Deduct penalty from canceller's wallet
            $wallet = $user->wallet;
            if ($wallet->balance < $penalty) {
                throw new \App\Exceptions\Wallet\InsufficientBalanceException(
                    $penalty,
                    $wallet->balance
                );
            }

            // Deduct penalty from user
            $wallet->balance -= $penalty;
            $wallet->save();

            \App\Models\WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'type' => 'order_cancellation_penalty',
                'amount' => -$penalty,
                'final_amount' => -$penalty,
                'balance_before' => $wallet->balance + $penalty,
                'balance_after' => $wallet->balance,
                'frozen_before' => $wallet->frozen,
                'frozen_after' => $wallet->frozen,
                'reference_type' => Order::class,
                'reference_id' => $order->id,
                'status' => 'completed',
                'description' => sprintf('جریمه لغو سفارش #%s', $order->order_number),
            ]);

            // Add penalty to site wallet and seller wallet based on settings
            $siteUser = User::getOrCreateSiteAccount();
            $siteWallet = $siteUser->wallet;

            // Get split settings: what % goes to site vs seller
            // از همون تنظیم forfeit_to_site_percentage استفاده کن
            $sitePercentage = (float) \App\Models\SiteSetting::get('forfeit_to_site_percentage', 100);
            $sellerPercentage = 100 - $sitePercentage;

            $siteAmount = (int) ($penalty * $sitePercentage / 100);
            $sellerAmount = (int) ($penalty - $siteAmount);

            // Deposit site share
            if ($siteAmount > 0) {
                $siteWallet->balance += $siteAmount;
                $siteWallet->save();

                \App\Models\WalletTransaction::create([
                    'wallet_id' => $siteWallet->id,
                    'user_id'   => $siteUser->id,
                    'type'      => 'order_cancellation_penalty_revenue',
                    'amount'    => $siteAmount,
                    'final_amount' => $siteAmount,
                    'balance_before' => $siteWallet->balance - $siteAmount,
                    'balance_after'  => $siteWallet->balance,
                    'frozen_before'  => $siteWallet->frozen,
                    'frozen_after'   => $siteWallet->frozen,
                    'reference_type' => Order::class,
                    'reference_id'   => $order->id,
                    'status'         => 'completed',
                    'description'    => sprintf('درآمد جریمه لغو سفارش #%s', $order->order_number),
                ]);
            }

            // Deposit seller share
            if ($sellerAmount > 0) {
                $sellerWallet = \App\Models\Wallet::where('user_id', $order->seller_id)->lockForUpdate()->first();
                if ($sellerWallet) {
                    $sellerWallet->balance += $sellerAmount;
                    $sellerWallet->save();

                    \App\Models\WalletTransaction::create([
                        'wallet_id' => $sellerWallet->id,
                        'user_id'   => $order->seller_id,
                        'type'      => 'deposit',
                        'amount'    => $sellerAmount,
                        'final_amount' => $sellerAmount,
                        'balance_before' => $sellerWallet->balance - $sellerAmount,
                        'balance_after'  => $sellerWallet->balance,
                        'frozen_before'  => $sellerWallet->frozen,
                        'frozen_after'   => $sellerWallet->frozen,
                        'reference_type' => Order::class,
                        'reference_id'   => $order->id,
                        'status'         => 'completed',
                        'description'    => sprintf('سهم فروشنده از جریمه لغو سفارش #%s', $order->order_number),
                    ]);
                }
            }

            // Unfreeze buyer's money and refund
            // فقط مبلغ این سفارش رو از frozen آزاد کن، نه کل frozen
            // این مبلغ = order->total (که موقع finalizeAuctionWithShipping بلاک شده)
            $buyerWallet = \App\Models\Wallet::where('user_id', $order->buyer_id)->lockForUpdate()->first();
            $frozenAmount = $order->total;
            // فقط همون مقداری که مربوط به این سفارشه رو آزاد کن
            $actualFrozen = min($frozenAmount, max(0, $buyerWallet->frozen));
            
            if ($actualFrozen > 0) {
                $buyerWallet->frozen = max(0, $buyerWallet->frozen - $actualFrozen);
                $buyerWallet->balance += $actualFrozen;
                $buyerWallet->save();
            }

            \App\Models\WalletTransaction::create([
                'wallet_id' => $buyerWallet->id,
                'user_id' => $order->buyer_id,
                'type' => 'unfreeze_refund',
                'amount' => $frozenAmount,
                'final_amount' => $frozenAmount,
                'balance_before' => $buyerWallet->balance - $actualFrozen,
                'balance_after' => $buyerWallet->balance,
                'frozen_before' => $buyerWallet->frozen + $actualFrozen,
                'frozen_after' => $buyerWallet->frozen,
                'reference_type' => Order::class,
                'reference_id' => $order->id,
                'status' => 'completed',
                'description' => sprintf('بازگشت وجه سفارش لغو شده #%s', $order->order_number),
            ]);
            
            // اگه سفارش مزایده‌ای بود، participation رو reset کن
            // تا ProcessFinalizationTimeout بتونه سپرده رو ضبط کنه
            $auctionItem = $order->items()->with('listing')->first();
            if ($auctionItem && $auctionItem->listing) {
                $auctionListing = $auctionItem->listing;
                // سپرده اولیه رو دوباره freeze کن (چون هنوز در ended state هست)
                $winnerParticipation = \App\Models\AuctionParticipation::where('listing_id', $auctionListing->id)
                    ->where('user_id', $order->buyer_id)
                    ->first();
                if ($winnerParticipation && $auctionListing->status === 'ended') {
                    // listing رو به ended برگردون تا timeout بزنه
                    $auctionListing->update(['status' => 'ended']);
                    // participation رو به paid برگردون تا timeout بتونه ضبط کنه
                    $winnerParticipation->update(['deposit_status' => 'paid']);
                }
            }

            // Update order
            $order->status = 'cancelled';
            $order->cancelled_by = $cancelledBy;
            $order->cancelled_at = now();
            $order->cancellation_penalty = $penalty;
            $order->save();

            // Send notifications
            $notificationService = app(\App\Services\NotificationService::class);
            $notificationService->notifyOrderCancelled($order, $cancelledBy, $penalty);

            return $order->fresh();
        });
    }
}
