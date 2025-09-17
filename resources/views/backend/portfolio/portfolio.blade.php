@include('layouts.head')

<body>

    @include('layouts.header')

    @include('layouts.sidebar')

    <main>
        <!--==================== Portfolio ====================-->
        <section class="about" id="about">
            <div class="titlebar">
                <h1>Portfolio</h1>
                <button class="secondary" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@getbootstrap">Create</button>
            </div>

            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="post" action="{{ route('portfolio.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="title" class="col-form-label">Title:</label>
                                    <input type="text" name="title" class="form-control" value="">
                                </div>


                                <div class="mb-3">
                                    <label for="description" class="col-form-label">Description:</label>
                                    <textarea class="form-control" name="description"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="title" class="col-form-label">Portfolio Link:</label>
                                    <input type="text" name="porfolio_link" class="form-control" value="">
                                </div>

                                <div class="card">
                                    <label for="portfolio_image">Portfolio Image</label>
                                    <!-- Image Preview -->
                                    <div id="previewContainer" class="mb-3 d-none">
                                        <img id="previewImage" class="img-thumbnail" width="200" />
                                    </div>

                                    <input type="file" class="form-control" name="portfolio_image" id="imageInput" accept="image/*">
                                </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Serial</th>
                        <th scope="col">Title</th>
                        <th scope="col">Description</th>
                        <th scope="col">url</th>
                        <th scope="col">image</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($portfolios as $key=> $portfolio)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $portfolio->title }}</td>
                        <td>{{ $portfolio->description }}</td>
                        <td>
                            <a href="{{ $portfolio->porfolio_link }}" target="_blank">View Portfolio Link</a>
                        </td>
                        <td>
                            <img src="{{ asset('storage/'.$portfolio->portfolio_image) }}" alt="Profile Image" width="80">

                        </td>
                        <td class="d-flex gap-2">
                            <a class="btn btn-success" href="{{ route('portfolio.edit', $portfolio->id) }}">edit</a>

                            <form action="{{ route('portfolio.destroy', $portfolio->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" onclick="return confirm('Are you Confirm to Delete?')">Delete</button>
                            </form>


                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
            </div>

        </section>

    </main>
    <script src={{asset("/assets/js/admin.js")}}></script>

    <!-- JS for image Preview -->
    <script>
        document.getElementById('imageInput').addEventListener('change', function(event) {
            let file = event.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    let previewContainer = document.getElementById('previewContainer');
                    let previewImage = document.getElementById('previewImage');
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

</body>

</html>