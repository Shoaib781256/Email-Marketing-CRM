@extends('layouts.app')

@section('title', 'Edit Email Campaign - PulseCRM')
@section('header', 'Edit Email Campaign')

@section('content')
<form method="POST" action="{{ route('campaigns.update', $campaign) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <h2 class="font-semibold text-slate-900">1. Campaign Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Campaign Name</label>
                        <input type="text" name="name" value="{{ old('name', $campaign->name) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Template</label>
                        <select id="template-selector" name="email_template_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- Custom / Blank --</option>
                            @foreach($templates as $tpl)
                                <option value="{{ $tpl->id }}"
                                        data-subject="{{ $tpl->subject }}"
                                        data-html="{{ base64_encode($tpl->html_content) }}"
                                        @selected(old('email_template_id', $campaign->email_template_id) == $tpl->id)>
                                    {{ $tpl->name }} ({{ $tpl->category }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email Subject</label>
                    <input type="text" id="campaign-subject" name="subject" value="{{ old('subject', $campaign->subject) }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sender Name</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name', $campaign->sender_name) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sender Email</label>
                        <input type="email" name="sender_email" value="{{ old('sender_email', $campaign->sender_email) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email Content</label>
                    @include('partials.html-editor', ['initialHtml' => old('html_content', $campaign->html_content), 'variables' => $variables])
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
                <h2 class="font-semibold text-slate-900">2. Recipients</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="text-sm font-medium text-slate-700 block mb-1.5">CRM Contacts</label>
                        <div class="border border-slate-200 rounded-lg max-h-48 overflow-y-auto p-2.5 space-y-1.5 bg-slate-50 text-xs">
                            @foreach($contacts as $contact)
                                <label class="flex items-center gap-2 p-1 rounded hover:bg-white cursor-pointer">
                                    <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="rounded border-slate-300"
                                           @checked(in_array($contact->id, old('contact_ids', $selectedContactIds)))>
                                    <span class="font-medium">{{ $contact->name }}</span>
                                    <span class="text-slate-500 truncate">{{ $contact->email }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-700 block mb-1.5">CRM Leads</label>
                        <div class="border border-slate-200 rounded-lg max-h-48 overflow-y-auto p-2.5 space-y-1.5 bg-slate-50 text-xs">
                            @foreach($leads as $lead)
                                <label class="flex items-center gap-2 p-1 rounded hover:bg-white cursor-pointer">
                                    <input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" class="rounded border-slate-300"
                                           @checked(in_array($lead->id, old('lead_ids', $selectedLeadIds)))>
                                    <span class="font-medium">{{ $lead->name }}</span>
                                    <span class="text-slate-500 truncate">{{ $lead->email }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Import CSV (optional)</label>
                        <input type="file" name="csv_file" accept=".csv,.txt" class="w-full text-xs border border-slate-300 rounded-lg p-2 bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Manual / Imported Emails</label>
                        <textarea name="manual_emails" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">{{ old('manual_emails', $manualEmails) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <h2 class="font-semibold text-slate-900">3. Action</h2>
                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer">
                        <input type="radio" name="action" value="draft" @checked($campaign->status === 'draft') onclick="toggleScheduleFields(false)">
                        <span>Save as Draft</span>
                    </label>
                    @if(auth()->user()->hasPermission('campaigns.send'))
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer">
                            <input type="radio" name="action" value="send_now" onclick="toggleScheduleFields(false)">
                            <span>Send Immediately (Queue)</span>
                        </label>
                    @endif
                    @if(auth()->user()->hasPermission('campaigns.schedule'))
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer">
                            <input type="radio" name="action" value="schedule" @checked($campaign->status === 'scheduled') onclick="toggleScheduleFields(true)">
                            <span>Schedule for Future</span>
                        </label>
                    @endif
                </div>

                @php
                    $localSched = $campaign->scheduled_at
                        ? $campaign->scheduled_at->copy()->setTimezone($campaign->timezone ?? 'UTC')
                        : now()->addDay();
                @endphp
                <div id="schedule-fields" class="{{ $campaign->status === 'scheduled' ? '' : 'hidden' }} space-y-3 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Sending Date</label>
                        <input type="date" name="schedule_date" value="{{ old('schedule_date', $localSched->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Sending Time</label>
                        <input type="time" name="schedule_time" value="{{ old('schedule_time', $localSched->format('H:i')) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Timezone</label>
                        <select name="timezone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach($timezones as $tz)
                                <option value="{{ $tz }}" @selected(old('timezone', $campaign->timezone ?? 'Asia/Kolkata') === $tz)>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg text-sm font-medium">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
function toggleScheduleFields(show) {
    document.getElementById('schedule-fields').classList.toggle('hidden', !show);
}
</script>
@endpush
@endsection
