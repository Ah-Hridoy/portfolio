@include('layouts.head')

<body>

    @include('layouts.header')

    @include('layouts.sidebar')

    <main>
        <!--==================== ABOUT ====================-->
        <section class="about" id="about">
            <div class="titlebar">
                <h1>Message</h1>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Serial</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Contract Number</th>
                        <th scope="col">Description</th>
                        <th scope="col">Time</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                   @foreach ($contracts as $key=>$contract)
                    <tr>
                        <td>{{$key+1}}</td>
                        <td>{{ $contract->name }}</td>
                        <td>{{ $contract->email }}</td>
                        <td>{{ $contract->contract_number }}</td>
                        <td>{{ $contract->description }}</td>
                        <td>{{ $contract->created_at }}</td>
                        
                        

                        
                        <td class="d-flex gap-2">
                           

                            <form action="{{ route('message.destroy', $contract->id) }}" method="POST">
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