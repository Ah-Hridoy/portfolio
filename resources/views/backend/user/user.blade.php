@include('layouts.head')

<body>

    @include('layouts.header')

    @include('layouts.sidebar')

    <main>
        <!--==================== ABOUT ====================-->
        <section class="about" id="about">
            <div class="titlebar">
                <h1>User</h1>
            </div>
            <table class="table">
                <thead>
                    
                    
                    <tr>
                        <th scope="col">Serial</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Action</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $key=>$user)
                   
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                    <td class="d-flex gap-2">
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST">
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
</body>

</html>