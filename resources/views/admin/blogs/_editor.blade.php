{{-- Rich text editor for blog content + excerpt character counter.
     Included by admin/blogs/create and admin/blogs/edit. --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
  tinymce.init({
    selector: '#blog-content',
    license_key: 'gpl',
    height: 500,
    menubar: 'edit view insert format table',
    plugins: 'autolink link image lists table code codesample media wordcount preview fullscreen',
    toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image media | blockquote codesample table | alignleft aligncenter alignright | code preview fullscreen',
    block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
    image_caption: true,
    relative_urls: false,
    convert_urls: false,
    // Images inserted in the editor are uploaded to public/uploads/blogs/content
    automatic_uploads: true,
    paste_data_images: true,
    images_file_types: 'jpg,jpeg,png,webp,gif',
    images_upload_handler: (blobInfo) => {
      const form = new FormData();
      form.append('file', blobInfo.blob(), blobInfo.filename());
      return fetch(@json(route('admin.blogs.upload-image')), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
        body: form,
        credentials: 'same-origin'
      })
      .then(async (res) => {
        const json = await res.json().catch(() => ({}));
        if (!res.ok) {
          const msg = json.errors?.file?.[0] || json.message || ('Upload failed (HTTP ' + res.status + ')');
          throw { message: msg, remove: true };
        }
        return json.location;
      });
    },
    branding: false,
    promotion: false
  });

  // Excerpt counter (max 255 characters, same as the database column)
  document.addEventListener('DOMContentLoaded', function () {
    const excerpt = document.getElementById('blog-excerpt');
    const counter = document.getElementById('excerpt-counter');
    if (!excerpt || !counter) return;
    const update = () => counter.textContent = excerpt.value.length + ' / 255';
    excerpt.addEventListener('input', update);
    update();
  });
</script>
@endpush
