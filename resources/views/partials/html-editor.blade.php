@php
    $initialHtml = $initialHtml ?? '<p>Hi {{contact_name}},</p><p>Write your email content here...</p>';
@endphp
<div class="border border-slate-300 rounded-xl overflow-hidden bg-white" id="html-editor-wrapper">
    <!-- Toolbar -->
    <div class="bg-slate-50 border-b border-slate-200 px-3 py-2 flex flex-wrap items-center gap-1.5 text-xs">
        <button type="button" onclick="execEditorCmd('bold')" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 font-bold" title="Bold">B</button>
        <button type="button" onclick="execEditorCmd('italic')" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 italic" title="Italic">I</button>
        <button type="button" onclick="execEditorCmd('underline')" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 underline" title="Underline">U</button>
        <button type="button" onclick="execEditorCmd('formatBlock', '<h2>')" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 font-semibold" title="Heading">H2</button>
        <button type="button" onclick="execEditorCmd('insertUnorderedList')" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100" title="Bullet List">• List</button>
        <button type="button" onclick="execEditorCmd('insertOrderedList')" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100" title="Numbered List">1. List</button>
        <button type="button" onclick="insertEditorLink()" class="px-2 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100" title="Insert Link">Link</button>

        <label class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 cursor-pointer flex items-center gap-1 font-medium text-slate-700">
            <span>Upload Image</span>
            <input type="file" id="editor-image-input" accept="image/*" class="hidden">
        </label>

        <span class="mx-1 text-slate-300">|</span>

        <span class="text-slate-500 font-medium">Variables:</span>
        @foreach($variables as $var => $desc)
            <button type="button"
                    onclick="insertDynamicVariable('{{ $var }}')"
                    title="{{ $desc }}"
                    class="px-2 py-1 rounded bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 font-mono">
                {{ $var }}
            </button>
        @endforeach

        <div class="ml-auto flex items-center gap-1">
            <button type="button" id="btn-mode-visual" onclick="setEditorMode('visual')"
                    class="px-2.5 py-1 rounded bg-slate-800 text-white font-medium">Visual</button>
            <button type="button" id="btn-mode-source" onclick="setEditorMode('source')"
                    class="px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 font-medium">HTML Source</button>
        </div>
    </div>

    <!-- Visual Editor -->
    <div id="visual-editor"
         contenteditable="true"
         class="editor-content min-h-[300px] p-4 text-sm text-slate-800 bg-white overflow-y-auto">{!! $initialHtml !!}</div>

    <!-- Raw HTML Source -->
    <textarea id="html_content_input"
              name="html_content"
              rows="14"
              class="hidden w-full p-4 font-mono text-xs text-slate-800 bg-slate-950 text-emerald-300 focus:outline-none">{{ $initialHtml }}</textarea>
</div>

@push('scripts')
<script>
(function () {
    const visualEl = document.getElementById('visual-editor');
    const sourceEl = document.getElementById('html_content_input');
    const imageInput = document.getElementById('editor-image-input');
    const btnVisual = document.getElementById('btn-mode-visual');
    const btnSource = document.getElementById('btn-mode-source');
    let currentMode = 'visual';

    function syncToSource() {
        sourceEl.value = visualEl.innerHTML;
    }

    function syncToVisual() {
        visualEl.innerHTML = sourceEl.value;
    }

    visualEl.addEventListener('input', syncToSource);

    const form = visualEl.closest('form');
    if (form) {
        form.addEventListener('submit', function () {
            if (currentMode === 'visual') {
                syncToSource();
            }
        });
    }

    window.setEditorMode = function (mode) {
        currentMode = mode;
        if (mode === 'source') {
            syncToSource();
            visualEl.classList.add('hidden');
            sourceEl.classList.remove('hidden');
            btnSource.className = 'px-2.5 py-1 rounded bg-slate-800 text-white font-medium';
            btnVisual.className = 'px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 font-medium';
        } else {
            syncToVisual();
            sourceEl.classList.add('hidden');
            visualEl.classList.remove('hidden');
            btnVisual.className = 'px-2.5 py-1 rounded bg-slate-800 text-white font-medium';
            btnSource.className = 'px-2.5 py-1 rounded border border-slate-300 bg-white text-slate-700 font-medium';
        }
    };

    window.execEditorCmd = function (cmd, val = null) {
        if (currentMode !== 'visual') setEditorMode('visual');
        visualEl.focus();
        document.execCommand(cmd, false, val);
        syncToSource();
    };

    window.insertEditorLink = function () {
        const url = prompt('Enter URL (https://...):', 'https://');
        if (url) {
            execEditorCmd('createLink', url);
        }
    };

    window.insertDynamicVariable = function (variable) {
        if (currentMode === 'source') {
            const start = sourceEl.selectionStart;
            const end = sourceEl.selectionEnd;
            sourceEl.value = sourceEl.value.substring(0, start) + variable + sourceEl.value.substring(end);
            sourceEl.focus();
        } else {
            visualEl.focus();
            document.execCommand('insertText', false, variable);
            syncToSource();
        }
    };

    imageInput.addEventListener('change', async function () {
        if (!this.files || !this.files[0]) return;
        const formData = new FormData();
        formData.append('image', this.files[0]);

        try {
            const res = await fetch('{{ route("templates.upload-image") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await res.json();
            if (res.ok && data.url) {
                if (currentMode !== 'visual') setEditorMode('visual');
                visualEl.focus();
                document.execCommand('insertHTML', false, `<img src="${data.url}" alt="Email Image" style="max-width:100%;height:auto;" />`);
                syncToSource();
            } else {
                alert(data.message || 'Image upload failed.');
            }
        } catch (err) {
            alert('Error uploading image.');
        } finally {
            imageInput.value = '';
        }
    });
})();
</script>
@endpush
