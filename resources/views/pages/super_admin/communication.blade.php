@extends('layouts.master')
@section('page_title', 'Communication Subsystem — SMS & Email')
@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-white header-elements-inline border-bottom">
        <h5 class="card-title font-weight-bold mb-0 text-dark">
            <i class="icon-bubbles4 mr-2 text-primary"></i> Communication Integration Foundation
        </h5>
        {!! Qs::getPanelOptions() !!}
    </div>

    <div class="card-body">
        @if (session('flash_success'))
            <div class="alert alert-success alert-styled-left alert-dismissible mb-4">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="font-weight-semibold">Success:</span> {{ session('flash_success') }}
            </div>
        @endif

        @if (session('flash_danger'))
            <div class="alert alert-danger alert-styled-left alert-dismissible mb-4">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="font-weight-semibold">Notice:</span> {{ session('flash_danger') }}
            </div>
        @endif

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

        {{-- Nav Tabs --}}
        <ul class="nav nav-tabs nav-tabs-highlight mb-4">
            <li class="nav-item">
                <a href="#tab-providers" class="nav-link active font-weight-bold" data-toggle="tab">
                    <i class="icon-cog3 mr-1"></i> Provider Configuration
                </a>
            </li>
            <li class="nav-item">
                <a href="#tab-templates" class="nav-link font-weight-bold" data-toggle="tab">
                    <i class="icon-file-text2 mr-1"></i> Notification Templates ({{ $templates->count() }})
                </a>
            </li>
            <li class="nav-item">
                <a href="#tab-testing" class="nav-link font-weight-bold" data-toggle="tab">
                    <i class="icon-paperplane mr-1"></i> Test Connection
                </a>
            </li>
            <li class="nav-item">
                <a href="#tab-logs" class="nav-link font-weight-bold" data-toggle="tab">
                    <i class="icon-list mr-1"></i> Delivery Audit Logs
                </a>
            </li>
        </ul>

        <div class="tab-content">
            {{-- TAB 1: PROVIDER CONFIGURATION --}}
            <div class="tab-pane fade show active" id="tab-providers">
                <form method="POST" action="{{ route('communication.settings.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        {{-- SMS Gateway Configuration --}}
                        <div class="col-lg-6 pr-lg-4 border-right-md mb-4">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <i class="icon-mobile text-primary mr-2 font-size-lg"></i>
                                <h6 class="font-weight-bold mb-0 text-uppercase text-muted font-size-sm">SMS Gateway &amp; TRAI DLT Settings</h6>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">SMS Dispatch</label>
                                <div class="col-lg-8">
                                    <select name="sms_enabled" class="form-control">
                                        <option value="1" {{ ($maskedSettings['sms_enabled'] == '1') ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ ($maskedSettings['sms_enabled'] == '0') ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">Active Provider</label>
                                <div class="col-lg-8">
                                    <select name="sms_provider" class="form-control" id="sms_provider_select">
                                        <option value="log" {{ ($maskedSettings['sms_provider'] == 'log') ? 'selected' : '' }}>Local Log Driver (Testing / Development)</option>
                                        <option value="mock" {{ ($maskedSettings['sms_provider'] == 'mock') ? 'selected' : '' }}>Mock Driver (In-Memory Automated Tests)</option>
                                        <option value="msg91" {{ ($maskedSettings['sms_provider'] == 'msg91') ? 'selected' : '' }}>MSG91 (India DLT Compliant API)</option>
                                    </select>
                                    <small class="text-muted">Live delivery is only activated when verified credentials and DLT IDs are supplied.</small>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded border mb-3">
                                <h6 class="font-weight-bold text-dark font-size-sm mb-2"><i class="icon-shield-check mr-1 text-success"></i> Indian SMS DLT Parameters (MSG91)</h6>

                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label font-weight-semibold">Sender ID (Header)</label>
                                    <div class="col-lg-8">
                                        <input name="sms_msg91_sender_id" type="text" maxlength="6" value="{{ old('sms_msg91_sender_id', $maskedSettings['sms_msg91_sender_id']) }}" class="form-control text-uppercase" placeholder="e.g. BSMSCH">
                                        <small class="text-muted">6-character alphabetical header registered on DLT portal.</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label font-weight-semibold">DLT Entity ID</label>
                                    <div class="col-lg-8">
                                        <input name="sms_msg91_entity_id" type="text" value="{{ old('sms_msg91_entity_id', $maskedSettings['sms_msg91_entity_id']) }}" class="form-control" placeholder="19-digit Principal Entity ID">
                                        <small class="text-muted">Registered Telecom Commercial Communications DLT Entity ID.</small>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-4 col-form-label font-weight-semibold">API Auth Key</label>
                                    <div class="col-lg-8">
                                        <input name="sms_msg91_auth_key" type="password" value="{{ old('sms_msg91_auth_key', $maskedSettings['sms_msg91_auth_key']) }}" class="form-control" placeholder="Leave blank to preserve existing key">
                                        @if($maskedSettings['sms_msg91_auth_key_is_set'])
                                            <span class="badge badge-success font-size-xs mt-1">Configured (Masked for Security)</span>
                                        @else
                                            <span class="badge badge-secondary font-size-xs mt-1">Not Set</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Email SMTP Configuration --}}
                        <div class="col-lg-6 pl-lg-4 mb-4">
                            <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                                <i class="icon-mail5 text-success mr-2 font-size-lg"></i>
                                <h6 class="font-weight-bold mb-0 text-uppercase text-muted font-size-sm">Email SMTP Transport Configuration</h6>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">Email Dispatch</label>
                                <div class="col-lg-8">
                                    <select name="mail_enabled" class="form-control">
                                        <option value="1" {{ ($maskedSettings['mail_enabled'] == '1') ? 'selected' : '' }}>Enabled</option>
                                        <option value="0" {{ ($maskedSettings['mail_enabled'] == '0') ? 'selected' : '' }}>Disabled</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">SMTP Host <span class="text-danger">*</span></label>
                                <div class="col-lg-8">
                                    <input name="mail_host" required type="text" value="{{ old('mail_host', $maskedSettings['mail_host']) }}" class="form-control" placeholder="smtp.gmail.com / mail.school.in">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">SMTP Port &amp; Security <span class="text-danger">*</span></label>
                                <div class="col-lg-4">
                                    <input name="mail_port" required type="number" value="{{ old('mail_port', $maskedSettings['mail_port']) }}" class="form-control" placeholder="587">
                                </div>
                                <div class="col-lg-4">
                                    <select name="mail_encryption" class="form-control">
                                        <option value="tls" {{ ($maskedSettings['mail_encryption'] == 'tls') ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ ($maskedSettings['mail_encryption'] == 'ssl') ? 'selected' : '' }}>SSL</option>
                                        <option value="none" {{ ($maskedSettings['mail_encryption'] == 'none') ? 'selected' : '' }}>None</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">SMTP Username</label>
                                <div class="col-lg-8">
                                    <input name="mail_username" type="text" value="{{ old('mail_username', $maskedSettings['mail_username']) }}" class="form-control" placeholder="notifications@school.in">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">SMTP Password</label>
                                <div class="col-lg-8">
                                    <input name="mail_password" type="password" value="{{ old('mail_password', $maskedSettings['mail_password']) }}" class="form-control" placeholder="Leave blank to preserve existing password">
                                    @if($maskedSettings['mail_password_is_set'])
                                        <span class="badge badge-success font-size-xs mt-1">Configured (Masked for Security)</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-lg-4 col-form-label font-weight-semibold">Sender Name &amp; Address <span class="text-danger">*</span></label>
                                <div class="col-lg-4">
                                    <input name="mail_from_name" required type="text" value="{{ old('mail_from_name', $maskedSettings['mail_from_name']) }}" class="form-control" placeholder="School Name">
                                </div>
                                <div class="col-lg-4">
                                    <input name="mail_from_address" required type="email" value="{{ old('mail_from_address', $maskedSettings['mail_from_address']) }}" class="form-control" placeholder="notifications@school.in">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-right border-top pt-3">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4 py-2">
                            <i class="icon-checkmark4 mr-2"></i> Save Provider Settings
                        </button>
                    </div>
                </form>
            </div>

            {{-- TAB 2: NOTIFICATION TEMPLATES --}}
            <div class="tab-pane fade" id="tab-templates">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="font-weight-bold mb-0">System Notification Templates</h6>
                        <small class="text-muted">Configured templates with DLT compliance IDs and variable placeholders.</small>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="bg-light">
                            <tr>
                                <th>Code / Identifier</th>
                                <th>Template Name</th>
                                <th>Channel</th>
                                <th>DLT Template ID</th>
                                <th>Variables</th>
                                <th>Status</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($templates as $tpl)
                                <tr>
                                    <td><code>{{ $tpl->code }}</code></td>
                                    <td class="font-weight-semibold">{{ $tpl->name }}</td>
                                    <td>
                                        <span class="badge badge-{{ $tpl->channel === 'sms' ? 'info' : ($tpl->channel === 'email' ? 'success' : 'primary') }}">
                                            {{ strtoupper($tpl->channel) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="font-size-xs text-muted">{{ $tpl->dlt_template_id ?: 'Not Assigned' }}</span>
                                    </td>
                                    <td>
                                        @if(is_array($tpl->variables))
                                            @foreach($tpl->variables as $var)
                                                <span class="badge badge-light border text-monospace">{<span>{{ $var }}</span>}</span>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $tpl->is_active ? 'success' : 'secondary' }}">
                                            {{ $tpl->is_active ? 'Active' : 'Disabled' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="collapse" data-target="#edit-tpl-{{ $tpl->id }}">
                                            <i class="icon-pencil5 mr-1"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse bg-light" id="edit-tpl-{{ $tpl->id }}">
                                    <td colspan="7">
                                        <form method="POST" action="{{ route('communication.templates.update', $tpl->id) }}" class="p-3 bg-white rounded border">
                                            @csrf
                                            @method('PUT')

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-semibold">Email Subject</label>
                                                        <input name="subject" type="text" value="{{ $tpl->subject }}" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label class="font-weight-semibold">DLT Template ID (TRAI Indian SMS)</label>
                                                        <input name="dlt_template_id" type="text" value="{{ $tpl->dlt_template_id }}" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <label class="font-weight-semibold">Template Body</label>
                                                        <textarea name="body" rows="3" required class="form-control">{{ $tpl->body }}</textarea>
                                                        <small class="text-muted">Use supported variable tags strictly to comply with TRAI DLT registration.</small>
                                                    </div>
                                                </div>
                                                <div class="col-12 d-flex justify-content-between align-items-center">
                                                    <div class="form-check">
                                                        <label class="form-check-label font-weight-semibold">
                                                            <input type="checkbox" name="is_active" value="1" {{ $tpl->is_active ? 'checked' : '' }} class="form-check-input">
                                                            Template Enabled
                                                        </label>
                                                    </div>
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        Save Template Changes
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TAB 3: TEST CONNECTION --}}
            <div class="tab-pane fade" id="tab-testing">
                <div class="row">
                    {{-- Test SMS Card --}}
                    <div class="col-md-6 mb-4">
                        <div class="card border shadow-none h-100">
                            <div class="card-header bg-light">
                                <h6 class="card-title font-weight-bold mb-0 text-dark">
                                    <i class="icon-mobile mr-2 text-primary"></i> Test SMS Connection
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted font-size-sm">Send a single test SMS through the configured provider. Bounded by safe rate-limiting.</p>

                                <form method="POST" action="{{ route('communication.test_sms') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label class="font-weight-semibold">Recipient Mobile Number <span class="text-danger">*</span></label>
                                        <input name="phone" required type="text" class="form-control" placeholder="+919876543210 or 10-digit number">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-semibold">Message Content <span class="text-danger">*</span></label>
                                        <textarea name="message" required rows="3" class="form-control" maxlength="160">Test SMS from Bagde School Manager. System communication online.</textarea>
                                        <small class="text-muted">Max 160 characters (1 SMS credit).</small>
                                    </div>

                                    <div class="form-check mb-3">
                                        <label class="form-check-label font-size-sm text-dark">
                                            <input type="checkbox" name="confirm_test" value="1" required class="form-check-input">
                                            I confirm this test action and understand provider credit rules.
                                        </label>
                                    </div>

                                    <button type="submit" class="btn btn-outline-primary btn-block font-weight-bold">
                                        <i class="icon-paperplane mr-2"></i> Dispatch Test SMS
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Test Email Card --}}
                    <div class="col-md-6 mb-4">
                        <div class="card border shadow-none h-100">
                            <div class="card-header bg-light">
                                <h6 class="card-title font-weight-bold mb-0 text-dark">
                                    <i class="icon-mail5 mr-2 text-success"></i> Test SMTP Email Connection
                                </h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted font-size-sm">Send a test email through your configured SMTP credentials to verify transport.</p>

                                <form method="POST" action="{{ route('communication.test_email') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label class="font-weight-semibold">Recipient Email <span class="text-danger">*</span></label>
                                        <input name="email" required type="email" class="form-control" placeholder="admin@example.com">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-semibold">Subject <span class="text-danger">*</span></label>
                                        <input name="subject" required type="text" class="form-control" value="Bagde School Manager SMTP Test">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-semibold">Message Body <span class="text-danger">*</span></label>
                                        <textarea name="message" required rows="2" class="form-control">This is a verified test email from Bagde School Manager communication subsystem.</textarea>
                                    </div>

                                    <div class="form-check mb-3">
                                        <label class="form-check-label font-size-sm text-dark">
                                            <input type="checkbox" name="confirm_test" value="1" required class="form-check-input">
                                            I confirm this test email transmission.
                                        </label>
                                    </div>

                                    <button type="submit" class="btn btn-outline-success btn-block font-weight-bold">
                                        <i class="icon-paperplane mr-2"></i> Dispatch Test Email
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 4: DELIVERY AUDIT LOGS --}}
            <div class="tab-pane fade" id="tab-logs">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="font-weight-bold mb-0">Recent Communication Dispatches</h6>
                    <span class="badge badge-light border text-muted">Passwords and tokens are strictly excluded</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover font-size-sm">
                        <thead class="bg-light">
                            <tr>
                                <th>Timestamp</th>
                                <th>Channel</th>
                                <th>Recipient</th>
                                <th>Template</th>
                                <th>Message Preview</th>
                                <th>Provider</th>
                                <th>Status</th>
                                <th>Response / Error</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td class="text-nowrap">{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                                    <td>
                                        <span class="badge badge-{{ $log->channel === 'sms' ? 'info' : 'success' }}">
                                            {{ strtoupper($log->channel) }}
                                        </span>
                                    </td>
                                    <td class="font-weight-bold">{{ $log->recipient }}</td>
                                    <td><code>{{ $log->template_code ?: '-' }}</code></td>
                                    <td><span title="{{ $log->message_preview }}">{{ \Illuminate\Support\Str::limit($log->message_preview, 40) }}</span></td>
                                    <td><span class="badge badge-light border">{{ $log->provider }}</span></td>
                                    <td>
                                        <span class="badge badge-{{ $log->status === 'sent' ? 'success' : ($log->status === 'queued' ? 'warning' : 'danger') }}">
                                            {{ strtoupper($log->status) }}
                                        </span>
                                    </td>
                                    <td class="font-size-xs text-muted">
                                        @if($log->error_message)
                                            <span class="text-danger">{{ \Illuminate\Support\Str::limit($log->error_message, 45) }}</span>
                                        @else
                                            Code: {{ $log->provider_response_code ?? 'OK' }}
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No communication logs recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
