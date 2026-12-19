<?php

namespace App\Http\Controllers;

use App\Http\Requests\MedicineRequest;
use App\Models\Manufacturer;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::with('manufacturer');

        if ($search = $request->query('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $query->latest();

        return view('medicines.index', [
            'title' => 'Препараты (БД)',
            'medicines' => $query->paginate(5)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('medicines.form', [
            'title' => 'Новый препарат',
            'medicine' => new Medicine(),
            'manufacturers' => Manufacturer::orderBy('name')->get(),
        ]);
    }

    public function store(MedicineRequest $request)
    {
        $medicine = Medicine::create($request->validated());

        return redirect()
            ->route('medicines.index')
            ->with('status', "Добавлено: {$medicine->name} (id {$medicine->id})");
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.form', [
            'title' => 'Редактирование препарата',
            'medicine' => $medicine,
            'manufacturers' => Manufacturer::orderBy('name')->get(),
        ]);
    }

    public function update(MedicineRequest $request, Medicine $medicine)
    {
        $medicine->update($request->validated());

        return redirect()
            ->route('medicines.index')
            ->with('status', 'Изменения сохранены.');
    }

    public function destroy(Medicine $medicine)
{
    $medicine->delete();

    return redirect()
        ->route('medicines.index')
        ->with('status', "Удалено: {$medicine->name}");
}
}