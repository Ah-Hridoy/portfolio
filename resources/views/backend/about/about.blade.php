@include('layouts.head')

<body>

    @include('layouts.header')

    @include('layouts.sidebar')

    <main>
        <!--==================== ABOUT ====================-->
        <section class="about" id="about">
            <div class="titlebar">
                <h1>About Me</h1>
                <button class="secondary" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@getbootstrap">Create</button>
            </div>

            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">New message</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="post" action="{{route('about.store')}}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="name" class="col-form-label">Name:</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" name="name">
                                    @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="col-form-label">Title:</label>
                                    <input type="text" name="title" class="form-control" value="">
                                </div>
                                <div class="mb-3">
                                    <label for="sub_title" class="col-form-label">Sub Title:</label>
                                    <input type="text" name="sub_title" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="col-form-label">Description:</label>
                                    <textarea class="form-control" name="description"></textarea>
                                </div>
                                <div class="card">
                                    <label for="profile_image">Profile Picture</label>
                                    <input type="file" name="profile_image" id="profile_image">

                                    <label for="picture_2">Picture 2</label>
                                    <input type="file" name="picture_2" id="picture_2">

                                    <label for="cv">CV</label>
                                    <input type="file" name="cv" id="cv" accept=".pdf">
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
                        <th scope="col">Name</th>
                        <th scope="col">Title</th>
                        <th scope="col">Sub Title</th>
                        <th scope="col">Description Title</th>
                        <th scope="col">Profile Picture</th>
                        <th scope="col">Picture 2</th>
                        <th scope="col">CV</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profiles as $key=>$profile)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $profile->name }}</td>
                        <td>{{ $profile->title }}</td>
                        <td>{{ $profile->sub_title}}</td>
                        <td>{{ $profile->description }}</td>
                        <td>
                            <img src="{{ asset('storage/'.$profile->profile_image) }}"
                                width="80" height="80"
                                style="object-fit: cover; border-radius: 8px;">


                        </td>

                        <td>
                            <img src="{{ asset('storage/'.$profile->picture_2) }}"
                                width="80" height="80"
                                style="object-fit: cover; border-radius: 8px;">
                        </td>
                        <td>
                            <a href="{{ asset('storage/'.$profile->cv) }}" target="_blank">View CV</a>
                        </td>
                        <td class="d-flex gap-2">
                            <a class="btn btn-success" href="{{ route('about.edit', $profile->id) }}">edit</a>

                            <form action="{{ route('about.destroy', $profile->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" onclick="return confirm('Are you Confirm to Delete?')">Delete</button>
                            </form>


                        </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>



            </div>
            </div>

        </section>

    </main>
    <script src={{asset("/assets/js/admin.js")}}></script>
</body>

</html>