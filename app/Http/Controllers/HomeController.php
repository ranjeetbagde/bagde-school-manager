<?php

namespace App\Http\Controllers;

use App\Helpers\Qs;
use App\Repositories\UserRepo;

class HomeController extends Controller
{
    protected $user;

    public function __construct(UserRepo $user)
    {
        $this->user = $user;
    }

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function privacy_policy()
    {
        $data['app_name'] = config('app.name');
        $data['app_url'] = config('app.url');
        $data['contact_phone'] = Qs::getSetting('phone');
        return view('pages.other.privacy_policy', $data);
    }

    public function terms_of_use()
    {
        $data['app_name'] = config('app.name');
        $data['app_url'] = config('app.url');
        $data['contact_phone'] = Qs::getSetting('phone');
        return view('pages.other.terms_of_use', $data);
    }

    public function dashboard()
    {
        $d = [];
        $user = auth()->user();
        $d['user'] = $user;

        if (Qs::userIsTeamSA()) {
            $d['users'] = $this->user->getAll();
        }

        if (Qs::userIsParent()) {
            $d['my_children'] = Qs::findMyChildren($user->id);
        }

        if (Qs::userIsStudent()) {
            $d['student_record'] = Qs::findStudentRecord($user->id);
        }

        if (Qs::userIsTeacher()) {
            $d['teacher_subjects'] = Qs::findTeacherSubjects($user->id);
        }

        return view('pages.support_team.dashboard', $d);
    }
}
