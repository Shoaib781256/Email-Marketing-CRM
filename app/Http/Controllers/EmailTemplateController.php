<?php

namespace App\Http\Controllers;

use App\Mail\CampaignEmailMailable;
use App\Models\EmailTemplate;
use App\Services\TemplateRenderer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmailTemplateController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = $request->user()->company_id;
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $status = $request->query('status', 'active');

        $templates = EmailTemplate::with('creator')
            ->where('company_id', $companyId)
            ->when($status === 'archived', fn ($q) => $q->where('is_archived', true))
            ->when($status === 'active', fn ($q) => $q->where('is_archived', false))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('name', 'like', "%{$search}%")
                ->orWhere('subject', 'like', "%{$search}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = EmailTemplate::CATEGORIES;

        return view('templates.index', compact('templates', 'categories', 'search', 'category', 'status'));
    }

    public function create(): View
    {
        return view('templates.create', [
            'categories' => EmailTemplate::CATEGORIES,
            'variables' => TemplateRenderer::AVAILABLE_VARIABLES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'subject' => ['required', 'string', 'max:200'],
            'html_content' => ['required', 'string'],
        ]);

        $template = EmailTemplate::create([
            'company_id' => $request->user()->company_id,
            'name' => $data['name'],
            'category' => $data['category'],
            'subject' => $data['subject'],
            'html_content' => $data['html_content'],
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('templates.preview', $template)
            ->with('success', 'Email template created successfully.');
    }

    public function edit(Request $request, EmailTemplate $template): View
    {
        abort_unless($template->company_id === $request->user()->company_id, 403);

        return view('templates.edit', [
            'template' => $template,
            'categories' => EmailTemplate::CATEGORIES,
            'variables' => TemplateRenderer::AVAILABLE_VARIABLES,
        ]);
    }

    public function update(Request $request, EmailTemplate $template): RedirectResponse
    {
        abort_unless($template->company_id === $request->user()->company_id, 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:60'],
            'subject' => ['required', 'string', 'max:200'],
            'html_content' => ['required', 'string'],
        ]);

        $template->update([
            'name' => $data['name'],
            'category' => $data['category'],
            'subject' => $data['subject'],
            'html_content' => $data['html_content'],
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('templates.preview', $template)
            ->with('success', 'Email template updated successfully.');
    }

    public function preview(Request $request, EmailTemplate $template, TemplateRenderer $renderer): View
    {
        abort_unless($template->company_id === $request->user()->company_id, 403);

        $variables = $renderer->sampleVariables($request->user()->company?->name);
        $renderedSubject = $renderer->render($template->subject, $variables);
        $renderedHtml = $renderer->render($template->html_content, $variables);

        return view('templates.preview', compact('template', 'renderedSubject', 'renderedHtml', 'variables'));
    }

    public function sendTest(Request $request, EmailTemplate $template, TemplateRenderer $renderer): RedirectResponse
    {
        abort_unless($template->company_id === $request->user()->company_id, 403);

        $data = $request->validate([
            'test_email' => ['required', 'email', 'max:150'],
        ]);

        $company = $request->user()->company;
        $variables = [
            'contact_name' => $request->user()->name,
            'contact_email' => $data['test_email'],
            'company_name' => $company?->name ?? 'Acme CRM Corp',
        ];

        $renderedSubject = '[TEST] ' . $renderer->render($template->subject, $variables);
        $renderedHtml = $renderer->render($template->html_content, $variables);

        Mail::to($data['test_email'])->send(new CampaignEmailMailable(
            emailSubject: $renderedSubject,
            htmlBody: $renderedHtml,
            senderName: $company?->default_sender_name ?? config('mail.from.name'),
            senderEmail: $company?->default_sender_email ?? config('mail.from.address'),
        ));

        return back()->with('success', "Test email sent to {$data['test_email']}.");
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:2048'],
        ]);

        $path = $request->file('image')->store('template-images', 'public');

        return response()->json([
            'url' => Storage::url($path),
        ]);
    }

    public function toggleArchive(Request $request, EmailTemplate $template): RedirectResponse
    {
        abort_unless($template->company_id === $request->user()->company_id, 403);

        $template->update(['is_archived' => ! $template->is_archived]);

        return back()->with('success', $template->is_archived ? 'Template archived.' : 'Template restored.');
    }

    public function destroy(Request $request, EmailTemplate $template): RedirectResponse
    {
        abort_unless($template->company_id === $request->user()->company_id, 403);

        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template deleted.');
    }
}
