<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function medicines(): array
    {
        return [
            [
                'id' => 1,
                'code' => 'BY-0101',
                'name' => 'Аспирин Кардио',
                'manufacturer' => 'Bayer',
                'form' => 'таблетки',
                'dosage_mg' => 100,
                'price' => 1850.00,
                'by_prescription' => false,
            ],
            [
                'id' => 2,
                'code' => 'BY-0102',
                'name' => 'Терафлекс',
                'manufacturer' => 'Bayer',
                'form' => 'капсулы',
                'dosage_mg' => 500,
                'price' => 9400.00,
                'by_prescription' => false,
            ],
            [
                'id' => 3,
                'code' => 'SN-0201',
                'name' => 'Но-шпа',
                'manufacturer' => 'Sanofi',
                'form' => 'таблетки',
                'dosage_mg' => 40,
                'price' => 1650.50,
                'by_prescription' => false,
            ],
            [
                'id' => 4,
                'code' => 'SN-0202',
                'name' => 'Плавикс',
                'manufacturer' => 'Sanofi',
                'form' => 'таблетки',
                'dosage_mg' => 75,
                'price' => 12300.00,
                'by_prescription' => true,
            ],
            [
                'id' => 5,
                'code' => 'ST-0301',
                'name' => 'Амоксиклав',
                'manufacturer' => 'Sandoz',
                'form' => 'таблетки',
                'dosage_mg' => 875,
                'price' => 3200.00,
                'by_prescription' => true,
            ],
            [
                'id' => 6,
                'code' => 'ST-0302',
                'name' => 'Линекс Форте',
                'manufacturer' => 'Sandoz',
                'form' => 'капсулы',
                'dosage_mg' => 250,
                'price' => 4150.00,
                'by_prescription' => false,
            ],
            [
                'id' => 7,
                'code' => 'BC-0401',
                'name' => 'Нимесил',
                'manufacturer' => 'Berlin-Chemie',
                'form' => 'гранулы',
                'dosage_mg' => 100,
                'price' => 2790.00,
                'by_prescription' => true,
            ],
        ];
    }

    public function index(Request $request)
    {
        $medicines = collect($this->medicines());
        $search = $request->query('q');

        if ($search) {
            $medicines = $medicines->filter(
                fn ($m) => mb_stripos($m['name'], $search) !== false
            );
        }

        $sort = $request->query('sort', 'name');
        if (in_array($sort, ['name', 'dosage_mg', 'price'])) {
            $medicines = $medicines->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Каталог препаратов',
            'medicines' => $medicines,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(int $id)
    {
        $medicine = collect($this->medicines())->firstWhere('id', $id);
        abort_if(! $medicine, 404);

        return view('catalog.show', [
            'title' => $medicine['name'],
            'medicine' => $medicine,
        ]);
    }

    public function byCode(string $code)
    {
        $medicine = collect($this->medicines())->firstWhere('code', $code);
        abort_if(! $medicine, 404);

        return view('catalog.show', [
            'title' => $medicine['name'],
            'medicine' => $medicine,
        ]);
    }

    public function byManufacturer(?string $manufacturer = null)
    {
        $medicines = collect($this->medicines());

        if (! $manufacturer) {
            $manufacturers = $medicines->pluck('manufacturer')->unique()->values();

            return view('catalog.manufacturers', [
                'title' => 'Производители',
                'manufacturers' => $manufacturers,
            ]);
        }

        $medicines = $medicines->where('manufacturer', $manufacturer);

        return view('catalog.index', [
            'title' => "Препараты: {$manufacturer}",
            'medicines' => $medicines,
            'search' => null,
            'sort' => 'name',
        ]);
    }

    public function stats()
    {
        $medicines = collect($this->medicines());

        return view('catalog.stats', [
            'title' => 'Статистика каталога',
            'count' => $medicines->count(),
            'avgPrice' => $medicines->avg('price'),
            'minPrice' => $medicines->min('price'),
            'maxPrice' => $medicines->max('price'),
        ]);
    }
}