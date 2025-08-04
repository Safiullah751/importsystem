<?php

namespace App\Filament\Pages;

use App\Models\Warehouse;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Support\Htmlable;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class SalesPanel extends Page
{
    protected static string $view = 'filament.pages.sales-panel';
    protected static ?string $navigationIcon = 'maki-warehouse';
    protected static ?string $navigationLabel = 'فروش ';
    protected static ?string $title = null;

    public function getTitle(): string|Htmlable
    {
        return '';
    }

    public string $saleType = '';
    public bool $showOverlayForm = false;

    public string $barcode = '';
    public string $name = '';
    public int $quantity = 1;
    public float $price = 0;
    public float $total = 0;

    public array $items = [];
    public ?Sale $lastSale = null;

    // جستجو با نام
    public string $searchName = '';
    public array $suggestions = [];

    /** باز کردن فرم فروش پرچون */
    public function switchToRetail(): void
    {
        $this->saleType = 'retail';
        $this->showOverlayForm = true;
    }

    /** باز کردن فرم فروش عمده */
    public function switchToWholesale(): void
    {
        $this->saleType = 'wholesale';
        $this->showOverlayForm = true;
    }

    /** وقتی بارکد تغییر کند */
    public function updatedBarcode(): void
    {
        $barcode = $this->convertPersianToEnglish($this->barcode);
        $this->barcode = $barcode;

        $product = Warehouse::where('barcode', $barcode)->first();

        if ($product) {
            $this->name = $product->name;
            $this->price = $this->saleType === 'retail'
                ? $product->retail_price
                : $product->whole_price;
            $this->quantity = 1;
            $this->calculateTotal();
        }
    }

    /** جستجو با نام محصول */
    public function updatedSearchName()
    {
        if (strlen($this->searchName) > 1) {
            $this->suggestions = Warehouse::where('name', 'like', '%' . $this->searchName . '%')
                ->limit(5)
                ->get()
                ->toArray();
        } else {
            $this->suggestions = [];
        }
    }

    /** انتخاب محصول از پیشنهادات */
    public function selectProduct($id)
    {
        $product = Warehouse::find($id);
        if ($product) {
            $this->barcode = $product->barcode;
            $this->name = $product->name;
            $this->price = $this->saleType === 'retail'
                ? $product->retail_price
                : $product->whole_price;
            $this->quantity = 1;
            $this->calculateTotal();
        }
        $this->searchName = '';
        $this->suggestions = [];
    }

    public function updatedQuantity(): void
    {
        $this->calculateTotal();
    }

    public function calculateTotal(): void
    {
        $this->total = $this->quantity * $this->price;
    }

    /** اضافه کردن محصول به لیست فروش */
 // متد submitForm اصلاح شده
public function submitForm(): void
{
    if (empty($this->name)) {
        Notification::make()->title('محصول انتخاب نشده است!')->danger()->send();
        return;
    }

    $existingKey = collect($this->items)->search(
        fn($item) => $item['barcode'] === $this->barcode && $this->barcode !== ''
    );

    if ($existingKey !== false) {
        $this->items[$existingKey]['quantity'] += $this->quantity;
        $this->items[$existingKey]['total'] += $this->total;
    } else {
        $this->items[] = [
            'name' => $this->name,
            'barcode' => $this->barcode,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'total' => $this->total,
        ];
    }

    // خالی کردن فرم
    $this->resetForm();
    $this->searchName = '';
    $this->suggestions = [];
}


  
     /** نهایی کردن فاکتور با محاسبه فایده و ضرر */
     public function finalizeInvoice(): void
     {
         if (empty($this->items)) {
             Notification::make()
                 ->title('⚠️ کالایی برای ثبت وجود ندارد!')
                 ->warning()
                 ->send();
             return;
         }
 
         DB::transaction(function () {
             $totalPrice = collect($this->items)->sum('total');
 
             $sale = new Sale();
             $sale->sale_type = $this->saleType;
             $sale->total_price = $totalPrice;
             $sale->save();
 
             $sale->invoice_number = $sale->id;
             $sale->save();
 
             $this->lastSale = $sale;
 
             foreach ($this->items as $item) {
                 $warehouse = Warehouse::where('barcode', $item['barcode'])->first();
                 if (!$warehouse) continue;
 
                 // محاسبه سود و ضرر برای هر آیتم
                 $unitProfit = $item['price'] - $warehouse->price; // قیمت فروش - قیمت خرید
                 $totalProfit = $unitProfit * $item['quantity'];
 
                 $profit = $totalProfit > 0 ? $totalProfit : 0;
                 $loss = $totalProfit < 0 ? abs($totalProfit) : 0;
 
                 // کم کردن موجودی انبار
                 $warehouse->all_exist_number -= $item['quantity'];
 
                 // کم کردن از تعداد بزرگ اگر تعریف شده بود
                 if ($warehouse->big_quantity > 0) {
                     $reduceQty = intdiv($item['quantity'], $warehouse->big_quantity);
                     if ($reduceQty > 0) {
                         $warehouse->quantity = max(0, $warehouse->quantity - $reduceQty);
                     }
                 }
                 $warehouse->save();
 
                 // ثبت آیتم فروش
                 SaleItem::create([
                     'sale_id' => $sale->id,
                     'warehouse_id' => $warehouse->id,
                     'quantity' => $item['quantity'],
                     'price_per_unit' => $item['price'],
                     'total_price' => $item['total'],
                     'profit' => $profit,
                     'loss' => $loss,
                 ]);
             }
         });
 
         Notification::make()
             ->title('✅ فاکتور با موفقیت ثبت شد!')
             ->success()
             ->send();
     }

    /** چاپ فاکتور */
    public function printInvoice(): void
    {
        if (!$this->lastSale) {
            Notification::make()
                ->title('⚠️ ابتدا فاکتور را ثبت کنید!')
                ->warning()
                ->send();
            return;
        }

        $sale = $this->lastSale->load('items.warehouse');

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A5-L',
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
            'fontDir' => array_merge($fontDirs, [
                public_path('fonts')
            ]),
            'fontdata' => $fontData + [
                'vazir' => [
                    'R' => 'Vazir.ttf',  
                ]
            ],
            'default_font' => 'vazir',
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        $stylesheet = "
            body { font-family: 'vazir', sans-serif; font-size: 13pt; direction: rtl; text-align: right; }
            table { width: 100%; border-collapse: collapse; font-size: 12pt; }
            th, td { border: 1px solid #000; padding: 5px; text-align: center; }
            th { background: #f0f0f0; }
        ";
        $mpdf->WriteHTML($stylesheet, \Mpdf\HTMLParserMode::HEADER_CSS);

        $html = view('pdf.invoice', compact('sale'))->render();
        $mpdf->WriteHTML($html, \Mpdf\HTMLParserMode::HTML_BODY);

        $fileName = 'invoice-' . now()->timestamp . '.pdf';
        $filePath = storage_path('app/public/' . $fileName);
        $mpdf->Output($filePath, \Mpdf\Output\Destination::FILE);

        $this->items = [];
        $this->lastSale = null;

        Notification::make()
            ->title('🖨️ فاکتور آماده چاپ شد!')
            ->success()
            ->send();

        $this->dispatch('download-invoice', url: asset('storage/' . $fileName));
    }

    /** ریست فرم */
    private function resetForm(): void
    {
        $this->barcode = '';
        $this->name = '';
        $this->quantity = 1;
        $this->price = 0;
        $this->total = 0;
    }

    // افزایش تعداد یک آیتم بر اساس ایندکس
public function increaseQuantity(int $index): void
{
    if (!isset($this->items[$index])) return;

    $this->items[$index]['quantity']++;
    $this->items[$index]['total'] = $this->items[$index]['quantity'] * $this->items[$index]['price'];
}

// کاهش تعداد یک آیتم (تا حداقل 1)
public function decreaseQuantity(int $index): void
{
    if (!isset($this->items[$index])) return;

    if ($this->items[$index]['quantity'] > 1) {
        $this->items[$index]['quantity']--;
        $this->items[$index]['total'] = $this->items[$index]['quantity'] * $this->items[$index]['price'];
    } else {
        // اگر خواستید تعداد صفر شود، می‌توانید حذف کنید:
        // $this->removeItem($index);
    }
}

// حذف آیتم از لیست
public function removeItem(int $index): void
{
    if (!isset($this->items[$index])) return;

    array_splice($this->items, $index, 1);
}

  
    private function convertPersianToEnglish(string $input): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        return str_replace($persian, $english, $input);
    }
}
