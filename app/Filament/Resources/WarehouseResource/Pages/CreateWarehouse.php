<?php

namespace App\Filament\Resources\WarehouseResource\Pages;

use App\Filament\Resources\WarehouseResource;
use App\Models\Warehouse;
use App\Models\Inventory;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;

class CreateWarehouse extends CreateRecord
{
    protected static string $resource = WarehouseResource::class;

    public function getTitle(): string
    {
        return 'ثبت جنس';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function create(bool $shouldRedirect = true): void
    {
        $data = $this->form->getState();
        $data = $this->convertFarsiNumbers($data);

        // پیدا کردن موجودی در inventory بر اساس بارکد
        $inventory = Inventory::where('barcode', $data['barcode'])->first();

        if (!$inventory) {
            Notification::make()
                ->title('خطا: جنس در گدام یافت نشد!')
                ->danger()
                ->persistent()
                ->send();
            return;
        }

        // محاسبه مقدار کل بر اساس تعداد و بسته بزرگ
        $reducedQuantity = (int) $data['quantity'];
        $reducedBigQuantity = (int) ($data['big_quantity'] ?? 1);
        $reducedAllExistNumber = $reducedQuantity * $reducedBigQuantity;

        // چک کردن موجودی کافی
        if ($inventory->quantity < $reducedQuantity || $inventory->all_exist_number < $reducedAllExistNumber) {
            Notification::make()
                ->title('خطا: موجودی گدام کافی نیست!')
                ->danger()
                ->persistent()
                ->send();
            return;
        }

        // کم کردن از inventory
        $inventory->quantity -= $reducedQuantity;
        $inventory->all_exist_number -= $reducedAllExistNumber;
        $inventory->save();

        // واحد محصول (اگر در مدل Inventory فیلد unit داریم)
        $unit = $inventory->unit ?? 'عدد';

        // اگر قبلاً ثبت شده بود فقط آپدیت کن
        $existing = Warehouse::where('barcode', $data['barcode'])->first();

        if ($existing) {
            $existing->quantity += $reducedQuantity;
            $existing->all_exist_number += $reducedAllExistNumber;
            $existing->total_price += $data['total_price'];
            $existing->save();

            Notification::make()
                ->title('جنس به دوکان اضافه شد و از گدام کم شد')
                ->body("مقدار {$reducedQuantity} {$unit} (مجموع {$reducedAllExistNumber} عدد) از گدام منتقل شد.")
                ->success()
                ->persistent()
                ->actions([
                    Action::make('مشاهده کالا')
                        ->url(WarehouseResource::getUrl('edit', ['record' => $existing->id]))
                        ->openUrlInNewTab()
                        ->button(),
                ])
                ->send();

            $this->redirect(WarehouseResource::getUrl('edit', ['record' => $existing->id]));
            return;
        }

        // اگر قبلاً ثبت نشده بود، ثبت کن
        $this->form->fill($data);
        parent::create($shouldRedirect);

        Notification::make()
            ->title('جنس جدید به دوکان اضافه شد و از گدام کم شد')
            ->body("مقدار {$reducedQuantity} {$unit} (مجموع {$reducedAllExistNumber} عدد) از گدام منتقل شد.")
            ->success()
            ->persistent()
            ->send();
    }

    /**
     * تبدیل اعداد فارسی به انگلیسی در داده‌های فرم
     */
    private function convertFarsiNumbers(array $data): array
    {
        $farsiDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $englishDigits = ['0','1','2','3','4','5','6','7','8','9'];

        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = str_replace($farsiDigits, $englishDigits, $value);
            }
        }

        return $data;
    }
}
