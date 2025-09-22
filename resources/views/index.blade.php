@extends('layout')
@section('index')

  
<!-- ***** Main Banner Area Start ***** -->
  <div class="main-banner">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 align-self-center">
          <div class="header-text">
            <h6>Library System</h6>
            <h2>Take, Return &amp; Collect The Books.</h2>
            <p>Book-Nest Library System is a modern and user-friendly system designed to simplify library management and improve access to books and resources.
              Library aims to provide a seamless experience for both librarians and readers.</p>
            <div class="buttons">
              <div class="border-button">
                    <a href="{{ url('explore') }}">Explore Top Books</a>
              </div>
              <div class="main-button">
                <a href="https://youtube.com/templatemo" target="_blank">Watch Our Videos</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5 offset-lg-1">
          <div class="owl-banner owl-carousel">
            <div class="item">
              <img src="frontendasset/images/banner.png" alt="">
            </div>
            <div class="item">
              <img src="frontendasset/images/banner2.png" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ***** Main Banner Area End ***** -->


  <!-- Book section-->
<div class="categories-collections">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="categories">
            <div class="row">
              <div class="col-lg-12">
                <div class="section-heading">
                  <div class="line-dec"></div>
                  <h2>Browse Through Book <em>Categories</em> Here.</h2>
                </div>
              </div>
              @foreach($CategoryList as $data)
              <div class="col-lg-2 col-sm-6">
                <div class="item">
                 
               <a href="{{asset('categories/'.$data->id)}}" class="text-white fs-5">{{$data->name}}</a>   
                  
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>

  <div class="currently-market">
    <div class="container">
      <div class="row">
        <div class="col-lg-6">
          <div class="section-heading">
            <div class="line-dec"></div>
            <h2><em>Items</em> Currently In The Book-Nest.</h2>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="filters">
            <ul>
              <li data-filter="*"  class="active">All Books</li>
           
            </ul>
          </div>
        </div>

        <div class="col-lg-12">
          <div class="row grid">
            @foreach($books as $data)
            <div class="col-lg-6 currently-market-item all msc" style="width:30em; height 20em">
              <div class="item">
                <div class="left-image">
                  <img src="{{asset('upload/images/'.$data->image)}}" alt="" style="border-radius: 20px; min-width: 195px;">
                </div>
                <div class="right-content">
                  <h4>{{$data->title}}</h4>
                  <span class="author">
                    <img src="{{asset('frontendasset/images/kritish.png')}}" alt="" style="max-width: 50px; border-radius: 50%; object-fit:cover;">
                    <h6>{{$data->author->author}}</h6>
                  </span>
                  <div class="line-dec"></div>
                  <span class="bid">
                    Current Available<br><strong>{{$data->quantity}}</strong><br> 
                  </span>
                  <span class="ends">
                    Price<br><strong>{{$data->price}}</strong><br>
                  </span>
                  <div class="text-button" style="background:#7453fc; border-radius:5px;padding:12px">
                    <a href="{{url('book/'.$data->id.'/'.$data->slug)}}" style="color:white;text-decoration:none">View Item Details</a>
                  </div>
                </div>
              </div>
            </div>
            
              @endforeach
           

          </div>
        </div>
      </div>
    </div>
  </div>

@endsection