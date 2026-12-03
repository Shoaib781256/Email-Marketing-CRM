<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\EmailSuppression;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CrmDirectoryController extends Controller
{
    public function contacts(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $search = trim((string) $request->query('search', ''));

        $contacts = Contact::where('company_id', $companyId)
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('company_name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('crm.contacts', compact('contacts', 'search'));
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'job_title' => ['nullable', 'string', 'max:120'],
        ]);

        Contact::updateOrCreate(
            ['company_id' => $companyId, 'email' => strtolower(trim($data['email']))],
            array_merge($data, [
                'company_id' => $companyId,
                'email' => strtolower(trim($data['email'])),
                'created_by' => $request->user()->id,
            ])
        );

        return back()->with('success', 'Contact saved.');
    }

    public function toggleContactUnsubscribe(Request $request, Contact $contact): RedirectResponse
    {
        abort_unless($contact->company_id === $request->user()->company_id, 403);

        $newState = ! $contact->is_unsubscribed;
        $contact->update([
            'is_unsubscribed' => $newState,
            'unsubscribed_at' => $newState ? now() : null,
        ]);

        return back()->with('success', $newState ? 'Contact marked as unsubscribed.' : 'Contact re-subscribed.');
    }

    public function leads(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $search = trim((string) $request->query('search', ''));

        $leads = Lead::where('company_id', $companyId)
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('company_name', 'like', "%{$search}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('crm.leads', compact('leads', 'search'));
    }

    public function storeLead(Request $request): RedirectResponse
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:new,contacted,qualified,converted,lost'],
            'source' => ['nullable', 'string', 'max:80'],
        ]);

        Lead::updateOrCreate(
            ['company_id' => $companyId, 'email' => strtolower(trim($data['email']))],
            array_merge($data, [
                'company_id' => $companyId,
                'email' => strtolower(trim($data['email'])),
                'created_by' => $request->user()->id,
            ])
        );

        return back()->with('success', 'Lead saved.');
    }

    public function suppressions(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $suppressions = EmailSuppression::where('company_id', $companyId)
            ->latest()
            ->paginate(15);

        return view('crm.suppressions', compact('suppressions'));
    }

    public function storeSuppression(Request $request): RedirectResponse
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'reason' => ['required', 'in:unsubscribed,bounced,complaint,manual'],
        ]);

        EmailSuppression::updateOrCreate(
            ['company_id' => $companyId, 'email' => strtolower(trim($data['email']))],
            ['reason' => $data['reason']]
        );

        return back()->with('success', 'Email added to suppression list.');
    }

    public function destroySuppression(Request $request, EmailSuppression $suppression): RedirectResponse
    {
        abort_unless($suppression->company_id === $request->user()->company_id, 403);
        $suppression->delete();

        return back()->with('success', 'Email removed from suppression list.');
    }
}
