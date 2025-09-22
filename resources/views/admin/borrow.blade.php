@extends('admin.layout')

@section('admin.borrow')
<div class="overflow" style="overflow:scroll">
  <table class="table">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('rejected'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{ session('rejected') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      {{ session('warning') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <thead>
      <tr>
        <th>ID No.</th>
        <th>User ID</th>
        <th>Title</th>
        <th>Status</th>
        <th>Author</th>
        <th>Image</th>
        <th>Approved Date</th>
        <th>Returned Date</th>
        <th>Fine</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      @foreach ($RequestItem as $data)
@php
    $fine = 0;
    $baseFine = 100;
    $dailyFine = 10;
    $gracePeriodDays = 7;

    if ($data->approved_date) {
        $approvedDate = \Carbon\Carbon::parse($data->approved_date)->timezone('Asia/Kathmandu');
        $now = \Carbon\Carbon::now('Asia/Kathmandu');
        $daysBorrowed = $approvedDate->diffInDays($now); 

        if ($daysBorrowed > $gracePeriodDays) {
            $extraDays = $daysBorrowed - $gracePeriodDays;
            $fine = $baseFine + ($extraDays * $dailyFine);
        }
    }
@endphp

      <tr>
        <td>{{ $data->borrow_id }}</td>
        <td>{{ $data->user_id }}</td>
        <td>{{ $data->title }}</td>
        <td>{{ $data->borrow_status }}</td>
        <td>{{ $data->author_name }}</td>
        <td width="50%">
          <img src="{{ asset('upload/images/' . $data->image) }}" style="width:50px;height:50px" alt="Book Image">
        </td>

        <td>
          @if($data->approved_date)
            {{ \Carbon\Carbon::parse($data->approved_date)->format('Y-m-d H:i') }}
          @else
            <span class="text-muted">Not Approved</span>
          @endif
        </td>

        <td>
          @if($data->returned_date)
            {{ \Carbon\Carbon::parse($data->returned_date)->format('Y-m-d H:i') }}
          @else
            <span class="text-muted">Not Returned</span>
          @endif
        </td>

        <td class="{{ $fine > 0 ? 'bg-warning-subtle text-danger fw-bold' : 'bg-success-subtle text-success' }}">
          @if($data->returned_date)
            <span class="{{ $fine > 0 ? 'text-danger fw-bold' : 'text-success' }}">
              {{ $fine > 0 ? 'Fine: Rs. ' . $fine : 'No fine' }}
            </span>
          @else
            <span class="text-muted">
              Not Returned Yet<br>
              @if($fine > 0)
                Current Fine: Rs. {{ $fine }}
              @else
                No fine so far
              @endif
            </span>
          @endif
        </td>

        <td>
          <div class="btn-group" role="group" aria-label="Basic mixed styles example">
            @if(in_array($data->borrow_status, ['Returned']) && is_null($data->returned_date))
              <a href="{{ url('admin/returned', $data->borrow_id) }}" onclick="return confirm('Confirm the book has been returned?');">
                <button type="button" class="btn btn-warning">Returned</button>
              </a>
            @elseif(!is_null($data->returned_date))
              <button type="button" class="btn btn-danger" disabled>
                Returned on {{ \Carbon\Carbon::parse($data->returned_date)->format('Y-m-d H:i') }}
              </button>
            @endif

            @if(!in_array($data->borrow_status, ['Returned', 'Approved']))
              <a href="{{ url('admin/approved', $data->borrow_id) }}">
                <button type="button" class="btn btn-success">Approved</button>
              </a>
            @endif

            @if(in_array($data->borrow_status, ['Returned', 'Cancelled', 'Approved']))
              <a href="{{ url('admin/borrow-delete', $data->borrow_id) }}" onclick="return confirm('Are you sure you want to delete this borrow record?')">
                <button type="button" class="btn btn-danger">Delete Record</button>
              </a>
            @endif
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
