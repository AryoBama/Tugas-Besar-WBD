document.addEventListener('DOMContentLoaded', () => {

    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        ['blockquote'],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        [{ 'align': [] }],
        ['clean']
    ];


    const editorComponents = document.querySelectorAll('.quill-editor-component');

    editorComponents.forEach(component => {
        const editorContainer = component.querySelector('.quill-editor-container');
        const hiddenTextarea = component.querySelector('.quill-data-input');

        if (!editorContainer || !hiddenTextarea) {
            console.error('Struktur HTML untuk Quill Editor tidak lengkap.', component);
            return;
        }

        const quill = new Quill(editorContainer, {
            modules: {
                toolbar: toolbarOptions
            },
            theme: 'snow'
        });


        quill.root.innerHTML = hiddenTextarea.value; 

        quill.on('text-change', () => {
            hiddenTextarea.value = quill.root.innerHTML;
            hiddenTextarea.dispatchEvent(new Event('input', { bubbles: true }));
        });
    });
});