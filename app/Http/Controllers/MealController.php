<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MealController extends Controller
{
    private function meals()
    {
        $meals = [
            1 => [
                'id' => 1,
                'name' => 'منسف أردني باللحم البلدي',
                'category' => 'أطباق رئيسية',
                'price' => 45,
                'calories' => 850,
                'description' => 'طبق منسف تقليدي مطبوخ بلبن الجميد الكركي الأصيل مع الأرز والمكسرات.'
            ],
            2 => [
                'id' => 2,
                'name' => 'مقلوبة باذنجان بالدجاج',
                'category' => 'أطباق رئيسية',
                'price' => 35,
                'calories' => 720,
                'description' => 'أرز متبل بالبهارات العربية مع الدجاج المحمر وشرائح الباذنجان واللوز.'
            ],
            3 => [
                'id' => 3,
                'name' => 'برجر مشوي على الفحم',
                'category' => 'وجبات سريعة',
                'price' => 25,
                'calories' => 600,
                'description' => 'قطعة لحم بقري طازجة مشوية على الفحم مع جبن الشيدر وصلصة خاصة.'
            ],
            4 => [
                'id' => 4,
                'name' => 'سلطة فتوش شامية',
                'category' => 'مقبلات',
                'price' => 15,
                'calories' => 210,
                'description' => 'خضار طازجة مع خبز محمص ودبس الرمان وزيت الزيتون البكر.'
            ],
            5 => [
                'id' => 5,
                'name' => 'كنافة نابلسية ساخنة',
                'category' => 'حلويات',
                'price' => 20,
                'calories' => 500,
                'description' => 'كنافة طازجة بالجبن العكاوي ومغطاة بالقطر والفستق الحلبي.'
            ],
        ];
        return $meals;
    }

    public function index()
    {
        return view('meals.index', ['meals' => $this->meals()]);
    }

    public function show(string $id)
    {
        $meals = $this->meals();
        if (!isset($meals[$id])) {
            abort(404);
        }
        return view('meals.show', ['meal' => $meals[$id]]);
    }
}