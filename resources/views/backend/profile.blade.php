<!DOCTYPE html>
<html lang="en">

<!-- <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="/assets/css/admin.css" />
    <title>Web Admin </title>

</head> -->
@include('layouts.head')
<body>

    @include('layouts.header')
    
    @include('layouts.sidebar')  
    <main>
        <div class="main-content">
            <!--==================== ABOUT ====================-->
            <section class="about" id="about">
                <div class="titlebar">
                    <h1>My Profile</h1>
                    <button>Save Changes</button>
                </div>
                <div class="card-wrapper">
                    <div class="wrapper_left">
                        <div class="card">
                            <label>Full Name</label>
                            <input type="text">

                            <label>Email</label>
                            <input type="email" />

                            <label>Experience (optional)</label>
                            <textarea cols="10" rows="5"></textarea>

                            <label>Password (leave blank if you don't want to change)</label>
                            <input type="password" />
                        </div>
                    </div>
                    <div class="wrapper_right">
                        <div class="card">
                            <img src="img/avatar.jpg" alt="" class="avatar_img">
                            <input type="file">
                        </div>
                    </div>
                </div>

                <div class="titlebar">
                    <h1></h1>
                    <button>Save Changes</button>
                </div>
            </section>
        </div>
    </main>
    <script src="/assets/js/admin.js"></script>
</body>

</html>