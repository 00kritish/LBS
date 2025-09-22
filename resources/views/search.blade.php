@extends('layout')

@section('search')

<div class="discover-items">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <div class="section-heading">
            <h2>Discover Some Of Our <em>Items</em>.</h2>
          </div>
        </div>
        <div class="col-lg-7">
          <form id="search-form" name="gs" method="GET" role="search" action="{{url('search')}}">
            <div class="row">
              <div class="col-lg-4">
                <fieldset>
                    <input type="text" name="search" class="searchText" placeholder="Type Something..." autocomplete="on">
                </fieldset>
              </div>
              <div class="col-lg-2">                        
                <fieldset>
                    <button class="main-button">Search</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="currently-market">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="section-heading">
              <div class="line-dec"></div>
              <h2><em>Books</em> for {{$title}}</h2>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="filters">
              <ul>
                <li data-filter="*" class="active">All Books</li>
              </ul>
            </div>
          </div>

          <div class="col-lg-12">
            <div class="row grid">
              @if($results->isEmpty())
                <div class="col-12">
                  <h3 >No results found for your search. Please try again with different keywords.</h3>
                </div>
              @else
                @foreach($results as $data)
                  <div class="col-lg-6 currently-market-item all msc" style="width:30em; height 20em">
                    <div class="item">
                      <div class="left-image">
                        <img src="{{asset('upload/images/'.$data->image)}}" alt="" style="border-radius: 20px; min-width: 195px;">
                      </div>
                      <div class="right-content">
                        <h4>{{$data->title}}</h4>
                        <span class="author">
                          <img src="{{asset('frontendasset/images/kritish.png')}}" alt="" style="max-width: 50px; border-radius: 50%;">
                          <h6>{{ $data->author_name ?? 'Unknown Author' }}</h6>
                        </span>
                        <div class="line-dec"></div>
                        <span class="bid">
                          Current Available<br><strong>{{$data->quantity}}</strong><br> 
                        </span>
                        <span class="ends">
                          Total<br><strong>{{$data->price}}</strong><br>
                        </span>
                        <div class="text-button" style="background:#7453fc; border-radius:5px;padding:12px">
                          <a href="{{url('book/'.$data->id.'/'.$data->slug)}}" style="color:white;text-decoration:none">View Item Details</a>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
</div>

@endsection
