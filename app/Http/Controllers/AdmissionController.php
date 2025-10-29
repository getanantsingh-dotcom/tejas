<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admission;
use App\Models\Course;
use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

// ✅ Fees Module models
use App\Models\StudentFee;
use App\Models\FeeInstallment;
use App\Models\FeeMaster;

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::latest()->with('course')->get();
        return view('admission.dashboard', compact('admissions'));
    }

    public function create()
    {
        $courses = Course::all();
        $states  = $this->getIndianStates();
        return view('admission.create', compact('courses', 'states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'contact' => 'required|string|max:15',
            'aadhar_no' => 'required|string|unique:admissions,aadhar_no',
            'email' => 'required|email|unique:admissions,email',
            'qualification' => 'required|string|max:255',
            'passing_year' => 'nullable|digits:4',
            'address' => 'required|string',
            'locality' => 'nullable|string',
            'district' => 'nullable|string',
            'state' => 'required|string',
            'pincode' => 'required|string|max:10',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'thumb' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $request->file('photo')?->store('admissions/photos', 'public');
        $signPath  = $request->file('signature')?->store('admissions/signatures', 'public');
        $thumbPath = $request->file('thumb')?->store('admissions/thumbs', 'public');

        $course = Course::findOrFail($request->course_id);

        $admission = Admission::create([
            'course_id' => $course->id,
            'course_duration' => $course->duration,
            'student_name' => $request->student_name,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'contact' => $request->contact,
            'aadhar_no' => $request->aadhar_no,
            'apaar_id' => $request->apaar_id,
            'email' => $request->email,
            'qualification' => $request->qualification,
            'passing_year' => $request->passing_year,
            'address' => $request->address,
            'locality' => $request->locality,
            'district' => $request->district,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'photo' => $photoPath,
            'signature' => $signPath,
            'thumb' => $thumbPath,
            'status' => 'pending',
        ]);

        $admission->form_number = "TIT-" . str_pad($admission->id, 5, '0', STR_PAD_LEFT);
        $admission->save();

        // ✅ Auto create StudentFee + Installments if fee structure exists
        $feeMaster = FeeMaster::where('course_id', $admission->course_id)->first();
        if ($feeMaster) {
            $studentFee = StudentFee::firstOrCreate(
                ['admission_id' => $admission->id],
                [
                    'course_id' => $admission->course_id,
                    'total_fee' => $feeMaster->total_fee,
                    'discount'  => $feeMaster->discount ?? 0,
                    'paid_fee'  => 0,
                    'due_fee'   => $feeMaster->total_fee,
                    'remarks'   => $feeMaster->remarks,
                ]
            );

            if ($studentFee->installments()->count() == 0) {
                $installmentCount = $feeMaster->installment_type === 'monthly' ? 3
                                  : ($feeMaster->installment_type === 'quarterly' ? 4 : 1);

                $installmentAmount = $studentFee->total_fee / $installmentCount;

                for ($i = 1; $i <= $installmentCount; $i++) {
                    FeeInstallment::create([
                        'student_fee_id'     => $studentFee->id,
                        'installment_no'     => $i,
                        'installment_amount' => $installmentAmount,
                        'due_date'           => now()->addMonths($i),
                        'status'             => 'pending',
                    ]);
                }
            }
        }

        return redirect()->route('admission.view', $admission->id);
    }

    public function preview($id)
    {
        $admission = Admission::with('course')->findOrFail($id);
        return view('admission.view', compact('admission'));
    }

    public function confirm($id)
    {
        $admission = Admission::findOrFail($id);

        if (!$admission->form_number) {
            $admission->form_number = "ADM-" . str_pad($admission->id, 5, '0', STR_PAD_LEFT);
            $admission->save();
        }

        return view('admission.confirm', compact('admission'));
    }

    public function admin_Preview($id)
    {
        $admission = Admission::with('course', 'user')->findOrFail($id);

        $additionalData = [
            'reviewed_by'   => auth()->user()->name,
            'notes'         => 'Temporary extra info',
            'login_email'   => $admission->user?->email ?? null,
            'login_password'=> session('additionalData.login_password') ?? null,
        ];

        return view('admission.admin.adm', compact('admission', 'additionalData'));
    }

    public function edit($id)
    {
        $admission = Admission::findOrFail($id);
        $courses = Course::all();
        $states  = $this->getIndianStates();

        return view('admission.admin.edit', compact('admission', 'courses', 'states'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'contact' => 'required|string|max:15',
            'aadhar_no' => "required|string|unique:admissions,aadhar_no,{$id}",
            'qualification' => 'required|string|max:255',
            'passing_year' => 'nullable|digits:4',
            'address' => 'required|string',
            'locality' => 'nullable|string',
            'district' => 'nullable|string',
            'state' => 'required|string',
            'pincode' => 'required|string|max:10',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'thumb' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $admission = Admission::findOrFail($id);

        $photoPath = $request->file('photo') ? $request->file('photo')->store('admissions/photos', 'public') : $admission->photo;
        $signPath  = $request->file('signature') ? $request->file('signature')->store('admissions/signatures', 'public') : $admission->signature;
        $thumbPath = $request->file('thumb') ? $request->file('thumb')->store('admissions/thumbs', 'public') : $admission->thumb;

        $course = Course::findOrFail($request->course_id);

        $admission->update([
            'course_id' => $course->id,
            'course_duration' => $course->duration,
            'student_name' => $request->student_name,
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'dob' => $request->dob,
            'gender' => $request->gender,
            'contact' => $request->contact,
            'aadhar_no' => $request->aadhar_no,
            'apaar_id' => $request->apaar_id,
            'qualification' => $request->qualification,
            'passing_year' => $request->passing_year,
            'address' => $request->address,
            'locality' => $request->locality,
            'district' => $request->district,
            'state' => $request->state,
            'pincode' => $request->pincode,
            'photo' => $photoPath,
            'signature' => $signPath,
            'thumb' => $thumbPath,
        ]);

        return redirect()->route('admin.admission.index')->with('success', 'Admission updated successfully.');
    }

    public function downloadPdf($id)
    {
        $admission = Admission::with('course')->findOrFail($id);
        $formNumber = $admission->form_number ?? "ADM-" . str_pad($admission->id, 5, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('admission.pdf', compact('admission', 'formNumber'));
        return $pdf->download("Admission_{$formNumber}.pdf");
    }

    private function getIndianStates()
    {
        return [
            'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa',
            'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala',
            'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland',
            'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura',
            'Uttar Pradesh', 'Uttarakhand', 'West Bengal', 'Delhi', 'Jammu & Kashmir', 'Ladakh'
        ];
    }

    // ✅ SUBMIT FORM BY ADMIN — auto user + enrollment
    public function submit($id)
    {
        $admission = Admission::findOrFail($id);

        if ($admission->status === 'success') {
            return back()->with('info', 'Already submitted.');
        }

        $password_plain = Str::random(8);

        // ✅ 1. Create user
        $user = User::create([
            'name' => $admission->student_name,
            'email' => $admission->email,
            'password' => bcrypt($password_plain),
            'role' => 'student',
            'course_id' => $admission->course_id,
        ]);

        // ✅ 2. Update admission
        $admission->user_id = $user->id;
        $admission->status = 'success';
        $admission->save();

        // ✅ 3. Auto create enrollment
        Enrollment::updateOrCreate(
            [
                'student_id' => $user->id,
                'course_id'  => $admission->course_id,
            ],
            [
                'enrolled_at' => now(),
            ]
        );

        // ✅ 4. Redirect with data
        return redirect()->route('admin.admission.admin.adm', $admission->id)
                         ->with('additionalData', [
                             'login_email'    => $admission->email,
                             'login_password' => $password_plain,
                             'reviewed_by'    => auth()->user()->name,
                             'notes'          => 'Temporary extra info',
                         ])
                         ->with('success', 'Student registered and enrolled successfully.');
    }

    public function destroy($id)
    {
        $admission = Admission::findOrFail($id);

        if ($admission->user_id) {
            $user = User::find($admission->user_id);
            if ($user && $user->role === 'student') {
                $user->delete();
            }
        }

        $admission->delete();

        return redirect()->route('admin.admission.index')->with('success', 'Admission and linked student deleted successfully.');
    }
}
