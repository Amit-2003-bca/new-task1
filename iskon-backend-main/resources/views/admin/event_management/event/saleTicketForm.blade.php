<!-- Add Donation Modal -->
<div class="modal fade" id="saleTicketModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title text-white">Sale Event Ticket</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="saleTicketForm">
        @csrf
        <div class="modal-body">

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
          <!-- Select Existing User -->
          <div class="mb-3" id="existingUserSection" style="display: none;">
            <label class="form-label">Select User Name</label>
            <select id="userSelect" name="existing_user_id" class="form-control getUserDetails"></select>
        
            </div>

          <!-- New User Fields -->
          <div id="newUserFields">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="required form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="required form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
              </div>
            </div>
        <div class="row">
            <div class="col-md-6 mb-3">
              <label class="required form-label">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label class="required form-label">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
          </div>
          </div>
        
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
                        name="new_postal_code" 
                        class="form-control"  
                        placeholder="Enter Postal Code" 
                        maxlength="10" 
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
                        maxlength="10" 
                        >
                    <span class="text-danger error-text postal_code_error"></span>
                    <small class="text-danger">
                    (e.g., 12345 or 12345-6789)
                </small>
                </div>
          </div>
          <div class="row">
          
            <div class="col-md-6 mb-3">
              <label class="required form-label">Phone</label>
              {{-- <input type="text" name="phone" class="form-control" 
                    maxlength="10" pattern="\d{10}" 
                    title="Please enter exactly 10 digits" required> --}}
                    <input type="tel" id="phone" class="form-control" name="phone" placeholder="(123) 456-7890" maxlength="14" required>
          </div>
          
          {{-- <div class="col-md-6">
                    <label class="required form-label">Postal Code</label>
                    <input type="text" 
                        name="postal_code" 
                        class="form-control"  
                        placeholder="Enter Postal Code" 
                        maxlength="10" 
                        required>
                    <span class="text-danger error-text postal_code_error"></span>
                    <small class="text-danger">
                    (e.g., 12345 or 12345-6789)
                </small>
                </div>
          </div> --}}

          {{-- <div class="row">
          <div class="col-md-6 mb-3">
            <label class="required form-label">State</label>
            <input type="text" name="state" class="form-control"  required>
          </div>
            <div class="col-md-6 mb-3">
            <label class="required form-label">City</label>
            <input type="text" name="city" class="form-control"  required>
          </div>
          </div> --}}


          
          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address1" class="form-control"></textarea>
          </div>

          <!-- Common Donation Fields -->
         
        
          
        </div>
<div class="card mb-4">
        <div class="card-header bg-secondary text-dark">
            <h5 class="mt-10">Event Detail</h5>
        </div>
        <div class="card-body row g-3">
          <div class="row">
            <div class="col-md-6 mb-3">
            <label class="form-label">Select Event</label>
            <select name="event_id" class="form-control getEventDetails" id="eventSelect">
                <option value="">-- Select Event --</option>
                @foreach($events as $data)
                <option value="{{ $data->id }}">{{ $data->title }}</option>
                @endforeach
            </select>
            </div>
            
          <div class="col-md-6 mb-3">
            <label class="form-label">Available Ticket</label>
            <input type="text" id="availability" name="availability" class="form-control"   readonly>
          </div>
          </div>

          <div class="row">
          
            <div class="col-md-6 mb-3">
            <label class="required form-label">Ticket QTY</label>
            <input type="number" id="qty" name="qty" class="form-control" min="1" value="1">
          </div>
          <div class="col-md-6 mb-3">
            <label class="required form-label">Ticket Amount</label>
            <input type="text" name="price" class="form-control"  required readonly>
          </div>
          </div>
             
            </div>
    </div>
        <!-- Payment Information -->
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mt-10">Payment Details</h5>
        </div>
        <div class="card-body row g-3">
             <div class="row">
          {{-- <div class="col-md-6 mb-3">
            <label class="form-label">Donation Amount *</label>
            <input type="number" name="donation_amount" class="form-control" min="0" required>
          </div> --}}

          <div class="col-md-6 mb-3">
                <label class="form-label">Total Amount</label>
                <input type="text" name="total_amount" class="form-control" readonly>
                </div>

                <div class="col-md-6 mb-3">
                <label class="required form-label">Paid On </label>
                <input type="text" name="paid_at" id="paid_at" class="form-control" autocomplete="off" placeholder="MM-DD-YYYY" required>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Payment Type</label>
                <select name="payment_gateway" id="payment_gateway" class="form-select">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="check">Check</option>
                </select>
            </div>
            
            <!-- Cash Amount -->
      <div class="col-md-6 payment-field" id="cash_amount_field">
        <label class="required form-label">Cash Amount ($)</label>
        <input type="text" name="cash_amount" class="form-control" placeholder="Enter Amount"  autocomplete="off">
      </div>

      <!-- Card Number -->
      <div class="col-md-6 payment-field d-none" id="card_number_field">
        <label class="required  form-label">Card Number</label>
        <input type="text" name="card_number" class="form-control" placeholder="Enter Last 4 Digits" maxlength="4" >
      </div>

      <div class="col-md-6 payment-field d-none" id="card_amount_field">
                <label class="required form-label">Card Amount</label>
                <input type="text" name="card_amount" class="form-control" placeholder="Enter Amount"  autocomplete="off">
            </div>

      <!-- Cheque Number -->
      <div class="col-md-6 payment-field d-none" id="check_number_field">
        <label class="required form-label">Check Number</label>
        <input type="text" name="check_number" class="form-control" placeholder="Enter Check Number" maxlength="16">
      </div>

      <!-- Check Date & Amount -->
      <div class="col-md-6 payment-field d-none" id="check_date_field"> 
        <label class="required form-label">Check Date</label>
        <input type="text" name="check_date" id="check_date" class="form-control" autocomplete="off" placeholder="MM-DD-YYYY">
      </div>
      <div class="col-md-6 payment-field d-none" id="check_amount_field"> 
        <label class="required form-label">Check Amount ($)</label>
        <input type="text" name="check_amount" class="form-control" placeholder="Enter Check Amount ($)" autocomplete="off">
      </div>

      <!-- Membership Price -->
      

      <!-- Toward Breakdown -->
      <div class="col-md-6">
        <label class="form-label">Toward Donation ($)</label>
        <input type="text" name="toward_donation" id="toward_donation" class="form-control" placeholder="Enter Toward Donation Amount ($)" autocomplete="off">
      </div>

      <div class="col-md-6">
        <label class="form-label">Toward Membership ($)</label>
        <input type="text" name="toward_membership" id="toward_event" class="form-control" placeholder="Enter Toward Membership Amount ($)" autocomplete="off">
      </div>

      <div class="col-md-6 mt-2">
        <label class="form-label">Toward Store ($)</label>
        <input type="text" name="toward_store" id="toward_store" placeholder="Enter Toward Store Amount ($)" class="form-control" autocomplete="off">
      </div>

      <div class="col-md-6 mt-2">
        <label class="form-label">Miscellaneous ($)</label>
        <input type="text" name="miscellaneous" id="miscellaneous" placeholder="Enter Miscellaneous Amount ($)" class="form-control" autocomplete="off">
      </div>

            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-secondary text-dark">
            <h5 class="required mt-10">Notes</h5>
        </div>
        <div class="card-body row g-3">
       

          <div class="mb-3">
            {{-- <label class="form-label"></label> --}}
            <textarea name="admin_notes" class="form-control" required></textarea>
          </div>
             
            </div>
    </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>

    </div>
  </div>
</div>
