<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')
<body>
    <!-- WRAPPER -->
	<div id="wrapper">
		<div class="vertical-align-wrap">
			<div class="vertical-align-middle">
				<div class="auth-box ">
					<div class="left">
						<div class="content">
							<div class="header">
							<a><font size="6">Restoran Pak Broto</font></a>
								<p class="lead">Login to your account</p>
							</div>
							<form method="POST" action="{{ route('login') }}">
                                @csrf
								<div class="form-group">
									<label for="signin-email" class="control-label sr-only">Email</label>
									<input type="email" class="form-control @error('email') is-invalid @enderror" id="signin-email" name="email" placeholder="Email">

                                    @error('email')
                                        <span class="invalid-feedback" role="alert" style="color: red">
                                            {{ $message }}
                                        </span>
                                    @enderror
								</div>
								<div class="form-group">
									<label for="signin-password" class="control-label sr-only">Password</label>
									<input type="password" class="form-control @error('password') is-invalid @enderror" id="signin-password" name="password" placeholder="Password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert" style="color: red">
                                            {{ $message }}
                                        </span>
                                    @enderror
								</div>
								<div class="form-group clearfix">
									<label class="fancy-checkbox element-left">
                                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
										<span>Remember me</span>
									</label>
								</div>
								<button type="submit" class="btn btn-primary btn-lg btn-block">LOGIN</button>
							</form>
						</div>
					</div>
					<div class="right">
						<div class="overlay"></div>
						<div class="content text">
							<h1 class="heading">Restoran Pak Broto</h1>
							<p>by IF-10K Kelompok RPL 1</p>
						</div>
					</div>
					<div class="clearfix"></div>
				</div>
			</div>
		</div>
	</div>
	<!-- END WRAPPER -->
</body>
</html>

