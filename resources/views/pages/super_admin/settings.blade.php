@extends('layouts.master')
@section('page_title', 'School Settings & India Localization')
@section('content')

    <div class="card shadow-sm">
        <div class="card-header bg-white header-elements-inline border-bottom">
            <h5 class="card-title font-weight-bold mb-0 text-dark">
                <i class="icon-gear mr-2 text-primary"></i> School Settings &amp; Configuration
            </h5>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger alert-styled-left alert-dismissible mb-4">
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    <span class="font-weight-semibold">Please correct the following errors:</span>
                    <ul class="mb-0 mt-1 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form enctype="multipart/form-data" method="post" action="{{ route('settings.update') }}">
                @csrf @method('PUT')

                <div class="row">
                    {{-- Left Column: School Identity & Address --}}
                    <div class="col-lg-6 pr-lg-4 border-right-md">
                        <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                            <i class="icon-office text-primary mr-2 font-size-lg"></i>
                            <h6 class="font-weight-bold mb-0 text-uppercase text-muted font-size-sm">School Identity &amp; Contact</h6>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">School Name <span class="text-danger">*</span></label>
                            <div class="col-lg-8">
                                <input name="system_name" value="{{ old('system_name', $s['system_name'] ?? 'Bagde School Manager') }}" required type="text" class="form-control" placeholder="e.g. Delhi Public School">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">School Acronym / Code</label>
                            <div class="col-lg-8">
                                <input name="system_title" value="{{ old('system_title', $s['system_title'] ?? 'BSM') }}" type="text" class="form-control" placeholder="e.g. DPS-01">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Contact Phone</label>
                            <div class="col-lg-8">
                                <input name="phone" value="{{ old('phone', $s['phone'] ?? '') }}" type="text" class="form-control" placeholder="+91 98765 43210">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Official Email</label>
                            <div class="col-lg-8">
                                <input name="system_email" value="{{ old('system_email', $s['system_email'] ?? '') }}" type="email" class="form-control" placeholder="admin@school.in">
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-3 mt-4 pb-2 border-bottom">
                            <i class="icon-location4 text-danger mr-2 font-size-lg"></i>
                            <h6 class="font-weight-bold mb-0 text-uppercase text-muted font-size-sm">India Address &amp; Geography</h6>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Street Address <span class="text-danger">*</span></label>
                            <div class="col-lg-8">
                                <textarea required name="address" rows="2" class="form-control" placeholder="Premises, Street, Area">{{ old('address', $s['address'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">State</label>
                            <div class="col-lg-8">
                                <input name="state" value="{{ old('state', $s['state'] ?? 'Madhya Pradesh') }}" type="text" class="form-control" placeholder="e.g. Madhya Pradesh, Maharashtra">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">District</label>
                            <div class="col-lg-8">
                                <input name="district" value="{{ old('district', $s['district'] ?? 'Bhopal') }}" type="text" class="form-control" placeholder="e.g. Bhopal, Indore">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">PIN Code</label>
                            <div class="col-lg-8">
                                <input name="pincode" value="{{ old('pincode', $s['pincode'] ?? '462001') }}" type="text" maxlength="10" class="form-control" placeholder="6-digit Indian PIN code">
                            </div>
                        </div>

                    </div>

                    {{-- Right Column: Academic & India Localization --}}
                    <div class="col-lg-6 pl-lg-4">
                        <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                            <i class="icon-calendar52 text-success mr-2 font-size-lg"></i>
                            <h6 class="font-weight-bold mb-0 text-uppercase text-muted font-size-sm">Academic &amp; Board Configuration</h6>
                        </div>

                        <div class="form-group row">
                            <label for="current_session" class="col-lg-4 col-form-label font-weight-semibold">Academic Session <span class="text-danger">*</span></label>
                            <div class="col-lg-8">
                                <select required name="current_session" id="current_session" class="form-control">
                                    @if(isset($academic_sessions) && $academic_sessions->count() > 0)
                                        @foreach($academic_sessions as $as)
                                            <option value="{{ $as->name }}" {{ ($s['current_session'] == $as->name) ? 'selected' : '' }}>
                                                {{ $as->name }} {{ $as->is_current ? '(Current Active)' : '' }}
                                            </option>
                                        @endforeach
                                    @else
                                        @for($y = date('Y', strtotime('-2 years')); $y <= date('Y', strtotime('+2 years')); $y++)
                                            @php $sess = $y . '-' . ($y + 1); @endphp
                                            <option value="{{ $sess }}" {{ ($s['current_session'] == $sess) ? 'selected' : '' }}>{{ $sess }}</option>
                                        @endfor
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Affiliated Board</label>
                            <div class="col-lg-8">
                                <select name="affiliated_board" class="form-control">
                                    <option value="CBSE" {{ ($s['affiliated_board'] ?? '') == 'CBSE' ? 'selected' : '' }}>CBSE (Central Board of Secondary Education)</option>
                                    <option value="ICSE" {{ ($s['affiliated_board'] ?? '') == 'ICSE' ? 'selected' : '' }}>CISCE / ICSE / ISC</option>
                                    <option value="State Board" {{ ($s['affiliated_board'] ?? '') == 'State Board' ? 'selected' : '' }}>State Board</option>
                                    <option value="IB" {{ ($s['affiliated_board'] ?? '') == 'IB' ? 'selected' : '' }}>International Baccalaureate (IB)</option>
                                    <option value="Cambridge" {{ ($s['affiliated_board'] ?? '') == 'Cambridge' ? 'selected' : '' }}>Cambridge Assessment (CAIE)</option>
                                    <option value="Other" {{ ($s['affiliated_board'] ?? '') == 'Other' ? 'selected' : '' }}>Other Recognized Board</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Working Days</label>
                            <div class="col-lg-8">
                                <input name="school_working_days" value="{{ old('school_working_days', $s['school_working_days'] ?? 'Monday - Saturday') }}" type="text" class="form-control" placeholder="e.g. Monday - Saturday">
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-3 mt-4 pb-2 border-bottom">
                            <i class="icon-earth text-indigo mr-2 font-size-lg"></i>
                            <h6 class="font-weight-bold mb-0 text-uppercase text-muted font-size-sm">Localization &amp; Currency</h6>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Default Timezone</label>
                            <div class="col-lg-8">
                                <input name="timezone" readonly value="{{ $s['timezone'] ?? 'Asia/Kolkata' }}" type="text" class="form-control bg-light" placeholder="Asia/Kolkata">
                                <small class="text-muted">Standard Indian Time (IST, UTC+05:30)</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Currency &amp; Symbol</label>
                            <div class="col-lg-4">
                                <input name="currency" readonly value="{{ $s['currency'] ?? 'INR' }}" type="text" class="form-control bg-light">
                            </div>
                            <div class="col-lg-4">
                                <input name="currency_symbol" readonly value="{{ $s['currency_symbol'] ?? '₹' }}" type="text" class="form-control bg-light">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Date Format</label>
                            <div class="col-lg-8">
                                <input name="date_format" readonly value="{{ $s['date_format'] ?? 'DD-MM-YYYY' }}" type="text" class="form-control bg-light">
                                <small class="text-muted">Standard Indian Date Display (DD-MM-YYYY)</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-4 col-form-label font-weight-semibold">Language Preference</label>
                            <div class="col-lg-8">
                                <select name="language" class="form-control">
                                    <option value="en" {{ ($s['language'] ?? 'en') == 'en' ? 'selected' : '' }}>English (Default)</option>
                                    <option value="hi" {{ ($s['language'] ?? '') == 'hi' ? 'selected' : '' }}>Hindi (हिंदी - Ready)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="lock_exam" class="col-lg-4 col-form-label font-weight-semibold">Lock Examination</label>
                            <div class="col-lg-8">
                                <select class="form-control" name="lock_exam" id="lock_exam">
                                    <option {{ ($s['lock_exam'] ?? 0) == 1 ? 'selected' : '' }} value="1">Yes (Lock Marks Entry)</option>
                                    <option {{ ($s['lock_exam'] ?? 0) == 0 ? 'selected' : '' }} value="0">No (Open for Grading)</option>
                                </select>
                            </div>
                        </div>

                        {{-- Logo Preview and Upload --}}
                        <div class="form-group row mt-4">
                            <label class="col-lg-4 col-form-label font-weight-semibold">School Logo</label>
                            <div class="col-lg-8">
                                <div class="mb-2 p-2 bg-light border rounded text-center" style="max-width: 180px;">
                                    <img src="{{ !empty($s['logo']) ? $s['logo'] : asset('images/bagde_public_school_logo_round.png') }}" alt="School Logo" class="img-fluid" style="max-height: 80px;">
                                </div>
                                <input name="logo" accept="image/*" type="file" class="form-control-file">
                                <small class="text-muted">PNG, JPG, or WEBP up to 2MB.</small>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer bg-white border-top text-right mt-4 px-0">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2">
                        <i class="icon-checkmark4 mr-2"></i> Save School Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
