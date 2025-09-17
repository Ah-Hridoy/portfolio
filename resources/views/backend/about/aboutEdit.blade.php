@include('layouts.head')

<body>

    @include('layouts.header')

    @include('layouts.sidebar')
    <main>

        <!--==================== SERVICES ====================-->
        <section class="services" id="services">
            <div class="titlebar">
                <h1>Services</h1>
                <a href="{{ route('about') }}" class="btn btn-primary">Back</a>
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
                        <form method="post" action="{{route('about.update', $about->id)}}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="name" class="col-form-label">Name:</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $about->name }}">
                                @error('name')

                                <div class="text-danger">{{ $message }}</div>

                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="title" class="col-form-label @error('name') is-invalid @enderror">Title:</label>
                                <input type="text" name="title" class="form-control" value="{{ $about->title }}">
                                @error('name')

                                <div class="text-danger">{{ $message }}</div>

                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="sub_title" class="col-form-label">Sub Title:</label>
                                <input type="text" name="sub_title" class="form-control" value="{{ $about->sub_title }}">
                                @error('sub_title')

                                <div class="text-danger">{{ $message }}</div>

                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="col-form-label">Description:</label>
                                <textarea class="form-control" name="description">{{ $about->description }}</textarea>
                                @error('sub_title')

                                <div class="text-danger">{{ $message }}</div>

                                @enderror
                            </div>
                            <div class="card">
                                <label for="profile_image">Profile Picture</label>
                                <img id="imagePreview"
                                    src="{{ $about && $about->profile_image ? asset('storage/'.$about->profile_image) : 'https://via.placeholder.com/120x120?text=No+Image' }}"
                                    alt="Portfolio Image"
                                    width="120"
                                    class="mb-3 rounded border">

                                <input type="file" class="form-control" name="profile_image" id="imageInput" accept="image/*">
                                @error('sub_title')

                                <div class="text-danger">{{ $message }}</div>

                                @enderror
                                <label for="picture_2">Picture 2</label>

                                <img id="imageshow"
                                    src="{{ $about && $about->picture_2 ? asset('storage/'.$about->picture_2) : 'https://via.placeholder.com/120x120?text=No+Image' }}"
                                    alt="Portfolio Image"
                                    width="120"
                                    class="mb-3 rounded border">

                                <input type="file" class="form-control" name="picture_2" id="imagestore" accept="image/*">

                                <label for="cv" class="col-form-label">CV</label><br>

                                {{-- পুরনো CV লিঙ্ক --}}
                                @if($about->cv)
                                <a href="{{ asset('storage/'.$about->cv) }}" target="_blank" id="oldCvLink">View CV</a>
                                @endif

                                {{-- নতুন PDF আপলোড ইনপুট --}}
                                <input type="file" class="form-control mt-2" name="cv" id="cvInput" accept="application/pdf">



                                <div class="float-end mt-4">
                                    <a href="{{ route('about') }}" class="btn btn-primary me-3">Back</a>
                                    <button type="submit" class="btn btn-success float-end">Update</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>


            <script>
                document.getElementById('imageInput').addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            document.getElementById('imagePreview').setAttribute('src', event.target.result);
                        }
                        reader.readAsDataURL(file);
                    }
                });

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