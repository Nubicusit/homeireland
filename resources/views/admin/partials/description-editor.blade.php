<link rel="stylesheet" href="{{ asset('dashboard/assets/quill.snow.css') }}">
<label for="listing-description">Description</label>
<textarea class="form-control" rows="8" name="description" id="listing-description">{{ old('description', $description) }}</textarea>
<div id="listing-description-editor"></div>

<script src="{{ asset('dashboard/assets/quill.min.js') }}"></script>
<script>
    (() => {
        if (!window.Quill) {
            return;
        }

        const input = document.getElementById('listing-description');
        const editor = new window.Quill('#listing-description-editor', {
            theme: 'snow',
            modules: {toolbar: [['bold', 'italic', 'underline'], [{list: 'ordered'}, {list: 'bullet'}], ['link', 'clean']]},
        });

        editor.root.setAttribute('aria-label', 'Description');
        if (input.value) {
            editor.clipboard.dangerouslyPasteHTML(input.value, 'silent');
        }
        input.hidden = true;
        editor.on('text-change', () => {
            input.value = editor.getText().trim() ? editor.root.innerHTML : '';
        });
    })();
</script>
