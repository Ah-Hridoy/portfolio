@include('layouts.head')

<body>

    @include('layouts.header')

    @include('layouts.sidebar')
    <main>

        <!--==================== SERVICES ====================-->
        <section class="services" id="services">
            <div class="titlebar">
                <h1>Portfolio</h1>
                <a href="{{ route('portfolio') }}" class="btn btn-primary">Back</a>
            </div>
            <div class="card">
                <div class="table-filter">
                    <div>
                        <ul class="table-filter-list">
                            <li>
                                <p class="table-filter-link link-active">All</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div>
                    <div>
                        <form method="post" action="{{ route('portfolio.update', $portfolio->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="title" class="col-form-label">Title:</label>
                                    <input type="text" name="title" class="form-control" value="{{ $portfolio->title }}">
                                </div>


                                <div class="mb-3">
                                    <label for="description" class="col-form-label">Description:</label>
                                    <textarea class="form-control" name="description">{{ $portfolio->description }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="title" class="col-form-label">Portfolio Link:</label>
                                    <input type="text" name="porfolio_link" class="form-control" value="{{ $portfolio->porfolio_link }}">
                                </div>

                                <div class="card">
                                    <label for="portfolio_image">Portfolio Image</label>
                                    
                                <img id="imageshow"
                                    src="{{ $portfolio && $portfolio->portfolio_image ? asset('storage/'.$portfolio->portfolio_image) : 'https://via.placeholder.com/120x120?text=No+Image' }}"
                                    alt="Portfolio Image"
                                    width="120"
                                    class="mb-3 rounded border">

                                    <input type="file" class="form-control" name="portfolio_image" id="imagestore" accept="image/*">
                                </div>
                        </div>
                        <div>
                            <a href="{{ route('portfolio') }}" class="btn btn-primary">Back</a>
                            <button type="submit" class="btn btn-success float-end">Update</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>


            <script>
                document.getElementById('imagestore').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('imageshow').setAttribute('src', event.target.result);
                        }
                        reader.readAsDataURL(file);
                    }
                });
            </script>
            </div>

        </section>

    </main>
    <script src="/assets/js/admin.js"></script>
</body>

</html>