@extends('admin.layouts.app')
@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">

            <!--begin::Toolbar-->
            <div class="flex flex-col">
                <div class="custom-app-toolbar ">
                    <div class="left">
                        <p>User Management</p>
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li>
                                <a href="#">New user</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!--end::Toolbar-->
            </div>
            <!--begin::Content -->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!--begin::Layout-->
                    <div class="d-flex flex-column ">
                        <form action="{{ route('admin.users.store') }}" method="POST">
                            @csrf
                            <div class="basic_information1">
                                <h3 class="ml-3">Basic Information</h3>
                                <div class="form_section rounded mt-8">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form_section_input">
                                                <label class="required block label1" for="">Full Name</label>
                                                <input class="form-control mt-2" placeholder="Enter the full name"
                                                    type="text" name="name" required>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row mt-6">
                                        <div class="col-md-12">
                                            <div class="form_section_input">
                                                <label class="required block label1" for="">E-mail</label>
                                                <input class="form-control mt-2" placeholder="Enter the Email"
                                                    type="email" name="email" required>
                                            </div>
                                            @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="roles_password basic_information1 mt-10">
                                <h3 class="ml-3">Roles and Password</h3>
                                <div class="form_section roles_password  rounded mt-8">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form_section_input">
                                                <label class="required block label1" for="">Roles</label>

                                                <select name="roles" id="roles"
                                                    class="form-control select2 mt-2  form-select" required>
                                                    <option value="">Select Role</option>
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role }}">{{ $role }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-6">

                                         <div class="col-md-6">
                                            <label class="required block label1" for="">New Password</label>
                                            <div class="input-group mt-2">
                                                <input type="password" class="form-control" placeholder="New Password"
                                                    name="password" id="password" required>
                                                <span class="input-group-text">
                                                    <i class="fa fa-eye-slash" id="togglePassword" style="cursor: pointer;"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="required block label1" for="">Confirm Password</label>
                                            <div class="input-group mt-2">
                                                <input type="password" class="form-control" placeholder="Confirm password"
                                                    name="confirm-password" id="confirmPassword" required>
                                                <span class="input-group-text">
                                                    <i class="fa fa-eye-slash" id="toggleConfirmPassword" style="cursor: pointer;"></i>
                                                </span>
                                            </div>
                                            @error('password')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="basic_information1 contact_information mt-10">
                                <h3 class="ml-3">Contact Information</h3>
                                <div class="form_section form_contact_section h-auto  rounded mt-8">

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form_section_input">
                                                <label class="required block label1">Phone</label>
                                                <input class=" form-control mt-2" placeholder="Enter Phone"
                                                    name="phone" type="text" required>
                                            </div>
                                            @error('phone')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="save_cancel d-flex justify-content-end gap-5 mt-5">
                                <a href="{{route('admin.users.index')}}" class="btn btn-outline"><span class="indicator-label"><- Cancel</span></a>

                                <button type="submit" class="btn btn-theme">
                                       <i class="fas fa-save"></i>
                                        Add User
                                    </button>
                            </div>

                        </form>
                    </div>

                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->

        </div>
        <!--end::Content wrapper-->
    </div>
    <script>
    // For New Password
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // For Confirm Password
    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const confirmPassword = document.querySelector('#confirmPassword');

    toggleConfirmPassword.addEventListener('click', function () {
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);

        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>
@endsection
