<?php

namespace Database\Seeders;

use App\Models\DocPaymentMethod;
use Illuminate\Database\Seeder;

class DocPaymentMethodSeeder extends Seeder
{
    public function run()
    {
        $methods = [
            ['id' => 1, 'name_arabic' => 'كاش', 'name_english' => 'Cash'],
            ['id' => 2, 'name_arabic' => 'بطاقة صراف', 'name_english' => 'Card ATM'],
            ['id' => 3, 'name_arabic' => 'بطاقة إئتمانية', 'name_english' => 'Card Credit'],
            ['id' => 4, 'name_arabic' => 'سداد', 'name_english' => 'SDAD'],
            ['id' => 5, 'name_arabic' => 'شيك', 'name_english' => 'Check'],
            ['id' => 6, 'name_arabic' => 'تحويل بنك', 'name_english' => 'Transfer Bank'],
        ];

        foreach ($methods as $method) {
            DocPaymentMethod::create($method);
        }
    }
}
