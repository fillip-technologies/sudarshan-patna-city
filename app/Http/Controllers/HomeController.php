<?php

namespace App\Http\Controllers;

use App\Models\Achiever;
use App\Models\Slider;
use App\Models\HNews;
use App\Models\SchoolEvent;
use App\Models\Gallery;
use App\Models\AlumniShow;
use App\Models\Result;
use App\Models\Publication;
use App\Models\Teacher;
use App\Models\TransferCertificate;
use Carbon\Carbon;
use App\Models\Career;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HomeController extends Controller
{
    public function homePage()
    {
        $sliders = Slider::all();
        $hnews = HNews::where('type', 'h')->get();
        $vnews = HNews::where('type', 'v')->get();
        // dd($vnews);
        $schoolevent = SchoolEvent::orderByDesc('published_on')->orderByDesc('id')->get()
            ->map(function ($event) {
                return [
                    'id' => $event->id,
                    'src' => asset($event->slider_img),
                    'title' => $event->title,
                    'date' => Carbon::parse($event->published_on)->format('F d, Y'),
                    'text' => $event->description,
                ];
            });

        // Gallery Highlights shows the first 10 photos; entries can hold one photo each, so load enough of them
        $galleries = Gallery::orderBy('created_at', 'desc')
            ->take(20)
            ->get();


        $alumni = AlumniShow::take(10)->get()->map(function ($alumnus) {
            return [
                'photo' => asset($alumnus->photo),
                'name' => $alumnus->name,
                'designation' => $alumnus->designation ?? $alumnus->stream ?? '', // fallback if needed
                'quote' => $alumnus->quote ?? '', // optional testimonial
            ];
        });


        return view('pages.home', compact('sliders', 'hnews', 'vnews', 'schoolevent', 'galleries', 'alumni'));
    }

    public function contactPage()
    {
        return view('pages.contact.contact');
    }

   public function galleryPage(Request $request)
    {
        // Use the 'category' query parameter from the filter buttons
        $category = $request->get('category', 'all');
    
        if ($category === 'all' || empty($category)) {
            $projects = Gallery::orderBy('created_at','desc')->get();
        } else {
            $projects = Gallery::where('gallery_type', $category)->orderBy('created_at','desc')->get();
        }
    
        // Get distinct gallery types for filter buttons (optional)
        $galleryTypes = Gallery::select('gallery_type')
                              ->distinct()
                              ->orderBy('gallery_type')
                              ->pluck('gallery_type')
                              ->toArray();
    
        return view('pages.gallery.gallery', compact('projects', 'category', 'galleryTypes'));
    }

    public function aboutPage()
    {
        return view('pages.about.about-school');
    }

    public function missionandvisionPage()
    {
        return view('pages.about.missionandvision');
    }

    public function directorPage()
    {
        return view('pages.about.director');
    }

    public function principalPage()
    {
        return view('pages.about.principal');
    }

    public function headmistressPage()
    {
        return view('pages.about.headmistress');
    }

    public function teamsPage()
    {
        $departments = Teacher::all()->groupBy('department');
        // dd($departments);
        return view('pages.about.teams', compact('departments'));
    }

    public function ourAcademicPrincipalsPage()
    {
        return view('pages.academics.our-academic-principals');
    }

    public function juniorPage()
    {
        return view('pages.academics.junior');
    }

    public function subJuniorPage()
    {
        return view('pages.academics.sub-junior');
    }

    public function seniorPage()
    {
        return view('pages.academics.senior');
    }

    public function alumniRegistrationPage()
    {
        return view('pages.academics.alumni-registration');
    }

    public function transferCertificatePage()
    {
        return view('pages.academics.transfer-certificate');
    }

    public function holidaysPage()
    {
        return view('pages.academics.holidays');
    }

    public function examEligibilityPage()
    {
        return view('pages.academics.exam-eligibility');
    }

    public function studentLeadershipPage()
    {
        return view('pages.academics.student-leadership');
    }

    public function academicAchieversPage()
    {
        $data_achiver = Achiever::where('type', 'academic')->get();
        return view('pages.academics.academic-achievers', compact('data_achiver'));
    }
    
    public function rtePage(){
        return view('pages.academics.rte');
    }


    public function admissionOverviewPage()
    {
        return view('pages.admission.admission-overview');
    }

    public function ourCampusPage()
    {
        return view('pages.facilities.our-campus');
    }

    public function transportationPage()
    {
        return view('pages.facilities.transportation');
    }

    public function laboratoryPage()
    {
        return view('pages.facilities.laboratory');
    }

    public function libraryPage()
    {
        return view('pages.facilities.library');
    }

    public function computerLabPage()
    {
        return view('pages.facilities.computer-lab');
    }

    public function sportsPage()
    {
        return view('pages.facilities.sports');
    }

    public function musicDancePage()
    {
        return view('pages.facilities.music-dance');
    }

    public function swimmingPoolPage()
    {
        return view('pages.facilities.swimming-pool');
    }

    public function auditoriumPage()
    {
        return view('pages.facilities.auditorium');
    }

    public function mandatoryDisclosurePage()
    {
        return view('pages.top-nav.mandatory-disclosure');
    }

    public function literatiPage()
    {
        $magazines = Publication::where('type','LITERATI')
        ->orderBy('id', 'desc')
        ->get();

         $years = Publication::where('type', 'LITERATI')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        return view('pages.top-nav.literati', compact('magazines', 'years'));
    }

    public function campusChroniclesPage()
    {
        $magazines = Publication::where('type', 'CAMPUS CHRONICLE')
            ->orderBy('id', 'desc')
            ->get();
    
        $years = Publication::where('type', 'CAMPUS CHRONICLE')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
    
        return view('pages.top-nav.campus-chronicles', compact('magazines', 'years'));
    }

   public function blissPage()
    {
        
        $magazines = Publication::where('type', 'BLISS')
            ->orderBy('id', 'desc')
            ->get();
    
        $years = Publication::where('type', 'BLISS')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
    
        return view('pages.top-nav.bliss', compact('magazines', 'years'));
    }

   public function literaTimesPage()
    {
        $magazines = Publication::where('type', 'NEWSLETTER')
            ->orderBy('id', 'desc')
            ->get();
    
        $years = Publication::where('type', 'NEWSLETTER')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');
        return view('pages.top-nav.litera-times', compact('magazines', 'years'));
    }

    public function satisfiedParentsPage()
    {
        return view('pages.others.satisfied-parents');
    }

    public function careersPage()
    {

        return view('pages.others.careers');
    }

    public function starAchieversPage()
    {
       $star = Achiever::where('type', 'star')
                ->orderBy('event_details')
                ->get()
                ->groupBy('event_details');
                // dd($star);
       
        return view('pages.curricular.star-achievers', compact('star'));
    }
    public function paschPage()
    {
        return view('pages.curricular.pasch');
    }

    public function pageResult()
    {

        $class_section = Result::all();
        return view('pages.top-nav.result', compact('class_section'));
    }

    public function iaypPage()
    {
        return view('pages.curricular.iayp');
    }

    public function clubsAndSocietiesPage()
    {
        return view('pages.curricular.clubs-and-societies');
    }

    public function houseSystemPage()
    {
        return view('pages.curricular.house-system');
    }


    public function download(Request $request)
    {
        $request->validate([
            'getdata' => 'required|string'
        ]);

        $certificate = TransferCertificate::where('admission_no', $request->getdata)
            ->orWhere('tc_no', $request->getdata)
            ->first();

        if (!$certificate) {
            return back()->with('error', 'Record not found!');
        }

        $filePath = public_path($certificate->tc_file);

        if (!File::exists($filePath)) {
            return back()->with('error', 'File not found!');
        }

        $extension = strtolower(File::extension($filePath));

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {

            $html = '
        <html>
        <head>
            <meta charset="utf-8">
            <title>Transfer Certificate</title>
            <style>
                body { font-family: DejaVu Sans, sans-serif; margin: 0; padding: 0; }
                .container { border: 3px solid #000; padding: 20px; width: 90%; margin: auto; }
                .header { text-align: center; margin-bottom: 30px; }
                .header h1 { margin: 0; font-size: 24px; }
                .info p { margin: 5px 0; font-size: 14px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>XYZ School</h1>
                    <p>Transfer Certificate</p>
                </div>
                <div class="info">
                    <p><strong>TC No:</strong> ' . $certificate->tc_no . '</p>
                    <p><strong>Admission No:</strong> ' . $certificate->admission_no . '</p>
                    <p><strong>Issue Date:</strong> ' . $certificate->created_at->format('d-m-Y') . '</p>
                    <img src="file://' . $filePath . '" style="width:100%; margin-top:10px;">
                </div>
            </div>
        </body>
        </html>
        ';

            $pdf = Pdf::loadHTML($html);
            $filename = preg_replace('/[\/\\\\]/', '_', $certificate->tc_file ?? 'certificate_' . $certificate->id . '.pdf');
            return $pdf->download($filename);
        } elseif ($extension === 'pdf') {
            return response()->download($filePath, preg_replace('/[\/\\\\]/', '_', $certificate->tc_file));
        } else {
            return back()->with('error', 'Unsupported file type!');
        }
    }


    public function search(Request $request)
    {
        $year = $request->year;
        $keyword = $request->keyword;

        $query = \App\Models\Publication::query();
        if ($year && $year !== 'all') {
            $query->where('year', $year);
        }

        if ($keyword) {
            $query->where('title', 'LIKE', "%{$keyword}%");
        }

        $magazines = $query->get();
        $html = view('pages.top-nav.magazines', compact('magazines'))->render();
        return response()->json(['html' => $html]);
    }

    public function careerstore(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
            'cover' => 'nullable|string|max:5000',   // optional on the form

        ]);

        $resume = $request->file('resume');
        $resumeName = time() . '_' . $resume->getClientOriginalName();
        $resume->move(public_path('resumes'), $resumeName);
        $resumePath = 'resumes/' . $resumeName;

        Career::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'resume' => $resumePath,
            'cover' => $request->cover ?? '',
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }


     public function get_carees(){
        $careers = Career::all();
        return view('admin.career',compact('careers'));
    }
}
