@extends('layout.master')

@section('content')
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Employee</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{route('home')}}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Employee</li>
                    </ol>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container">
            <div class="card card-primary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header">
                    <div class="card-title">Edit</div>
                </div>
                <!--end::Header-->
                <!--begin::Form-->
                <form method="POST" action="{{route('employees.update',$employee->id)}}">
                    @csrf
                    @method('PUT')
                    <!--begin::Body-->
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name" value="{{$employee->name}}" required />
                            @error("name")
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input
                                type="text"
                                class="form-control"
                                id="address"
                                name="address" value="{{$employee->address}}" required />
                            @error("address")
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input
                                type="number"
                                min="0"
                                max="100"
                                class="form-control"
                                id="age"
                                name="age" value="{{$employee->age}}" required />
                            @error("age")
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" id="gender" name="gender">
                                <option value="male" {{$employee->gender=="male"?"selected":""}}>Male</option>
                                <option value="female" {{$employee->gender=="female"?"selected":""}}>Female</option>
                            </select>
                            @error("gender")
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="admin_id" class="form-label">admin Name</label>
                            <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" id="admin_id" name="admin_id">
                                @foreach($admins as $adm)
                                <option value="{{$adm->id}}" {{ $employee->admin_id == $adm->id ? 'selected' : '' }}>{{$adm->name}}</option>
                                @endforeach
                            </select>
                            @error("admin_id")
                            <p class="text-danger">{{$message}}</p>
                            @enderror
                        </div>
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                    <!--end::Footer-->
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Row-->
    </div>
    <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
@endsection