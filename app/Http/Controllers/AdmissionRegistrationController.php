<?php

namespace App\Http\Controllers;

use App\Models\AdmissionRegistration as Reg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class AdmissionRegistrationController extends Controller
{
    // Public: /online-registration
    public function create()
    {
        return view('pages.admission.online-registration');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'session'           => ['required', Rule::in(Reg::SESSIONS)],
            'class'             => ['required', Rule::in(Reg::CLASSES)],
            'student_name'      => 'required|string|max:255',
            'dob'               => 'required|date|before:today',
            'gender'            => ['required', Rule::in(Reg::GENDERS)],
            'blood_group'       => ['nullable', Rule::in(Reg::BLOOD_GROUPS)],
            'aadhaar'           => 'nullable|digits:12',
            'previous_school'   => 'nullable|string|max:255',
            'previous_class'    => 'nullable|string|max:30',
            'photo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'father_name'       => 'required|string|max:255',
            'father_occupation' => 'nullable|string|max:255',
            'father_mobile'     => ['required', 'regex:/^[6-9]\d{9}$/'],
            'mother_name'       => 'required|string|max:255',
            'mother_occupation' => 'nullable|string|max:255',
            'mother_mobile'     => ['nullable', 'regex:/^[6-9]\d{9}$/'],
            'email'             => 'nullable|email|max:255',
            'address'           => 'required|string|max:1000',
            'city'              => 'required|string|max:100',
            'pincode'           => 'nullable|digits:6',
            'agree'             => 'accepted',
        ], [
            'father_mobile.regex' => "Please enter a valid 10-digit mobile number for the father.",
            'mother_mobile.regex' => "Please enter a valid 10-digit mobile number for the mother.",
            'aadhaar.digits'      => 'Aadhaar number must be 12 digits.',
            'dob.before'          => 'Date of birth must be in the past.',
            'agree.accepted'      => 'Please confirm that the information given is correct.',
        ]);

        unset($data['agree'], $data['photo']);

        if ($file = $request->file('photo')) {
            $dir = public_path('uploads/registrations');
            File::ensureDirectoryExists($dir);
            $name = time() . '_' . bin2hex(random_bytes(4)) . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $name);
            $data['photo'] = 'uploads/registrations/' . $name;
        }

        $reg = Reg::create($data + ['status' => 'New']);
        $reg->update(['registration_no' => 'SCSPC-' . substr($reg->session, 0, 4) . '-' . str_pad($reg->id, 4, '0', STR_PAD_LEFT)]);

        return redirect()->route('online-registration')
            ->with('registration_no', $reg->registration_no)
            ->with('registration_name', $reg->student_name);
    }

    // Admin
    public function index(Request $request)
    {
        $status = $request->query('status');
        $registrations = Reg::when(in_array($status, Reg::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()->get();
        $counts = Reg::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');

        return view('admin.registrations.index', compact('registrations', 'counts', 'status'));
    }

    public function show($id)
    {
        $r = Reg::findOrFail($id);
        return view('admin.registrations.show', compact('r'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'status'     => ['required', Rule::in(Reg::STATUSES)],
            'admin_note' => 'nullable|string|max:2000',
        ]);
        Reg::findOrFail($id)->update($data);

        return redirect()->back()->with('success', 'Registration updated.');
    }

    public function destroy($id)
    {
        $r = Reg::findOrFail($id);
        if ($r->photo && File::exists(public_path($r->photo))) {
            File::delete(public_path($r->photo));
        }
        $r->delete();

        return redirect()->route('admin.registrations.index')->with('success', 'Registration deleted.');
    }
}
