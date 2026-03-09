<form id="addMembershipForm" class="container mt-4 p-4 bg-light rounded shadow">
    @csrf
    <div class="mb-3">
                <label class="form-label d-block">User Type</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input userTypeToggle" type="radio" name="user_type" id="newUser" value="new" checked>
                    <label class="form-check-label" for="newUser">New User</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input userTypeToggle" type="radio" name="user_type" id="existingUser" value="existing">
                    <label class="form-check-label" for="existingUser">Existing User</label>
                </div>
                </div>
    <!-- User Information -->
    <div class="mb-3" id="existingUserSection" style="display: none;">
            <label class="form-label">Select Existing User</label>
            <select id="userSelect" name="existing_user_id" class="form-control getUserDetails"></select>
        
            </div>
    <div class="card mb-4">
       <div class="card-header  text-white" style="background: #00315c">
            <h5 class="mt-10" style="color: #fcfeff">User Details</h5>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-6">
                <label class="required form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" placeholder="Enter First Name" required>
            </div>
            <div class="col-md-6">
                <label class="required form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" placeholder="Enter Last Name" required> 
            </div>
            <div class="col-md-6">
                <label class="required form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>
            <div class="col-md-6">
                <label class="required form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
                <span class="text-danger error-text username_error"></span>
            </div>

            <div class="col-md-6" id="password_div">
                <label class="required form-label">Password</label>
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control"
                        placeholder="Enter Password"
                        required
                        pattern="^(?=.[A-Z])(?=.*[!@#$%^&*()_+{}\[\]:;'<>,.?/~`|\\-])[A-Z][A-Za-z0-9!@#$%^&*()_+{}\[\]:;'<>,.?/~`|\\-]{7,}$" value="Scchs@12345">
                    
                    <!-- Eye Button -->
                    <button type="button" class="btn btn-outline-secondary bg-secondary" onclick="togglePassword('password', this)">
                       <i class="fa fa-eye-slash"></i>
                    </button>
                </div>

                <small class="text-danger">
                    Password must start with a capital letter, include a special character, and be at least 8 characters long
                </small>
                <span class="text-danger error-text password_error"></span>
            </div>
            <div class="col-md-6">
                <label class="required form-label">Mobile Number</label>
                {{-- <input type="text" name="mobile_number" class="form-control" placeholder="Enter Mobile Number" maxlength="10" required> --}}
                <input type="tel" id="phone" class="form-control" name="mobile_number" placeholder="(123) 456-7890" maxlength="14" required>
            </div>
        </div>
    </div>


    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="mt-10">Address Details</h5>
        </div>
        <div class="card-body row g-3">
           

           
            
     <div class="row" id="new_user">
         <div class="col-md-6">
                <label class="required form-label">Country</label>
                {{-- <input type="text" name="country" class="form-control" placeholder="Enter Country"  value="United States of America" readonly> --}}
                <select id="country" name="new_user_country" class="form-control">
                    <option value="">Select Country</option>
                </select>
            </div>
              <div class="col-md-6 ">
                  <label class="required form-label">State</label>
                  <select id="state" name="new_user_state" class="form-control" >
                      <option value="">Select State</option>
                  </select>
              </div>
              <div class="col-md-6 mt-4">
                  <label class="required form-label">City</label>
                  <select id="city" name="new_user_city" class="form-control" >
                      <option value="">Select City</option>
                  </select>
              </div>

              <div class="col-md-6 mt-4">
                    <label class="required form-label">Postal Code</label>
                    <input type="text" 
                        name="new_user_postal_code" 
                        class="form-control"  
                        placeholder="Enter Postal Code" 
                        
                        >
                    <span class="text-danger error-text postal_code_error"></span>
                    <small class="text-danger">
                    (e.g., 12345 or 12345-6789)
                </small>
                </div>
          </div>

           

          <div class="row" id="old_user" style="display: none;">
              <div class="col-md-6 ">
                  <label class="required form-label">Country</label>
                  <input type="text" name="country" class="form-control" >
              </div>
              <div class="col-md-6 ">
                  <label class="required form-label">State</label>
                  <input type="text" name="state" class="form-control" >
              </div>
              <div class="col-md-6  mt-4">
                  <label class="required form-label">City</label>
                   <input type="text" name="city" class="form-control" >
              </div>
              <div class="col-md-6  mt-4">
                    <label class="required form-label">Postal Code</label>
                    <input type="text" 
                        name="postal_code" 
                        class="form-control"  
                        placeholder="Enter Postal Code" 
                        
                        >
                    <span class="text-danger error-text postal_code_error"></span>
                    <small class="text-danger">
                    (e.g., 12345 or 12345-6789)
                </small>
                </div>
          </div>


            
                
            <div class="col-md-12">
                <label class="required form-label">Address</label>
                <textarea  id="" class="form-control" name="address"  placeholder="Enter Address" required></textarea>
                
            </div>
            
        </div>
    </div>

    <!-- Membership Information -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mt-10">Membership Details</h5>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="required form-label">Membership Plan</label>
                <select name="membership_plan_id" id="membership_plan_id"  class="form-select planDetail" required>
                    <option value="">-- Select Plan --</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}" data-is-lifetime="{{ $plan->is_lifetime ? '1' : '0' }}"> {{ $plan->name }}</option>
                    @endforeach 
                </select>
            </div>
            <div class="col-md-4" >
                <label class="required form-label">Start Date</label>
                <input type="text" name="start_date" id="start_date_picker" class="form-control" placeholder="MM-DD-YYYY" required autocomplete="off" >
            </div>
            <div class="col-md-4" id="end_date_div">
                <label class="required form-label">End Date</label>
                <input type="text" name="end_date" id="end_date_picker" class="form-control" placeholder="MM-DD-YYYY" autocomplete="off">
            </div>
           
            <div class="col-md-4 d-none" >
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Active</option>
                   
                </select>
            </div>
        </div>
    </div>

    <!-- Payment Information -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mt-10">Payment Details</h5>
        </div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <label class="required form-label">Payment Type</label>
                <select name="payment_gateway" id="payment_gateway" class="form-select">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="check">Check</option>
                    <option value="comp">Comp</option>
                </select>
            </div>
        
            <div class="col-md-4 payment-field" id="cash_amount_field">
                <label class="required form-label">Cash Amount</label>
                <input type="text" name="cash_amount" class="form-control" placeholder="Enter Amount"  autocomplete="off">
            </div>

            <div class="col-md-4 payment-field d-none" id="card_number_field">
                <label class="required form-label">Card Number</label>
                <input type="text" name="card_number" class="form-control" placeholder="Enter Last 4 Digits" maxlength="4" >
            </div>

            <div class="col-md-4 payment-field d-none" id="card_amount_field">
                <label class="required form-label">Card Amount</label>
                <input type="text" name="card_amount" class="form-control" placeholder="Enter Amount"  autocomplete="off">
            </div>

            <div class="col-md-4 payment-field d-none" id="check_number_field">
                <label class="required form-label">Check Number</label>
                <input type="text" name="check_number" class="form-control" placeholder="Enter Check Number" maxlength="16" autocomplete="off">
            </div>
            <div class="col-md-4 payment-field d-none" id="check_date_field"> 
                    <label class="required form-label">Check Date</label>
                    <input type="date" name="check_date" id="check_date" class="form-control" autocomplete="off">
            </div>
            <div class="col-md-4 payment-field d-none" id="check_amount_field"> 
                    <label class="required form-label">Check Amount ($)</label>
                    <input type="text" name="check_amount" class="form-control" placeholder="Enter Check Amount ($)" autocomplete="off">
            </div>
            <div class="col-md-4 paid_at_div">
                <label class="required form-label">Membership Price ($)</label>
                <input type="number" name="amount" class="form-control" placeholder="Membership Price ($)" readonly>
            </div>

            <div class="col-md-4" id="div_toward_donation">
                <label class="form-label">Toward Donation ($)</label>
                <input type="text" name="toward_donation" id="toward_donation" class="form-control" placeholder="Enter Toward Donation Amount($)" autocomplete="off" >
            </div>

            <div class="col-md-4" id="div_toward_event">
                <label class="form-label">Toward Event ($)</label>
                <input type="text" name="toward_event" id="toward_event" class="form-control" placeholder="Enter Toward Event Amount($) " autocomplete="off" >
            </div>

            <div class="col-md-4" id="div_toward_store">
                <label class="form-label">Toward Store ($)</label>
                <input type="text" name="toward_store" id="toward_store" placeholder="Enter Toward Store Amount($)" class="form-control" autocomplete="off" >
            </div>

            <div class="col-md-4" id="div_miscellaneous">
                <label class="form-label">Miscellaneous ($)</label>
                <input type="text" name="miscellaneous" id="miscellaneous" placeholder="Enter Miscellaneous Amount($)" class="form-control" autocomplete="off" >
            </div>
            
            <div class="col-md-4 paid_at_div" id="">
                <label class="required form-label">Paid On</label>
                <input type="text" name="paid_at" id="paid_at" class="form-control" autocomplete="off" placeholder="MM-DD-YYYY" required>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="required mt-10">Notes</h5>
        </div>
        <div class="card-body row">
            <div class="col-md-12">
                
                <textarea  id="" class="form-control" name="admin_notes" cols="10" rows="5" placeholder="Enter Notes" required></textarea>
                
            </div>
        </div>
    </div>

    <!-- Submit -->
    <div class="text-center">
        <button type="submit" class="btn btn-primary px-5">💾 Save</button>
    </div>
</form>
