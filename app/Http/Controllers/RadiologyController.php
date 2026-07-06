<?php

namespace App\Http\Controllers;

use App\DTOs\RadiologyDTO;
use App\Enums\RadiologyStatus;
use App\Enums\RadiologyType;
use App\Http\Requests\StoreRadiologyRequest;
use App\Http\Requests\UpdateRadiologyRequest;
use App\Models\Patient;
use App\Models\Radiology;
use App\Models\RadiologyFile;
use App\Services\RadiologyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class RadiologyController extends Controller
{
    public function __construct(
        protected RadiologyService $radiologyService,
    ) {}

    public function globalIndex(Request $request)
    {
        $searchTerm = $request->query('search');
        $statusFilter = $request->query('status');
        $typeFilter = $request->query('type');

        $query = Radiology::with(['patient', 'files'])
            ->where('doctor_id', auth()->id())
            ->latest('radiology_date');

        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('body_part', 'like', "%{$searchTerm}%")
                    ->orWhereHas('patient', function ($pq) use ($searchTerm) {
                        $pq->where('name', 'like', "%{$searchTerm}%");
                    });
            });
        }

        if ($typeFilter) {
            $query->where('type', $typeFilter);
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        $radiologies = $query->paginate(15);
        $types = RadiologyType::cases();
        $statuses = RadiologyStatus::cases();

        if ($request->ajax()) {
            return view('radiologies.partials.table', compact('radiologies', 'searchTerm', 'statusFilter', 'typeFilter'))->render();
        }

        return view('radiologies.global_index', compact('radiologies', 'types', 'statuses', 'searchTerm', 'statusFilter', 'typeFilter'));
    }

    public function index(Patient $patient)
    {
        Gate::authorize('view', $patient);

        $radiologies = $patient->radiologies()
            ->with('files')
            ->latest('radiology_date')
            ->paginate(15);

        $types = RadiologyType::cases();
        $statuses = RadiologyStatus::cases();

        return view('radiologies.index', compact('patient', 'radiologies', 'types', 'statuses'));
    }

    public function create(Patient $patient)
    {
        Gate::authorize('update', $patient);

        $types = RadiologyType::cases();
        $statuses = RadiologyStatus::cases();
        $appointments = $patient->appointments()
            ->latest('appointment_date')
            ->take(20)
            ->get();

        return view('radiologies.create', compact('patient', 'types', 'statuses', 'appointments'));
    }

    public function store(StoreRadiologyRequest $request, Patient $patient)
    {
        Gate::authorize('update', $patient);

        $data = $request->validated();
        $data['patient_id'] = $patient->id;
        $data['doctor_id'] = auth()->id();
        $data['branch_id'] = session('active_branch_id');

        $dto = RadiologyDTO::fromArray($data);
        $this->radiologyService->createRadiology($dto);

        return redirect()
            ->route('radiologies.index', $patient)
            ->with('success', 'تم إضافة الأشعة بنجاح.');
    }

    public function show(Radiology $radiology)
    {
        Gate::authorize('view', $radiology);

        $radiology->load(['files', 'patient', 'appointment']);

        return view('radiologies.show', compact('radiology'));
    }

    public function edit(Radiology $radiology)
    {
        Gate::authorize('update', $radiology);

        $radiology->load(['files', 'patient']);
        $types = RadiologyType::cases();
        $statuses = RadiologyStatus::cases();
        $appointments = $radiology->patient->appointments()
            ->latest('appointment_date')
            ->take(20)
            ->get();

        return view('radiologies.edit', compact('radiology', 'types', 'statuses', 'appointments'));
    }

    public function update(UpdateRadiologyRequest $request, Radiology $radiology)
    {
        Gate::authorize('update', $radiology);

        $data = $request->validated();
        $data['patient_id'] = $radiology->patient_id;
        $data['doctor_id'] = $radiology->doctor_id;
        $data['files'] = $request->file('new_files', []);

        $dto = RadiologyDTO::fromArray($data);
        $this->radiologyService->updateRadiology($radiology, $dto);

        return redirect()
            ->route('radiologies.show', $radiology)
            ->with('success', 'تم تحديث بيانات الأشعة بنجاح.');
    }

    public function destroy(Radiology $radiology)
    {
        Gate::authorize('delete', $radiology);

        $patientId = $radiology->patient_id;
        $patient = $radiology->patient;
        $this->radiologyService->deleteRadiology($radiology);

        return redirect()
            ->route('radiologies.index', $patient)
            ->with('success', 'تم حذف الأشعة بنجاح.');
    }

    public function download(RadiologyFile $radiologyFile)
    {
        $radiology = $radiologyFile->radiology;
        Gate::authorize('view', $radiology);

        if (! $radiologyFile->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود.');
        }

        return Storage::disk('local')->download(
            $radiologyFile->file_path,
            $radiologyFile->original_name
        );
    }

    public function viewFile(RadiologyFile $radiologyFile)
    {
        $radiology = $radiologyFile->radiology;
        Gate::authorize('view', $radiology);

        if (! $radiologyFile->existsOnDisk()) {
            return back()->with('error', 'الملف غير موجود.');
        }

        return Storage::disk('local')->response(
            $radiologyFile->file_path,
            $radiologyFile->original_name,
            [
                'Content-Disposition' => 'inline; filename="'.$radiologyFile->original_name.'"',
            ]
        );
    }

    public function deleteFile(RadiologyFile $radiologyFile)
    {
        $radiology = $radiologyFile->radiology;
        Gate::authorize('update', $radiology);

        $this->radiologyService->deleteFile($radiologyFile);

        return back()->with('success', 'تم حذف الملف بنجاح.');
    }
}
