@extends('layout')

<title>Request for Books</title>

@section('request')

<style>
    .req {
        color: white;
        margin-top: 60px;
    }
</style>

<div class="item-details-page">
     @if(session('message'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('message') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Request List Start -->
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-12">
                <div class="site-blocks-table">
                    <table class="table">
                        <thead style="border-bottom: 2px solid white">
                            <tr>
                                <th class="req">Image</th>
                                <th class="req">Book</th>
                                <th class="req">Author</th>
                                <th class="req">Status</th>
                                <th class="req">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($RequestItem as $data)
                            <tr>
                                <td class="book-thumbnail" style="width:6em;">
                                    <img src="{{ asset('upload/images/' . $data->image) }}" alt="Image" class="img-fluid" style="width:100%; object-fit:contain;">
                                </td>
                                <td class="book-name">
                                    <h2 class="h5 text-white">{{ $data->title }}</h2>
                                </td>
                                <td class="author-name">
                                    <h2 class="h5 text-white">{{ $data->author_name }}</h2>
                                </td>
                                <td class="text-white">{{ $data->borrow_status }}</td>

                                @if($data->borrow_status == 'Approved')
                                <td>
                                   <a href="{{ url('return-book/' . $data->borrow_id) }}" class="btn btn-success">Return</a>
                                </td>
                                @elseif(in_array($data->borrow_status, ['Returned', 'Cancelled']))
                                <td class="text-white">Not allowed</td>
                                @else
                                <td>
                                    <a href="{{ url('cancel/' . $data->borrow_id) }}" class="btn btn-warning">Cancel</a>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="row">
            <div class="col-md-6">
                <a href="{{ url('/') }}">
                    <button class="btn btn-outline-black btn-sm btn-block">Return To Home</button>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
