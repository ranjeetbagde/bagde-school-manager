<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingUpdate;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Repositories\MyClassRepo;
use App\Repositories\SettingRepo;

class SettingController extends Controller
{
    protected $setting, $my_class;

    public function __construct(SettingRepo $setting, MyClassRepo $my_class)
    {
        $this->setting = $setting;
        $this->my_class = $my_class;
        $this->middleware('super_admin');
    }

    public function index()
    {
        $s = $this->setting->all();
        $d['class_types'] = $this->my_class->getTypes();
        $d['s'] = $s->flatMap(function($s){
            return [$s->type => $s->description];
        });

        // India-first default fallbacks
        $defaults = [
            'system_name' => 'Bagde Public School',
            'system_title' => 'BPS',
            'current_session' => '2026-2027',
            'timezone' => 'Asia/Kolkata',
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'date_format' => 'DD-MM-YYYY',
            'language' => 'en',
            'country' => 'India',
            'state' => 'Madhya Pradesh',
            'district' => 'Balaghat',
            'pincode' => '481331',
            'affiliated_board' => 'CBSE',
            'school_working_days' => 'Monday - Saturday',
            'address' => 'Waraseoni, Dist. Balaghat, Madhya Pradesh, India',
            'phone' => '+91 98765 43210',
            'system_email' => 'demo@bagdeenterprises.in',
            'lock_exam' => 0,
            'logo' => asset('images/bagde_public_school_logo_round.png'),
        ];

        foreach ($defaults as $k => $v) {
            if (!isset($d['s'][$k])) {
                $d['s'][$k] = $v;
            }
        }

        $d['academic_sessions'] = AcademicSession::orderBy('start_date', 'desc')->get();

        return view('pages.super_admin.settings', $d);
    }

    public function update(SettingUpdate $req)
    {
        $oldSettings = $this->setting->all()->pluck('description', 'type')->toArray();
        $sets = $req->except('_token', '_method', 'logo');
        $sets['lock_exam'] = isset($sets['lock_exam']) && $sets['lock_exam'] == 1 ? 1 : 0;

        foreach ($sets as $key => $val) {
            $this->setting->update($key, $val);
        }

        // Sync with AcademicSession model if session changed
        if (isset($sets['current_session'])) {
            $session = AcademicSession::where('name', $sets['current_session'])->first();
            if ($session && !$session->is_current) {
                $session->makeCurrent();
            }
        }

        if ($req->hasFile('logo')) {
            $logo = $req->file('logo');
            $f = Qs::getFileMetaData($logo);
            $f['name'] = 'logo.' . $f['ext'];
            $f['path'] = $logo->storeAs(Qs::getPublicUploadPath(), $f['name']);
            $logo_path = asset('storage/' . $f['path']);
            $this->setting->update('logo', $logo_path);
            $sets['logo'] = $logo_path;
        }

        // Audit Log sensitive school settings change
        AuditLog::log('school_settings_updated', null, $oldSettings, $sets);

        return back()->with('flash_success', __('msg.update_ok'));
    }
}
