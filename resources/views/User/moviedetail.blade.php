@extends('User.navbar')

@section('user')
    
<div class="container mt-5 mb-5">
				<div class="transformers-box">
					<div class="row flexbox-center">
						<div class="col-lg-5 text-lg-left text-center">
							<div class="transformers-content">
								<img src="{{url('storage/movie/'.$data->image)}}" alt="about">
							</div>
						</div>
						<div class="col-lg-7">
							<div class="transformers-content">
								<h2>The Transformers</h2>
								<p>3D | Animation | Action | Sci-Fi</p>
								<ul>
									<li>
										<div class="transformers-left">
											Movie:
										</div>
										<div class="transformers-right">
											<a href="#">{{$data->title}}</a>
										</div>
									</li>
									<li>
										<div class="transformers-left">
											Category:
										</div>
										<div class="transformers-right">
											Stephen McFeely, Christopher Markus
										</div>
									</li>
									<li>
										<div class="transformers-left">
											SubCategory:
										</div>
										<div class="transformers-right">
											Joe Johnston
										</div>
									</li>
									<li>
										<div class="transformers-left">
											Time: 
										</div>
										<div class="transformers-right">
											{{$data->duration}} Hour
										</div>
									</li>
									<li>
										<div class="transformers-left">
											Release:
										</div>
										<div class="transformers-right">
											{{$data->release_date}}
										</div>
									</li>
									<li>
										<div class="transformers-left">
											Language:
										</div>
										<div class="transformers-right">
											{{$data->language   }}
										</div>
									</li>
									<li>
										<div class="transformers-left">
											Cinema:
										</div>
										<div class="transformers-right">
										{{$theater->name}}
										
											
										</div>
									</li>
									<li>
										<div class="transformers-left">
											Share:
										</div>
										<div class="transformers-right">
											<a href="#"><i class="icofont icofont-social-facebook"></i></a>
											<a href="#"><i class="icofont icofont-social-twitter"></i></a>
											<a href="#"><i class="icofont icofont-social-google-plus"></i></a>
											<a href="#"><i class="icofont icofont-youtube-play"></i></a>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<a href="{{route('booking',$data->id)}}" class="theme-btn"><i class="icofont icofont-ticket"></i> BUY TICKET</a>
				</div>
			</div>

@endsection