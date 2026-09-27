<x-navbar />


    
    <!-- Start Page Header -->
    <div class="page-header">
      <div class="container">
        <div class="row">
          <div class="col-md-12">            
            <div class="breadcrumb">
              <a href="#"><i class="icon-home"></i> Home</a>
              <span class="crumbs-spacer"><i class="fa fa-angle-double-right"></i></span>
              <span class="current">Register</span>
              <h2 class="entry-title">Register page</h2>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Page Header -->

    <!-- Start Content -->
    <div id="content">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-lg-6 col-lg-offset-3">
            <div class="login">
              <div class="login-form-container">
                <div class="login-text">
                  <h3>Register</h3>
                  <p>Please register using your account details below.</p>
                </div>
                
                @if ($errors->any())
                  <div class="alert alert-danger" style="margin-bottom: 20px;">
                    <ul style="margin: 0; padding-left: 20px;">
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                <!-- Register Form Start -->
                <form class="login-form" role="form" method="post" action="{{ route('register.store') }}">
                  @csrf
                  <div class="form-group">
                    <div class="controls">
                      <input type="text" class="form-control" placeholder="Username" name="name" value="{{ old('name') }}" required autofocus>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="controls">
                      <input type="email" class="form-control" placeholder="Email Address" name="email" value="{{ old('email') }}" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="controls">
                      <input type="password" class="form-control" placeholder="Password" name="password" required>
                    </div>
                  </div>
                  <div class="form-group">
                    <div class="controls">
                      <input type="password" class="form-control" placeholder="Confirm Password" name="password_confirmation" required>
                    </div>
                  </div>
                  <div class="button-box">
                    <button type="submit" class="btn btn-common log-btn" style="width: 100%;">Register</button>
                  </div>
                </form>                
                <!-- Register Form End -->
              </div>              
            </div>            
          </div>
        </div>
      </div>
    </div>
    <!-- End Content -->




    <x-footer />