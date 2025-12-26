<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\CreateConsultationRequest;
use App\Http\Requests\AdminPanel\UpdateConsultationRequest;
use App\Models\Category;
use App\Models\CategoryConsultation;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view consultations')->only('index');
        $this->middleware('permission:create consultations')->only('create', 'store');
        $this->middleware('permission:update consultations')->only('edit', 'update');
        $this->middleware('permission:delete consultations')->only('destroy');
    }


    public function index()
    {
        $consultations = Consultation::all();
        return view('AdminPanel.consultations.index', get_defined_vars());
    }

    public function create()
    {

        $categoryConsultation = CategoryConsultation::all();
        return view('AdminPanel.consultations.create', get_defined_vars());
    }

    public function store(CreateConsultationRequest $request)
    {
        $consultation = Consultation::create($request->validated());

        if ($request->has('dates')) {
            foreach ($request->dates as $index => $date) {
                $consultationDate = $consultation->dates()->create([
                    'date' => $date,
                ]);

                // Create time entries for this date
                if (!empty($request->times[$index])) {
                    foreach ($request->times[$index] as $time) {
                        $consultationDate->timeSlots()->create([
                            'time' => $time,
                            'is_available' => true,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('consultations.index')->with('success', __('lang.created'));
    }
    public function edit(Consultation $consultation)
    {
        $consultation->load('dates.timeSlots');
        $categoryConsultation = CategoryConsultation::all();

        return view('AdminPanel.consultations.edit', compact('consultation', 'categoryConsultation'));
    }



    public function update(UpdateConsultationRequest $request, Consultation $consultation)
{
    $consultation->update($request->validated());

    if ($request->has('dates')) {
        foreach ($request->dates as $index => $date) {
            if (isset($request->date_ids[$index])) {
                // Update existing date
                $consultationDate = $consultation->dates()->find($request->date_ids[$index]);
                if ($consultationDate) {
                    $consultationDate->update(['date' => $date]);
                }
            } else {
                // Create new date entry
                $consultationDate = $consultation->dates()->create([
                    'date' => $date,
                ]);
            }

            if (!empty($request->times[$index])) {
                foreach ($request->times[$index] as $timeIndex => $time) {
                    if (isset($request->time_ids[$index][$timeIndex])) {
                        // Update existing time slot
                        $timeSlot = $consultationDate->timeSlots()->find($request->time_ids[$index][$timeIndex]);
                        if ($timeSlot) {
                            $timeSlot->update(['time' => $time]);
                        }
                    } else {
                        // Create new time slot
                        $consultationDate->timeSlots()->create([
                            'time' => $time,
                            'is_available' => true,
                        ]);
                    }
                }
            }
        }
    }

    return redirect()->route('consultations.index')->with('success', __('lang.updated'));
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultation $consultation)
    {
        $consultation->delete();
        return redirect()->route('consultations.index')->with('success', __('lang.deleted'));
    }
}
