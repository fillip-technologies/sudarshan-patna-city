<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionRegistration extends Model
{
    protected $fillable = [
        'registration_no', 'session', 'class',
        'student_name', 'dob', 'gender', 'blood_group', 'aadhaar', 'previous_school', 'previous_class', 'photo',
        'father_name', 'father_occupation', 'father_mobile', 'mother_name', 'mother_occupation', 'mother_mobile', 'email',
        'address', 'city', 'pincode',
        'status', 'admin_note',
    ];

    protected $casts = ['dob' => 'date'];

    // Choices shared by the public form, the validation and the admin pages. Edit here to change them.
    public const SESSIONS = ['2027-28', '2026-27'];
    public const CLASSES = ['Pre-Nursery', 'Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
    public const GENDERS = ['Male', 'Female', 'Other'];
    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    public const STATUSES = ['New', 'Contacted', 'Approved', 'Rejected'];

    public const STATUS_COLORS = [
        'New' => 'bg-blue-100 text-blue-700',
        'Contacted' => 'bg-yellow-100 text-yellow-800',
        'Approved' => 'bg-green-100 text-green-700',
        'Rejected' => 'bg-red-100 text-red-700',
    ];
}
