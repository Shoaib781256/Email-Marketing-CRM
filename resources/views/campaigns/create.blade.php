@extends('layouts.app')

@section('title', 'Create Email Campaign - PulseCRM')
@section('header', 'Create and Configure Email Campaign')

@section('content')
<form method="POST" action="{{ route('campaigns.store') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Campaign Details & Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <h2 class="font-semibold text-slate-900">1. Campaign Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Campaign Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Q4 Product Launch"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Load Existing Template</label>
                        <select id="template-selector" name="email_template_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- Custom / Blank --</option>
                            @foreach($templates as $tpl)
                                <option value="{{ $tpl->id }}"
                                        data-subject="{{ $tpl->subject }}"
                                        data-html="{{ base64_encode($tpl->html_content) }}"
                                        @selected(old('email_template_id') == $tpl->id)>
                                    {{ $tpl->name }} ({{ $tpl->category }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email Subject</label>
                    <input type="text" id="campaign-subject" name="subject" value="{{ old('subject') }}" required
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sender Name</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name', $company?->default_sender_name ?? auth()->user()->name) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Sender Email Address</label>
                        <input type="email" name="sender_email" value="{{ old('sender_email', $company?->default_sender_email ?? auth()->user()->email) }}" required
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email Content</label>
                    @include('partials.html-editor', ['initialHtml' => old('html_content', '<p>Hi {{contact_name}},</p><p>Write your campaign message for {{company_name}} here...</p>'), 'variables' => $variables])
                </div>
            </div>

            <!-- Recipients -->
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-5">
                <div>
                    <h2 class="font-semibold text-slate-900">2. Select Email Recipients</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Unsubscribed, suppressed, and duplicate addresses are automatically excluded before sending.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-sm font-medium text-slate-700">CRM Contacts ({{ $contacts->count() }})</label>
                            <button type="button" onclick="toggleCheckboxes('contact-cb', true)" class="text-xs text-blue-600 hover:underline">Select All</button>
                        </div>
                        <div class="border border-slate-200 rounded-lg max-h-48 overflow-y-auto p-2.5 space-y-1.5 bg-slate-50 text-xs">
                            @foreach($contacts as $contact)
                                <label class="flex items-center gap-2 p-1 rounded hover:bg-white cursor-pointer">
                                    <input type="checkbox" name="contact_ids[]" value="{{ $contact->id }}" class="contact-cb rounded border-slate-300"
                                           @checked(in_array($contact->id, old('contact_ids', [])))>
                                    <span class="font-medium text-slate-800">{{ $contact->name }}</span>
                                    <span class="text-slate-500 truncate">{{ $contact->email }}</span>
                                    @if(! $contact->isEmailable())
                                        <span class="ml-auto px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[10px]">Excluded</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-sm font-medium text-slate-700">CRM Leads ({{ $leads->count() }})</label>
                            <button type="button" onclick="toggleCheckboxes('lead-cb', true)" class="text-xs text-blue-600 hover:underline">Select All</button>
                        </div>
                        <div class="border border-slate-200 rounded-lg max-h-48 overflow-y-auto p-2.5 space-y-1.5 bg-slate-50 text-xs">
                            @foreach($leads as $lead)
                                <label class="flex items-center gap-2 p-1 rounded hover:bg-white cursor-pointer">
                                    <input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}" class="lead-cb rounded border-slate-300"
                                           @checked(in_array($lead->id, old('lead_ids', [])))>
                                    <span class="font-medium text-slate-800">{{ $lead->name }}</span>
                                    <span class="text-slate-500 truncate">{{ $lead->email }}</span>
                                    @if(! $lead->isEmailable())
                                        <span class="ml-auto px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[10px]">Excluded</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Import Recipients via CSV</label>
                        <input type="file" name="csv_file" accept=".csv,.txt" class="w-full text-xs border border-slate-300 rounded-lg p-2 bg-slate-50">
                        <p class="text-xs text-slate-500 mt-1">CSV columns: <code>name,email,company_name</code></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Manual Email Addresses</label>
                        <textarea name="manual_emails" rows="3" placeholder="alice@example.com, Bob &lt;bob@example.com&gt;"
                                  class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs">{{ old('manual_emails') }}</textarea>
                        <p class="text-xs text-slate-500 mt-1">Separate by comma or newline.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Delivery Options -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <h2 class="font-semibold text-slate-900">3. Delivery &amp; Scheduling</h2>

                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="action" value="draft" checked onclick="toggleScheduleFields(false)">
                        <span>Save as Draft</span>
                    </label>
                    @if(auth()->user()->hasPermission('campaigns.send'))
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="action" value="send_now" onclick="toggleScheduleFields(false)">
                            <span>Send Immediately (Queue)</span>
                        </label>
                    @endif
                    @if(auth()->user()->hasPermission('campaigns.schedule'))
                        <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="action" value="schedule" onclick="toggleScheduleFields(true)">
                            <span>Schedule for Future</span>
                        </label>
                    @endif
                </div>

                <div id="schedule-fields" class="hidden space-y-3 pt-2 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Sending Date</label>
                        <input type="date" name="schedule_date" value="{{ old('schedule_date', now()->addDay()->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Sending Time</label>
                        <input type="time" name="schedule_time" value="{{ old('schedule_time', '09:00') }}"
                               class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Timezone</label>
                        <select name="timezone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach($timezones as $tz)
                                <option value="{{ $tz }}" @selected(old('timezone', 'Asia/Kolkata') === $tz)>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg text-sm font-medium">
                    Continue
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.getElementById('template-selector')?.addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    const subject = opt.getAttribute('data-subject');
    const htmlB64 = opt.getAttribute('data-html');
    if (subject) {
        document.getElementById('campaign-subject').value = subject;
    }
    if (htmlB64) {
        const html = atob(htmlB64);
        document.getElementById('visual-editor').innerHTML = html;
        document.getElementById('html_content_input').value = html;
    }
});

function toggleCheckboxes(cls, checked) {
    document.querySelectorAll('.' + cls).forEach(cb => cb.checked = checked);
}

function toggleScheduleFields(show) {
    document.getElementById('schedule-fields').classList.toggle('hidden', !show);
}
</script>
@endpush
@endsection
