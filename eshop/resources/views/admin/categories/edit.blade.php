<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Edit Category</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
        <link href="{{url('/admin/css/styles.css')}}" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .media-actions {
                display: flex;
                gap: 10px;
                align-items: center;
                margin-top: 8px;
                margin-bottom: 12px;
                flex-wrap: wrap;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
       @include('inc/top')
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                @include('inc/sidebar')
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Edit Category</h1>
                        <div class="card mb-4">
                            <div class="card-body">
                                <form id="update-category-form" action="{{ route('updcat') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $cdata->cat_id }}">

                                    <p>Parent Category
                                        <select name="parent_id" class="form-control">
                                            <option value="">None (Top Level Category)</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->cat_id }}" {{ $cdata->parent_id == $cat->cat_id ? 'selected' : '' }}>{{ $cat->cname }}</option>
                                            @endforeach
                                        </select>
                                    </p>
                                    <p>Category Name <input type="text" name="cname" value="{{ $cdata->cname }}" class="form-control"></p>
                                    <p>Category Description <input type="text" name="cdes" value="{{ $cdata->cdes }}" class="form-control"></p>
                                    <p>Category URL <input type="text" name="curl" value="{{ $cdata->curl }}" class="form-control"></p>
                                    <p>Discount <input type="number" step="0.01" name="discount" value="{{ $cdata->discount }}" class="form-control"></p>
                                    <p>Meta Title <input type="text" name="meta_title" value="{{ $cdata->meta_title }}" class="form-control"></p>
                                    <p>Meta Description <input type="text" name="meta_description" value="{{ $cdata->meta_description }}" class="form-control"></p>
                                    <p>Meta Keywords <input type="text" name="meta_keywords" value="{{ $cdata->meta_keywords }}" class="form-control"></p>
                                    <p>Menu Status
                                        <select name="menu_status" class="form-control">
                                            <option value="1" {{ $cdata->menu_status == 1 ? 'selected' : '' }}>Show</option>
                                            <option value="0" {{ $cdata->menu_status == 0 ? 'selected' : '' }}>Hide</option>
                                        </select>
                                    </p>
                                    <p>Status
                                        <select name="status" class="form-control">
                                            <option value="1" {{ $cdata->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $cdata->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </p>
                                    <p>Category Image <input type="file" name="cimage" class="form-control"></p>
                                    @if(!empty($cdata->cimage))
                                        <div class="media-actions" id="category-image-actions">
                                            <a href="{{ asset('category_img/' . $cdata->cimage) }}" target="_blank" class="btn btn-outline-primary btn-sm">View Image</a>
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm delete-media-btn"
                                                data-url="{{ route('category.delete.image', ['id' => $cdata->cat_id]) }}"
                                                data-container="category-image-actions">Delete Image</button>
                                        </div>
                                    @endif
                                    <p>Reference Document <input type="file" name="reference_doc" class="form-control" accept=".pdf,.doc,.docx,.txt"></p>
                                    @if(!empty($cdata->reference_doc))
                                        <div class="media-actions" id="reference-doc-actions">
                                            <a href="{{ asset('category_docs/' . $cdata->reference_doc) }}" target="_blank" class="btn btn-outline-primary btn-sm">View File</a>
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm delete-media-btn"
                                                data-url="{{ route('category.delete.reference_doc', ['id' => $cdata->cat_id]) }}"
                                                data-container="reference-doc-actions">Delete File</button>
                                        </div>
                                    @endif
                                    <p><input type="submit" name="save" class="btn btn-primary" value="Update Category"></p>
                                </form>
                            </div>
                        </div>
                    </div>
                </main>
                @include('inc/foot')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="{{url('/admin/js/scripts.js')}}"></script>
        <script>
            const updateCategoryForm = document.getElementById('update-category-form');
            if (updateCategoryForm) {
                updateCategoryForm.addEventListener('submit', async function (event) {
                    event.preventDefault();
                    const result = await Swal.fire({
                        title: 'Update category?',
                        text: 'This will save all edited category details.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, update it',
                        cancelButtonText: 'Cancel'
                    });

                    if (result.isConfirmed) {
                        updateCategoryForm.submit();
                    }
                });
            }

            document.addEventListener('click', async function (event) {
                if (!event.target.classList.contains('delete-media-btn')) {
                    return;
                }

                const button = event.target;
                const url = button.dataset.url;
                const containerId = button.dataset.container;
                const container = document.getElementById(containerId);

                const confirmation = await Swal.fire({
                    title: 'Delete this file?',
                    text: 'You will not be able to recover it after deletion.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it',
                    cancelButtonText: 'Cancel'
                });

                if (!confirmation.isConfirmed) {
                    return;
                }

                button.disabled = true;
                try {
                    const response = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();
                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Delete failed');
                    }

                    if (container) {
                        container.remove();
                    }
                    await Swal.fire({
                        title: 'Deleted!',
                        text: 'The file has been deleted.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                } catch (error) {
                    await Swal.fire({
                        title: 'Delete failed',
                        text: 'Unable to delete file right now.',
                        icon: 'error'
                    });
                    button.disabled = false;
                }
            });
        </script>
    </body>
</html>
