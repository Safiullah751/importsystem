<?php

namespace App\Filament\Resources\LoanResource\Pages;

use App\Filament\Resources\LoanResource;
use App\Models\Customer;
use App\Models\Safe;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateLoan extends CreateRecord
{
    protected static string $resource = LoanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $customer = Customer::find($data['customer_id']);

        if ($data['type'] === 'رسید') {
            // بررسی رسید بیشتر از باقی‌مانده
            if ($customer && $data['loan_recipt'] > $customer->remaining_loan) {
                Notification::make()
                    ->title('خطا: مبلغ رسید بیشتر از باقی‌مانده قرض است!')
                    ->danger()
                    ->send();
                $this->halt();
            }

            // محاسبه باقی‌مانده جدید
            $data['reminded'] = max($customer->remaining_loan - $data['loan_recipt'], 0);

            if ($customer) {
                // اگر باقی‌مانده صفر شد همه فیلدها صفر شوند
                if ($data['reminded'] === 0) {
                    $customer->loan_amount = 0;
                    $customer->loan_recipt = 0;
                    $customer->remaining_loan = 0;
                } else {
                    $customer->loan_recipt += $data['loan_recipt'];
                    $customer->remaining_loan = $data['reminded'];
                }
                $customer->save();
            }

            /** --- بروزرسانی صندوق (Safe) --- **/
            $safe = Safe::firstOrCreate([], [
                'total' => 0,
                'today' => 0,
                'last_update' => now()->toDateString(),
            ]);

            // اگر روز عوض شده today صفر شود
            if ($safe->last_update !== now()->toDateString()) {
                $safe->today = 0;
                $safe->last_update = now()->toDateString();
            }

            // افزایش مبلغ رسید به صندوق
            $safe->today += $data['loan_recipt'];
            $safe->total += $data['loan_recipt'];
            $safe->save();
        }

        if ($data['type'] === 'بردگی') {
            $data['reminded'] = ($customer?->remaining_loan ?? 0) + ($data['amount'] ?? 0);

            if ($customer) {
                $customer->loan_amount += $data['amount'] ?? 0;
                $customer->remaining_loan = $data['reminded'];
                $customer->save();
            }
        }

        return $data;
    }
}
