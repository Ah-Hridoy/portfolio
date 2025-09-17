@include('layouts.head')
<body>
    @include('layouts.header')

    @include('layouts.sidebar')

    <main>

        <!-- Overview Page -->
        <section class="overview" id="overview">
            <div class="overview_left">
                <div class="titlebar">
                    <h1 style="padding-left: 10px;">Overview Dashboard</h1>
                </div>

                <!-- TOP CARDS -->
                <div class="overview_cards ">
                    <div class="overview_cards-item card">
                        <div class="overview_data">
                            <p>About</p>
                            <span>{{ $total_about }}</span>
                        </div>
                        <div class="overview_link">
                            <span></span>
                            <a href="{{ route('about') }}">View about</a>
                        </div>
                    </div>
                    <div class="overview_cards-item card">
                        <div class="overview_data">
                            <p>Portfolio</p>
                            <span>{{ $total_portfolio }}</span>
                        </div>
                        <div class="overview_link">
                            <span></span>
                            <a href="{{ route('portfolio') }}">View Portfolio</a>
                        </div>
                    </div>
                    <div class="overview_cards-item card">
                        <div class="overview_data">
                            <p>Message</p>
                            <span>{{ $total_message }}</span>
                        </div>
                        <div class="overview_link">
                            <span></span>
                            <a href="{{ route('message') }}">View Message</a>
                        </div>
                    </div>
                    <div class="overview_cards-item card">
                        <div class="overview_data">
                            <p>User</p>
                            <span>{{ $total_user }}</span>
                        </div>
                        <div class="overview_link">
                            <span></span>
                            <a href="{{ route('user') }}">View User</a>
                        </div>
                        
                    </div>
                    
                    
                </div>
            </div>
        </section>

    </main>
    <script src="/assets/js/admin.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
                datasets: [{
                    label: '# of Votes',
                    data: [12, 19, 3, 5, 2, 3],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>