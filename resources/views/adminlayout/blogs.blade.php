@include('adminlayout.adminincludes.header')
@include('adminlayout.adminincludes.navbar')




<div class="modal fade" id="addblog" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 text-dark" id="exampleModalLabel">Add Blog</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" id="addblogfrm" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="error-msg"></div>

                    <div class="form-group mt-3">
                        <label class="form-label">Blog Image</label>
                        <input type="file" class="form-control img" name="blogimg">
                    </div>

                    <div class="form-group mt-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control title" name="title" placeholder="Enter title">
                    </div>

                    <div class="form-group mt-3">
                        <label class="form-label">Short Description</label>
                        <textarea class="form-control blogcontent" name="blogcontent" placeholder="Enter blog short content"></textarea>
                    </div>

                    <div class="form-group mt-3">
                        <label class="form-label">Blog Content</label>
                        <textarea class="form-control content" name="content" id="editor" placeholder="Enter full content"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary addblogsubmit">Submit</button>
                </div>
            </form>

        </div>
    </div>
</div>
<!--
    addmodals end -->




<!-- deletemodal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete blog</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="deleblogid">
                <h5>Are you sure delete this item?</h5>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger confirm-delete">Confirm delete</button>
            </div>
        </div>
    </div>
</div>
<!-- deletemodalend -->




<div class="container-fluid">
    <div class="row justify-content-center admin-row">



        <h4 class="text-center mb-3">Blogs</h4>
        <div class="text-end">
            <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#addblog">
                Add blog
            </button>
        </div>
        <div class="msg mt-1"></div>

        <div class="table-responsive">
            <table class="table table-striped border" id="admintable">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Image</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>

                </thead>
                <tbody id="tbody">
                    <tr>
                        <td>1</td>
                        <td style="width:20%">V.M Complex, Inner Ring Rd, Shanthi Nagar West, </td>
                        <td style="width: 40%;">In the event of a collision, an EV battery could be damaged, leading to
                            leaks or fires.
                            However, modern EVs come equipped with reinforced battery enclosures to protect against such
                            incidents.</td>
                        <td><img src="{{ asset('images/ERT 1.jpeg') }}" alt="" width="200px" height="200px">
                        </td>
                        <td>11/12/2022</td>
                        <td> <button class="btn btn-info btn-sm text-white">Edit</button>
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </td>
                    </tr>
                </tbody>
            </table>


        </div>
    </div>
</div>
</div>





@include('adminlayout.adminincludes.scripts')
@include('adminlayout.adminincludes.footer')


 <script>
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);

                fetch("{{ route('upload') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: data
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => { throw new Error(text) });
                    }
                    return response.json();
                })
                .then(result => {
                    if (result.url) {

                        resolve({ default: result.url });
                    } else {
                        reject(result.error || 'Upload failed');
                    }
                })
                .catch(err => {
                    reject('Upload error: ' + err.message);
                });
            }));
        }

        abort() {}
    }

    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }

    ClassicEditor
        .create(document.querySelector('#editor'), {
            extraPlugins: [MyCustomUploadAdapterPlugin],
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', '|',
                'bulletedList', 'numberedList', '|',
                'imageUpload', '|',
                'link', 'blockQuote', 'insertTable', '|',
                'undo', 'redo'
            ],
            image: {
                toolbar: [
                    'imageTextAlternative',
                    'imageStyle:alignLeft',
                    'imageStyle:alignCenter',
                    'imageStyle:alignRight',
                    '|',
                    'resizeImage:50',
                    'resizeImage:75',
                    'resizeImage:original'
                ],
                resizeOptions: [
                    { name: 'resizeImage:original', label: 'Original', value: null },
                    { name: 'resizeImage:50', label: '50%', value: '50' },
                    { name: 'resizeImage:75', label: '75%', value: '75' }
                ],
                resizeUnit: 'px'
            }
        })
        .then(editor => {
            window.blogEditor = editor;
        })
        .catch(error => {
            console.error(error);
        });
</script>

