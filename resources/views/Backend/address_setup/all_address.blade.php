@extends('admin.admin_dashboard')

@section('main-content')

<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Tables</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a href="{{route('add.office.address')}}" class="btn btn-primary">Add Address</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Office Name</th>
                                <th>Office Address</th>
                                <th>Email Address</th>
                                <th>Email Address 2</th>
                                <th>Phone Number</th>
                                <th>Telephone Number</th>
                                <th>Days</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key=>$item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->office_name }}</td>
                                    <td>{{ $item->office_address }}</td>
                                    <td>{{ $item->email_address }}</td>
                                    <td>{{ $item->email_address2 }}</td>
                                    <td>{{ $item->phone_number }}</td>
                                    <td>{{ $item->telephone_phone_number }}</td>
                                    <td>{{ $item->days }}</td>
                                    <td>{{ $item->start_time }}</td>
                                    <td>{{ $item->end_time }}</td>
                                    <td>
                                        <a href="{{ route('edit.office.address',$item->id) }}" class="btn btn-info">Edit</a>
                                        <a href="{{ route('delete.office.address',$item->id) }}" class="btn btn-danger" id="delete">Delete</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>SL</th>
                                <th>Office Name</th>
                                <th>Office Address</th>
                                <th>Email Address</th>
                                <th>Email Address 2</th>
                                <th>Phone Number</th>
                                <th>Telephone Number</th>
                                <th>Days</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
