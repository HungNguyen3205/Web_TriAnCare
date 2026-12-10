<?php

namespace App\Modules\Clinical\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Modules\Clinical\Models\DoctorProfile;
use App\Modules\Clinical\Services\AvailabilityService;
use App\Modules\Clinical\Services\FeatureFlags;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorDirectoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'specialty' => ['nullable', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:80'],
            'mode' => ['nullable', 'in:video,clinic,home'],
        ]);
        $homeCare = FeatureFlags::enabled('home_care');
        $modes = $homeCare ? ['video', 'clinic', 'home'] : ['video', 'clinic'];

        $base = DoctorProfile::where('verification_status', 'verified');
        $doctors = (clone $base)
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w->where('display_name', 'like', "%{$term}%")->orWhere('specialty', 'like', "%{$term}%")->orWhere('bio', 'like', "%{$term}%")))
            ->when($filters['specialty'] ?? null, fn ($q, $v) => $q->where('specialty', $v))
            ->when($filters['area'] ?? null, fn ($q, $v) => $q->where('service_area', $v))
            ->when($filters['mode'] ?? null, fn ($q, $mode) => $q->whereHas('services', fn ($s) => $s->where('active', true)->where('mode', $mode)))
            ->with(['clinic:id,name,area', 'services' => fn ($s) => $s->where('active', true)->whereIn('mode', $modes)->orderBy('price_vnd')])
            ->withMin(['slots as next_slot_at' => fn ($s) => $s->where('status', 'open')->where('starts_at', '>', now()->addMinutes(30))], 'starts_at')
            ->orderBy('display_name')
            ->paginate(12)->withQueryString();

        return view('app.doctors.index', [
            'doctors' => $doctors,
            'filters' => $filters,
            'specialties' => (clone $base)->distinct()->orderBy('specialty')->pluck('specialty'),
            'areas' => (clone $base)->whereNotNull('service_area')->distinct()->orderBy('service_area')->pluck('service_area'),
            'homeCare' => $homeCare,
        ]);
    }

    public function show(Request $request, DoctorProfile $doctor, AvailabilityService $availability): View
    {
        abort_unless($doctor->isVerified(), 404);
        $homeCare = FeatureFlags::enabled('home_care');

        $services = $doctor->services()->where('active', true)
            ->when(! $homeCare, fn ($q) => $q->where('mode', '!=', 'home'))->orderBy('price_vnd')->get();
        $selected = $services->firstWhere('id', (int) $request->query('service')) ?? $services->first();

        return view('app.doctors.show', [
            'doctor' => $doctor->load('clinic', 'organization:id,name'),
            'services' => $services,
            'selected' => $selected,
            'slotsByDay' => $selected ? $availability->openSlotsByDay($doctor, 14, $selected->duration_minutes) : collect(),
            'canBook' => current_profile() && can_profile('appointments.manage'),
        ]);
    }
}
